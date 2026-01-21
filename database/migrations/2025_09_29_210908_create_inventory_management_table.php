<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_management', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->string('car_image')->nullable();
            $table->string('name')->nullable();
            $table->string('price')->nullable();
            $table->string('reg_id')->unique()->nullable(); 
            $table->string('reference')->nullable();
            $table->string('inventory_type')->nullable(); 
            $table->string('state')->nullable(); 
            $table->string('status')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->string('year')->nullable(); 
            $table->string('color')->nullable(); 
            $table->string('series')->nullable(); 
            $table->string('vin')->unique()->nullable();
            $table->string('engine_no')->unique()->nullable(); 
            $table->string('drive_type')->nullable();
            $table->string('body_type')->nullable(); 
            $table->boolean('tracker_fitted')->default(false); 
            $table->text('more_info')->nullable();
            $table->json('images')->nullable();
            $table->json('features')->nullable(); 
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();   
            $table->string('place_name')->nullable(); 

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('inventory_management');
    }
};
