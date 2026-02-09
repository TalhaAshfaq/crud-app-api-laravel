// database/migrations/0001_01_01_000000_create_users_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // This runs when you do: php artisan migrate
    public function up(): void
    {
        // Create the users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();                      // Auto-increment ID
            $table->string('name');            // User's name
            $table->string('phone_number');    // User's phone number
            $table->string('email');           // User's email
            $table->timestamps();              // created_at and updated_at
        });
    }

    // This runs when you do: php artisan migrate:rollback
    public function down(): void
    {
        Schema::dropIfExists('users');  // Delete the users table
    }
};
