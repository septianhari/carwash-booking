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
        Schema::create('wash_packages', function (Blueprint $t) {
        $t->id();
        $t->string('name',80);
        $t->text('description')->nullable();
        $t->unsignedInteger('price');
        $t->unsignedSmallInteger('duration_minutes');
        $t->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wash_packages');
    }
};
