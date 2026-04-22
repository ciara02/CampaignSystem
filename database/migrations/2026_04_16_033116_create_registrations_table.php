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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();

            $table->string('store_code')->unique(); 
            $table->string('store_key')->unique();

            $table->string('store_name');      
            $table->string('mall');

            $table->string('contact_name');
            $table->string('email')->unique();
            $table->string('password')->nullable();

            $table->string('approval_status')->default('pending');
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
            $table->string('account_status')->default('pending');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
