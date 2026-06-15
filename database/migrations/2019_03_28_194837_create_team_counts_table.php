<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTeamCountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('team_counts', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            //initialize - we have one record per team -ARCloud -created when the ARCloud is created.
            // we fill in the needed data to check for -team, team counts, and log creator and sub state
            //these should be pulled and set at the beginning one record per ARCloud- it is updated - on view - on overage webhook - and on sub change event
            $table->integer('team_id')->unsigned()->nullable()->index();
            //updated decriment on a view if criteia met
            $table->integer('available_subscription_views')->nullable();

            $table->integer('subscription_experiences_limit')->nullable();
            $table->integer('available_experiences')->nullable();

            $table->integer('subscription_invitations_limit')->nullable();
            $table->integer('available_invitations')->nullable();
            //when invoice generated web hook is sent we log data
            //set in webhook endpoint, at beginning and end of processing - updating and change
            $table->integer('total_subscription_views_counted')->nullable();
            $table->integer('total_subscription_views_weektodate')->nullable();
            $table->float('percentage_views_consumed',8,2)->nullable();
//Subscription and change factoring
//on a sub change midmonth re run totals and calc and incriment value
// this can run when a view is counted to check for change  - we reset values once  web hook completes
//calculate cost to date - hold the difference - Do it again if it changes again.
// add the precalulated view value/hit up till then. cost to be added/subtracted from overage

            $table->boolean('team_subscribed')->nullable();
            $table->datetime('sub_start_date')->nullable();
            $table->float('subscribed_view_cost')->nullable();
            $table->float('updated_sub_view_newcost',8,3)->nullable();

            $table->boolean('team_sub_changed')->nullable();
            $table->datetime('team_sub_change_date')->nullable();
            $table->integer('prechange_hit_count')->nullable();
            $table->float('calculated_prechange_value',8,2)->nullable();

            //post_change_sub is used to reset and incriment if sub change
            $table->integer('augmentation_monthly_views')->nullable();
            $table->integer('post_change_sub_monthly_views')->nullable();
            $table->integer('times_subscription_changed')->nullable();

            //Overage
            $table->boolean('invoice_webkook_received')->nullable();
            $table->string('invoice_webkook_incomming')->nullable();
            $table->string('invoice_webkook_outgoing')->nullable();
            $table->datetime('invoice_webkook_start')->nullable();
            $table->datetime('invoice_webkook_returned')->nullable();
            $table->float('team_sub_overage_viewcost',8,3)->nullable();
            $table->float('updated_sub_overage_viewcost',8,3)->nullable();
            //if no overage we stop,  we need to fill on subscription event fires or changes
            $table->boolean('sub_overage_option')->nullable();
            $table->datetime('sub_overage_change_date')->nullable();
            $table->integer('overage_prechange_hit_count')->nullable();
            //this gets added to the invoice if changed midmonth
            $table->float('calculated_prechange_overage_value',8,2)->nullable();
            //calculate cost to date - hold the difference - Do it again is it changes again.
            // add the precalulated view value/hit up till then. cost to
            //check and apply proper reseller teir cost
            $table->string('reseller')->nullable();
            $table->string('reseller_tier')->nullable();
            $table->float('reseller_value',8,2)->nullable();
            // run check to compair - add it to kiosk, or ID specific dev route.
            // this should match our total_views_todate
            //run a check when invoice hook is received
            //-add from db since we count on publish
            $table->integer('vuforia_total_todate')->nullable();


            //subcounts
            $table->integer('search_monthly_views')->nullable();
            $table->integer('reco_monthly_views')->nullable();
            $table->integer('showcase_monthly_views')->nullable();

           // setup API to pull showcase from available public pool - 20-40 - random half?
           //ad route list to show public AR and update function to add change active showcase items
           //- for teamowners they create an ARCloud called Showcase - top 20 displayed - 2nd 20 are our feed
            $table->boolean('wl_showcase_active')->nullable();
            $table->boolean('showcase_active')->nullable();
            $table->boolean('wl_showcase_views')->nullable();
            $table->boolean('showcase_views')->nullable();

  //totals for analytics

            //these should add up to above
            $table->integer('total_views_todate')->nullable();
            $table->integer('total_reco_views_todate')->nullable();
            $table->integer('total_showcase_views_todate')->nullable();
            $table->integer('total_search_views_todate')->nullable();

            // run check to compair - add it to kiosk, or ID specific dev route.
            // this should match our total_views_todate
            //run a check when invoice hook is received
            $table->integer('vuforia_total_reco_views_todate')->nullable();

            //proofing state deviceTestingToken = true // add check if any are true and limit to one per cloud
            // add to pull api endpoint
            //$table->string('deviceTestingToken')->nullable();
            $table->integer('device_test_view_count_by_creator')->nullable();
            $table->integer('device_test_view_count_by_owner')->nullable();
            $table->integer('device_test_view_count_by_member')->nullable();

            // usage of Cloud pushes - should incriment when pushed to AR Cloud
            $table->integer('augmentation_times_updated')->nullable();

            //acivation control
            $table->boolean('arcloud_active_state')->nullable();
            $table->boolean('arcloud_force_inactive')->nullable();
            $table->datetime('arcloud_forced_inactive_date')->nullable();
            $table->datetime('arcloud_sub_reactivate_date')->nullable();
            // options [notneeded, reactivate_date ,errortext]
            $table->string('arcloud_reactivate_state_message')->nullable();
            // if error  if 'true' send ARName and notify ARCloud owner
            // this would be if redundency failed or the AR has been deleted.
            $table->boolean('arcloud_reactivate_error')->nullable();
            //if subscribed we check start date and fill below



        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('team_counts');
    }
}
