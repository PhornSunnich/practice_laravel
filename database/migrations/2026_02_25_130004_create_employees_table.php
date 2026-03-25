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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // datatype: string
            $table->char('gender', 1);  // datatype: char, length: 1
            $table->string('phone');  // datatype: string
            $table->string('email');  // datatype: string
            $table->string('address');  // datatype: string
            $table->string('note');  // datatype: string
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
