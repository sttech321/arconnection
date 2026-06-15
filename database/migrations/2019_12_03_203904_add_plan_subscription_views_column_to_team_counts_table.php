<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPlanSubscriptionViewsColumnToTeamCountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('team_counts', function (Blueprint $table) {
            $table->integer('plan_subscription_views')->nullable()->after('team_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('team_counts', function (Blueprint $table) {
            $table->dropColumn('plan_subscription_views');
        });
    }
}
