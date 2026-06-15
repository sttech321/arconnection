<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('augmentations', function(Blueprint $table)
        {
            $table->increments('id');
            $table->timestamps();
            $table->integer('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('name')->unique();
            $table->string('armode')->nullable();
            $table->string('target_image_url')->nullable();
            $table->string('target_image_orig')->nullable();
            $table->string('video_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->string('bundle_name')->nullable();
            $table->string('ios_package_url')->nullable();
            $table->string('android_package_url')->nullable();
            $table->float('gps_spot_long')->nullable();
            $table->float('gps_spot_lat')->nullable();
            $table->string('ar_logo_url')->nullable();
            $table->string('landing_page_url')->nullable();
            $table->string('cta_btn_url')->nullable();
            $table->string('whitelableid')->nullable();
            $table->string('whitelable_logo_url')->nullable();
            $table->string('analyticsid')->nullable();
            $table->string('searchable')->nullable();
            $table->string('flip')->nullable();
            $table->string('active')->nullable();
            $table->string('alpha_vid')->nullable();
            $table->string('touch_action')->nullable();
            $table->string('discription')->nullable();
            $table->string('catagory')->nullable();
            $table->string('targetid')->nullable();
            $table->string('rating')->nullable();
            $table->string('size')->nullable();
            $table->date('added_date')->nullable();
            $table->date('updated_date')->nullable();
            $table->string('vname')->nullable();
            $table->string('metafilepath')->nullable();
            $table->string('live_video_url')->nullable();
            $table->string('live_bundle_ios')->nullable();
            $table->string('live_bundle_android')->nullable();
            $table->string('live_arlogo')->nullable();
            $table->string('live_cta')->nullable();
            $table->string('live_target_display')->nullable();
            $table->string('as3folder')->nullable();
            $table->integer('logo_id')->unsigned()->nullable()->index();
            $table->integer('cta_id')->unsigned()->nullable()->index();
            $table->integer('iosbundle_id')->unsigned()->nullable()->index();
            $table->integer('andBundle_id')->unsigned()->nullable()->index();
            $table->string('live_audio_url')->nullable();
            $table->string('status')->nullable();
            $table->boolean('is_onReco')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('augmentations');
    }
}
