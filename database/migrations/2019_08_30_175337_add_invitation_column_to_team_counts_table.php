<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddInvitationColumnToTeamCountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('team_counts', function (Blueprint $table) {
            $table->unsignedInteger('invitation_sent')->nullable()->after('available_invitations');
            $table->date('invitation_date')->nullable()->after('invitation_sent');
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
            $table->dropColumn('invitation_sent');
            $table->dropColumn('invitation_date');
        });
    }
}
