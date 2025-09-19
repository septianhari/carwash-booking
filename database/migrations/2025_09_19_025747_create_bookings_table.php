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
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $t->foreignId('wash_package_id')->constrained()->cascadeOnDelete();
            $t->date('scheduled_date');
            $t->time('scheduled_time');
            $t->string('status',20)->default('pending');
            $t->unsignedInteger('sub_total')->default(0);
            $t->unsignedInteger('tax_total')->default(0);
            $t->unsignedInteger('grand_total')->default(0);
            $t->string('proof')->nullable();
            $t->text('note')->nullable();
            $t->timestamps();
            $t->index(['scheduled_date','scheduled_time']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
