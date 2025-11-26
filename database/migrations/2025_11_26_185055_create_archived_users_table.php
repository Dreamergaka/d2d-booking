<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_archived_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('archived_users', function (Blueprint $table) {
            $table->id();
            $table->json('user_data'); // Store complete user data as JSON
            $table->string('original_user_id');
            $table->string('user_type'); // passenger, driver, admin
            $table->string('archived_by'); // Admin who archived
            $table->text('reason')->nullable(); // Reason for archiving
            $table->timestamp('archived_at');
            $table->timestamps();
            
            $table->index(['user_type', 'archived_at']);
        });

        Schema::create('archived_bookings', function (Blueprint $table) {
            $table->id();
            $table->json('booking_data');
            $table->string('original_booking_id');
            $table->string('related_user_id'); // Driver or passenger ID
            $table->string('archived_by');
            $table->text('reason')->nullable();
            $table->timestamp('archived_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('archived_bookings');
        Schema::dropIfExists('archived_users');
    }
};