<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewcountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('viewcounts', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->integer('augmentation_id')->unsigned()->nullable()->index();
            //initialize  we have one record per augmentation -created when the AR is published or Pushed.
            // we fill in the needed data to check for -team, team counts, and log creator and sub state
            //these should be pulled and set at the beginning one record per AR updated - on view - on webhook - on edit- and on sub change event
            $table->integer('team_counts_id')->unsigned()->nullable()->index();

            $table->uuid('augmentations_this_uuid')->nullable();
            $table->uuid('augmentations_next_uuid')->nullable();

            $table->string('augmentation_name')->nullable();
            $table->string('targetid')->nullable();

            //overage spacific this should never be true at this hit level
            //$table->boolean('augmentation_deleted')->nullable();

            //$table->datetime('deleted_date')->nullable();

            $table->integer('viewer_id')->nullable();
            $table->string('viewer_role')->nullable();
            $table->string('view_type')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('viewcounts');
    }
}
