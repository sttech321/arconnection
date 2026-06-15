<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class SetBrandingUrlNullableCampaignAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_ads', function($table)
        {
            $table->string('branding_url')->nullable()->change();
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
            $table->string('branding_url')->nullable(false)->change();
        });
    }
}
