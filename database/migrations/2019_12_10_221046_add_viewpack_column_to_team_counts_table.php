<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddViewpackColumnToTeamCountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('team_counts', function (Blueprint $table) {
            $table->integer('viewpack')->nullable()->after('available_subscription_views');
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
            $table->dropColumn('viewpack');
        });
    }
}
