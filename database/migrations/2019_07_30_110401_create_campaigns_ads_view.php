<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCampaignsAdsView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaigns_ads_view', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('parent_user');
            $table->unsignedInteger('campaign_id');
            $table->unsignedInteger('campaign_ad_id');
            $table->timestamps();
            $table->foreign('campaign_ad_id')->references('id')->on('campaign_ads');
            $table->foreign('campaign_id')->references('id')->on('campaigns');
            $table->foreign('parent_user')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('campaigns_ads_view');
    }
}