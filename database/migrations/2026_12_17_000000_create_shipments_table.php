<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('from_city');
            $table->string('from_country');
            $table->string('to_city');
            $table->string('to_country');
            $table->decimal('price', 10, 2);
            $table->string('status')->default('unassigned');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
