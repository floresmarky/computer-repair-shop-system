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
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();

            // Customer associated with this repair
            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            // Device information
            $table->string('device_type');
            $table->string('brand');
            $table->string('model')->nullable();

            // Repair details
            $table->text('problem_description');

            // Repair progress
            $table->string('status')->default('Pending');

            // Date the device was received
            $table->date('date_received');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};
