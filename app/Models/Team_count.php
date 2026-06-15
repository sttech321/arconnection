<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Spark\Spark;

class Team_count extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'team_counts';

    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    //protected $dates = ['sub_overage_change_date'];

    public function team()
    {
        return $this->hasOne(Spark::teamModel(), 'id');
    }

    public function viewcount()
    {
        return $this->hasMany('App\Models\Viewcount', 'id');
    }

  protected $fillable = [
    'team_id',
    'plan_subscription_views',
    'available_subscription_views',
    'subscription_experiences_limit',
    'available_experiences',
    'subscription_invitations_limit',
    'available_invitations',
    'total_subscription_views_counted',
    'total_subscription_views_weektodate',
    'percentage_views_consumed',
    'team_subscribed',
    'sub_start_date',
    'subscribed_view_cost',
    'updated_sub_view_newcost',
    'team_sub_changed',
    'team_sub_change_date',
    'prechange_hit_count',
    'calculated_prechange_value',
    'augmentation_monthly_views',
    'post_change_sub_monthly_views',
    'times_subscription_changed',
    'invoice_webkook_received',
    'invoice_webkook_incomming',
    'invoice_webkook_outgoing',
    'invoice_webkook_start',
    'invoice_webkook_returned',
    'team_sub_overage_viewcost',
    'updated_sub_overage_viewcost',
    'sub_overage_option',
    'sub_overage_change_date',
    'overage_prechange_hit_count',
    'calculated_prechange_overage_value',
    'reseller',
    'reseller_tier',
    'reseller_value',
    'vuforia_total_todate',
    'search_monthly_views',
    'reco_monthly_views',
    'showcase_monthly_views',
    'wl_showcase_active',
    'showcase_active',
    'wl_showcase_views',
    'showcase_views',
    'total_views_todate',
    'total_reco_views_todate',
    'total_showcase_views_todate',
    'total_search_views_todate',
    'vuforia_total_reco_views_todate',
    'device_test_view_count_by_creator',
    'device_test_view_count_by_owner',
    'device_test_view_count_by_member',
    'augmentation_times_updated',
    'arcloud_active_state',
    'arcloud_force_inactive',
    'arcloud_forced_inactive_date',
    'arcloud_sub_reactivate_date',
    'arcloud_reactivate_state_message',
    'arcloud_reactivate_error',
    ];

    protected $guarded = ['invitation_sent', 'invitation_date'];
}
