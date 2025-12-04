<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterInServicesPricingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('services_pricing', function (Blueprint $table) {
            $table->dropColumn([
                'sub1_price',
                'sub1_pack_name',
                'sub2_price',
                'sub2_pack_name',
                'sub3_price',
                'sub3_pack_name',
            ]);

            // Basic Information Fields
            $table->string('section_title')->nullable();
            $table->json('pricing')->nullable();
            $table->json('additional_pricing')->nullable();
            $table->json('extras')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services_pricing', function (Blueprint $table) {
            $table->dropColumn([
                'section_title', 'pricing', 'additional_pricing', 'extras'
            ]);

            $table->decimal('sub1_price', 8, 2)->nullable();
            $table->string('sub1_pack_name')->nullable();
            $table->decimal('sub2_price', 8, 2)->nullable();
            $table->string('sub2_pack_name')->nullable();
            $table->decimal('sub3_price', 8, 2)->nullable();
            $table->string('sub3_pack_name')->nullable();
        });
    }
}
