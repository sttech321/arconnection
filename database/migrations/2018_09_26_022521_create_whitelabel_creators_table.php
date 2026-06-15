<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWhitelabelCreatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whitelabel_creators', function (Blueprint $table) {
            $table->increments('id');
            $table->string('labelName');
            $table->string('label_contact_name');
            $table->string('label_contact_user_id');
            $table->string('reco_access_key');
            $table->string('reco_secret_key');
            $table->string('aws_bucket');
            $table->string('aws_bucket_access_key');
            $table->string('aws_bucket_secret_key');
            $table->string('aws_bucket_region');
            $table->string('label_logohero_path');
            $table->string('label_logoicon_path');
            $table->string('label_logo-alt_path');
            $table->string('label_banner_path');
            $table->string('label_sm-banner_path');
            $table->string('live-app_url_iOS');
            $table->string('live-app_url_android');
            



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whitelabel_creators');
    }
}
