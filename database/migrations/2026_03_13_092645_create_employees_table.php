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
            $table->string('name')->default('null');
            $table->string('email')->default('null');
            $table->string('mobile')->default(0);
            $table->foreignId('department');
            $table->string('designation');
            $table->string('status');
            $table->string('photo')->nullable();
            $table->string('address')->default('null');
            $table->string('salary')->default(0);
            $table->date('joining_date');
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
