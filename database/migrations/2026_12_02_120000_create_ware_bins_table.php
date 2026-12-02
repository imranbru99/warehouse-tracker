<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ware_bins', function (Blueprint $table) {
            $table->id();
            $table->string('bin');
            $table->string('aisle');
            $table->string('should_hold');
            $table->boolean('checked')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ware_bins');
    }
};
