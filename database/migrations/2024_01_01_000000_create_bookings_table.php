<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->decimal('pickup_lat', 10, 8)->nullable();
            $table->decimal('pickup_lng', 11, 8)->nullable();
            $table->decimal('destination_lat', 10, 8);
            $table->decimal('destination_lng', 11, 8);

            $table->decimal('distance_km', 8, 2)->nullable();
            $table->integer('duration_min')->nullable();

            $table->decimal('base_fare', 8, 2)->default(0);
            $table->decimal('distance_fare', 8, 2)->default(0);
            $table->decimal('time_fare', 8, 2)->default(0);
            $table->decimal('service_fee', 8, 2)->default(0);
            $table->decimal('total_fare', 8, 2)->default(0);

            $table->string('status')->default('pending'); // pending / accepted / completed / cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
