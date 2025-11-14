<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->id('bus_id');

            $table->foreignId('driver_id')->nullable()
                ->references('driver_id')->on('drivers')->onDelete('set null');

            $table->string('bus_number', 20)->unique();
            $table->integer('capacity')->default(40);

            $table->foreignId('type_id')->nullable()
                ->references('type_id')->on('bus_types')->onDelete('set null');

            $table->string('official_receipt_number', 50)->unique()->nullable();
            $table->string('certificate_of_registration', 50)->unique()->nullable();
            $table->unsignedBigInteger('updated_by_admin_id')->nullable();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
