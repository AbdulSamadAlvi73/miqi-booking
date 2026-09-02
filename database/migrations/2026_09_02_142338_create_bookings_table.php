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

            $table->foreignId('service_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('school_level_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('slot_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('parent_name');
            $table->string('parent_email');
            $table->string('parent_phone');

            $table->string('student_name');
            $table->string('student_year');

            $table->decimal('price', 10, 2);

            $table->string('booking_status')->default('pending');
            $table->string('payment_status')->default('pending');
            $table->string('email_status')->default('pending');

            $table->timestamps();

            $table->unique('slot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};