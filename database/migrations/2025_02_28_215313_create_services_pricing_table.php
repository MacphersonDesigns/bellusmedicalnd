<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicesPricingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('services_pricing', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->decimal('sub1_price', 8, 2)->nullable();
            $table->string('sub1_pack_name')->nullable();
            $table->decimal('sub2_price', 8, 2)->nullable();
            $table->string('sub2_pack_name')->nullable();
            $table->decimal('sub3_price', 8, 2)->nullable();
            $table->string('sub3_pack_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('services_pricing');
    }
}
