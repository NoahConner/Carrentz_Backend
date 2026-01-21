<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Carbon\Carbon;



class BookingController extends Controller
{
   public function store(Request $request)
    {
        $rules = [
            'start_date' => 'required',
            'end_date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'pickup_return_location' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'age' => 'required',
            'mobile_number' => 'required',
            // 'license' => 'required',
            'choose_pay' => 'required',
            'inventory_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();
            $booking = Booking::create([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'pickup_return_location' => $request->pickup_return_location,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'age' => $request->age,
                'mobile_number' => $request->mobile_number,
                'license' => $request->license,
                'choose_pay' => $request->choose_pay,
                'inventory_id' => $request->inventory_id,
                'user_id' => $user->id,
                'amount' => $request->amount,
            ]);

            if ($request->choose_pay === 'now') {
                Stripe::setApiKey(env('STRIPE_SECRET'));

              

                $session = Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Car Rental Booking #' . $booking->id,
                            ],
                            'unit_amount' => $request->amount,
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => env('FRONTEND_URL', 'http://localhost:4200') . '/payment-success?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => env('FRONTEND_URL', 'http://localhost:4200') . '/payment-cancel',
                    'metadata' => [
                        'booking_id' => $booking->id,
                        'user_id' => $request->user_id,
                    ],
                ]);

                $booking->stripe_session_id = $session->id;
                $booking->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Booking created. Redirect to Stripe checkout.',
                    'checkout_url' => $session->url,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully.',
                'booking' => $booking,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create booking: ' . $e->getMessage(),
            ], 500);
        }
    }



public function getBookings(Request $request)
{
    try {
        $user = Auth::user();

        $query = Booking::with('user')->with('inventory');

        if ($user->role === 'user') {
            $query->where('user_id', $user->id);
        } else {
            if ($request->has('recent') && $request->recent == 'true') {
                $date = Carbon::now()->subDays(7);
                $query->where('created_at', '>=', $date);
            }
        }

        $bookings = $query->get();

        $bookings = $bookings->map(function ($booking) {
            $startDateTime = Carbon::parse($booking->start_date . ' ' . $booking->start_time);
            $endDateTime = Carbon::parse($booking->end_date . ' ' . $booking->end_time);

            $hours = $startDateTime->floatDiffInHours($endDateTime);
            $perHourPrice = $hours > 0 ? $booking->amount / $hours : 0;

            $booking->total_hours = round($hours, 2);
            $booking->per_hour_price = round($perHourPrice, 2);

            return $booking;
        });

        return response()->json([
            'success' => true,
            'bookings' => $bookings,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Failed to get bookings: ' . $e->getMessage(),
        ], 500);
    }
}



}
