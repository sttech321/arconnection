<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCallToActionUrlAndBrandingUrlToCampaignAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_ads', function (Blueprint $table) {
            $table->string('call_to_action_url');
            $table->string('branding_url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('campaign_ads', function (Blueprint $table) {
            $table->dropColumn('call_to_action_url');
            $table->dropColumn('branding_url');
        });
    }
}
