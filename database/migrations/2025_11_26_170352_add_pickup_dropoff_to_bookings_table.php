<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
            public function up()
        {
            Schema::table('bookings', function (Blueprint $table) {
                // Check if the column doesn't already exist before adding it
                if (!Schema::hasColumn('bookings', 'pickup_location_name')) {
                    $table->string('pickup_location_name')->nullable(); // Add column if it doesn't exist
                }

                if (!Schema::hasColumn('bookings', 'dropoff_location_name')) {
                    $table->string('dropoff_location_name')->nullable(); // Add column if it doesn't exist
                }
            });
        }

        public function down()
        {
            Schema::table('bookings', function (Blueprint $table) {
                // Drop the columns if they exist
                if (Schema::hasColumn('bookings', 'pickup_location_name')) {
                    $table->dropColumn('pickup_location_name');
                }

                if (Schema::hasColumn('bookings', 'dropoff_location_name')) {
                    $table->dropColumn('dropoff_location_name');
                }
            });
        }
};
