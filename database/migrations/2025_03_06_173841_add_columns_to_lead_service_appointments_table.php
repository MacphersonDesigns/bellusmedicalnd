<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToLeadServiceAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lead_service_appointments', function (Blueprint $table) {
            $table->unsignedBigInteger('services_pricing_id')->nullable()->after('treatment_id');
            $table->unsignedBigInteger('special_packages_id')->nullable()->after('services_pricing_id');
            $table->enum('consultant_booking', ['yes', 'no'])->default('no')->after('special_packages_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lead_service_appointments', function (Blueprint $table) {
            $table->dropColumn(['services_pricing_id', 'special_packages_id', 'consultant_booking']);

        });
    }
}
