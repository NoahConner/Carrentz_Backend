<?php

namespace App\Http\Controllers;

use App\Models\InventoryManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class InventoryManagementController extends Controller
{
    public function createInventory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reg_id'         => 'required|unique:inventory_management,reg_id,' . ($request->id ? $request->id : ''),
            'vin'            => 'nullable|unique:inventory_management,vin,' . ($request->id ? $request->id : ''),
            'manufacturer'   => 'required',
            'name'   => 'required',
            'price'   => 'required',
            'state'          => 'required',
            'model'          => 'required',
            'year'           => 'required',
            'inventory_type' => 'required',
            'status'         => 'required',
            'color'          => 'nullable',
            'series'         => 'nullable',
            'engine_no'      => 'nullable|unique:inventory_management,engine_no,' . ($request->id ? $request->id : ''),
            'drive_type'     => 'nullable',
            'body_type'      => 'nullable',
            'tracker_fitted' => 'nullable',
            'reference'      => 'nullable',
            'more_info'      => 'nullable',
            'images' => 'array', 
            'images.*' => 'url', 
            'features'   => 'array',
        'features.*' => 'string',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }
    
        try {
            $validatedData = $validator->validated();
            $imageUrls = $validatedData['images'] ?? [];
            $featureList   = $validatedData['features'] ?? [];
            $user = Auth::user();
    
            if ($user->role === 'vendor') {
                if ($vehicle = InventoryManagement::find($request->id)) {
                    $vehicle->update([
                        'reg_id'           => $request->reg_id,
                        'name'           => $request->name,
                        'price'           => $request->price,
                        'reference'        => $request->reference,
                        'inventory_type'   => $request->inventory_type,
                        'status'           => $request->status,
                        'manufacturer'     => $request->manufacturer,
                        'model'            => $request->model,
                        'state'            => $request->state,
                        'year'             => $request->year,
                        'color'            => $request->color,
                        'series'           => $request->series,
                        'vin'              => $request->vin,
                        'engine_no'        => $request->engine_no,
                        'drive_type'       => $request->drive_type,
                        'body_type'        => $request->body_type,
                        'tracker_fitted'   => $request->tracker_fitted ?? false,
                        'more_info'        => $request->more_info,
                        'latitude'        => $request->latitude,
                        'longitude'        => $request->longitude,
                        'place_name'        => $request->place_name,

                        'images'           => json_encode($imageUrls),
                        'features'       => json_encode($featureList),


                    ]);
                    return response()->json(['message' => 'Vehicle updated successfully', 'vehicle' => $vehicle], 200);
                } else {
                    $vehicle = InventoryManagement::create([
                        'user_id'          => $user->id,
                        'reg_id'           => $request->reg_id,
                        'name'           => $request->name,
                        'price'           => $request->price,
                        'reference'        => $request->reference,
                        'inventory_type'   => $request->inventory_type,
                        'status'           => $request->status,
                        'state'            => $request->state,
                        'manufacturer'     => $request->manufacturer,
                        'model'            => $request->model,
                        'year'             => $request->year,
                        'color'            => $request->color,
                        'series'           => $request->series,
                        'vin'              => $request->vin,
                        'engine_no'        => $request->engine_no,
                        'drive_type'       => $request->drive_type,
                        'body_type'        => $request->body_type,
                        'tracker_fitted'   => $request->tracker_fitted ?? false,
                        'more_info'        => $request->more_info,
                        'latitude'        => $request->latitude,
                        'place_name'        => $request->place_name,
                        'longitude'        => $request->longitude,
                        'images'           => json_encode($imageUrls),
                        'features'       => json_encode($featureList),
                    ]);
                    return response()->json(['message' => 'Vehicle registered successfully', 'vehicle' => $vehicle], 200);
                }
            } else {
                return response()->json(['error' => 'Only Host Can Create or Update Inventory'], 401);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    



   public function getInventory(Request $request)
{
    try {
        $user = Auth::user();

        $query = InventoryManagement::where('user_id', $user->id);

        if ($request->has('pickup_location')) {
            $query->where('pickup_location', $request->pickup_location);
        }

        if ($request->has('pickup_date')) {
            $pickupDate = $request->pickup_date;
        } else {
            $pickupDate = null;
        }

        if ($request->has('dropoff_date')) {
            $dropoffDate = $request->dropoff_date;
        } else {
            $dropoffDate = null;
        }

        if ($pickupDate && $dropoffDate) {
            $query->whereDoesntHave('bookings', function ($q) use ($pickupDate, $dropoffDate) {
                $q->where(function ($query) use ($pickupDate, $dropoffDate) {
                    $query->where('start_date', '<=', $dropoffDate)
                          ->where('end_date', '>=', $pickupDate);
                });
            });
        }

        if ($request->has('dropoff_location')) {
            $query->where('dropoff_location', $request->dropoff_location);
        }

        $vehicle = $query->get();

        return response()->json(['vehicle' => $vehicle], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    
    public function deleteInventory($id)
    {
        try {
            $user = Auth::user();
            if ($user->role !== 'vendor') {
                return response()->json(['error' => 'Only Host Can Delete Inventory'], 401);
            }
            $vehicle = InventoryManagement::find($id);
            if (!$vehicle) {
                return response()->json(['error' => 'Vehicle not found'], 404);
            }
            $vehicle->delete();
            return response()->json(['message' => 'Vehicle deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function getPlaces()
    {
        $places = InventoryManagement::select('latitude', 'longitude', 'place_name')->get();
    
        return response()->json([
            'message' => 'Places fetched successfully',
            'places' => $places
        ]);
    }


    public function byLocation(Request $request)
    {
        $raw = $request->query('location', '');
        $raw = trim($raw);

        $spaceVariant = preg_replace('/\s+/', ' ', $raw);  
        $plusVariant  = str_replace(' ', '+', $spaceVariant);
    
        $items = \App\Models\InventoryManagement::query()
            ->where('place_name', $spaceVariant)
            ->orWhere('place_name', $plusVariant)
            ->orWhere('place_name', 'LIKE', "%{$spaceVariant}%")
            ->orWhere('place_name', 'LIKE', "%{$plusVariant}%")
            ->orWhereRaw("REPLACE(place_name, '+', ' ') = ?", [$spaceVariant])
            ->get();
    
        if ($items->isEmpty()) {
            return response()->json([
                'message'  => 'No inventory found for this location',
                'location' => $raw,
            ], 404);
        }
    
        return response()->json([
            'message'  => 'Inventory fetched successfully',
            'location' => $raw,
            'data'     => $items,
        ]);
    }

        public function getInventoryById($id)
    {
        try{
            $inventory = InventoryManagement::with('user')->find($id);
            return response()->json(['car_detail' => $inventory]);
        }catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    
}
