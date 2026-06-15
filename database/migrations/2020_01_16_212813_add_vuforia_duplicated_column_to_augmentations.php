<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVuforiaDuplicatedColumnToAugmentations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            $table->integer('vuforia_duplicated')->default(0);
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
            $table->dropColumn('vuforia_duplicated');
        });
    }
}
