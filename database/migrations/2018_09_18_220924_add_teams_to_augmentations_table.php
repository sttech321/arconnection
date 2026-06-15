<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTeamsToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
          $table->integer('team_id')->unsigned()->nullable()->index();
          $table->integer('team_ARcreator_id')->nullable();
          $table->boolean('is_subscribed')->nullable();
          $table->string('live_target_thumb')->nullable();
          $table->string('live_video_length')->nullable();
          $table->integer('live_video_thumb')->nullable();
          $table->string('vertical_video')->nullable();
          $table->boolean('flaggedContent')->nullable();
          $table->boolean('banned')->nullable();
          $table->decimal('actual_gps_long', 10, 7);
          $table->decimal('actual_gps_lat', 10, 7);
          $table->decimal('ar_gps_long', 10, 7);
          $table->decimal('ar_gps_lat', 10, 7);
          $table->decimal('virtual_gps_long', 10, 7);
          $table->decimal('virtual_gps_lat', 10, 7);
          $table->boolean('showcase_active')->nullable();
          $table->boolean('showcase_rank')->nullable();
          $table->integer('showcase_view_count')->nullable();
          $table->integer('reco_view_count')->nullable();
          $table->integer('device_test_view_count')->nullable();
          $table->string('deviceTestingToken')->nullable();
          $table->integer('support_id')->unsigned()->nullable()->index();
          $table->integer('whitelabel_creator_id')->unsigned()->nullable()->index();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('augmentations', function (Blueprint $table) {

            $table->dropColumn('team_id');
            $table->dropColumn('team_ARcreator_id');
            $table->dropColumn('is_subscribed');
            $table->dropColumn('live_target_thumb');
            $table->dropColumn('live_video_length');
            $table->dropColumn('live_video_thumb');
            $table->dropColumn('vertical_video');
            $table->dropColumn('flaggedContent');
            $table->dropColumn('banned');
            $table->dropColumn('actual_gps_long');
            $table->dropColumn('actual_gps_lat');
            $table->dropColumn('ar_gps_long');
            $table->dropColumn('ar_gps_lat');
            $table->dropColumn('virtual_gps_long');
            $table->dropColumn('virtual_gps_lat');
            $table->dropColumn('showcase_active');
            $table->dropColumn('showcase_rank');
            $table->dropColumn('showcase_view_count');
            $table->dropColumn('reco_view_count');
            $table->dropColumn('device_test_view_count');
            $table->dropColumn('deviceTestingToken');
            $table->dropColumn('support_id');
            $table->dropColumn('whitelabel_creator_id');

        });
    }
}
