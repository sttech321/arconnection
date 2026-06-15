<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AlterAugmentationsTable1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function(Blueprint $table)
        {
            $table->integer('video_id')->unsigned()->nullable()->index();
            $table->integer('target_id')->unsigned()->nullable()->index();
            $table->integer('audio_id')->unsigned()->nullable()->index();
            $table->integer('bundle_id')->unsigned()->nullable()->index();
            $table->integer('image_id')->unsigned()->nullable()->index();
            $table->integer('count_id')->unsigned()->nullable()->index();
            $table->integer('search_id')->unsigned()->nullable()->index();



            // $table->integer('video_id')->unsigned();
            // $table->foreign('video_id')->references('id')->on('videos');
            // $table->integer('target_id')->unsigned();
            // $table->foreign('target_id')->references('id')->on('targets');
            // $table->integer('audio_id')->unsigned();
            // $table->foreign('audio_id')->references('id')->on('audios');
            // $table->integer('bundle_id')->unsigned();
            // $table->foreign('bundle_id')->references('id')->on('bundles');
            // $table->integer('image_id')->unsigned();
            // $table->foreign('image_id')->references('id')->on('images');
            // $table->integer('count_id')->unsigned();
            // $table->foreign('count_id')->references('id')->on('counts');
            // $table->integer('search_id')->unsigned();
            // $table->foreign('search_id')->references('id')->on('searchs');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('augmentations', function(Blueprint $table)
        {
            $table->dropColumn('video_id');
            $table->dropColumn('target_id');
            $table->dropColumn('audio_id');
            $table->dropColumn('bundle_id');
            $table->dropColumn('image_id');
            $table->dropColumn('count_id');
            $table->dropColumn('search_id');

        });
    }
}
