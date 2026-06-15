<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddF1ToAugmentationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('augmentations', function (Blueprint $table) {
            for ($i = 1; $i < 11; $i++){
                $table->string('f' . $i)->nullable();
            }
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
            for ($i = 1; $i < 11; $i++){
                $table->dropColumn('f' . $i);
            }
        });
    }
}
