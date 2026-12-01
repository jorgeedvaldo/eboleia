<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('driver_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20);
            $table->boolean('has_license');
            $table->string('vehicle_type', 10); // carro | moto
            $table->boolean('owns_vehicle');
            $table->timestamp('consented_at');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index('phone');
        });
    }

    public function down()
    {
        Schema::dropIfExists('driver_applications');
    }
};
