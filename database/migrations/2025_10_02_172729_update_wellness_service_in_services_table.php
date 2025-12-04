<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWellnessServiceInServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['wellness_service_id']);
            $table->dropColumn('wellness_service_id');

            $table->json('wellness_service_ids')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('wellness_service_ids');

            $table->foreignId('wellness_service_id')
                ->nullable()
                ->constrained('wellness_services')
                ->onDelete('set null');
        });
    }
}
