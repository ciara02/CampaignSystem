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
        Schema::create('sales_upload', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registration_id')
                ->constrained('registrations')
                ->onDelete('cascade');

            $table->date('sales_date');
            $table->string('or_number')->nullable();
            $table->string('reference_no')->nullable();
            $table->decimal('sales_amount', 12, 2);

            $table->string('attachment')->nullable(); 

            $table->string('submission_status')->default('submitted'); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_upload');
    }
};
