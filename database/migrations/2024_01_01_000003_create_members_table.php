<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the 'members' table to store group member information.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Full name of the group member
            $table->string('nim')->unique();   // NIM (Student ID Number)
            $table->string('role')->nullable(); // Optional role/position in the group
            $table->string('avatar_color')->default('#afea00'); // Color for avatar placeholder
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
