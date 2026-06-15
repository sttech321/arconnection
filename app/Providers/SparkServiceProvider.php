<?php

namespace App\Providers;

use App\User;
use App\Models\Plan;
use Laravel\Spark\Spark;
use Illuminate\Support\Facades\Schema;
use Laravel\Spark\Providers\AppServiceProvider as ServiceProvider;

class SparkServiceProvider extends ServiceProvider
{

    // Spark::prefixTeamsAs('groups');

    /**
     * Your application and company details.
     *
     * @var array
     */
    protected $details = [
        'vendor' => 'ARConnex Inc.',
        'product' => 'Augmented Reality Publishing',
        'street' => 'Elton Avenue',
        'location' => 'Trenton NJ 08620',
        'phone' => '609-510-2102',
    ];

    /**
     * The address where customer support e-mails should be sent.
     *
     * @var string
     */
    protected $sendSupportEmailsTo = null;

    /**
     * All of the application developer e-mail addresses.
     *
     * @var array
     */
    protected $developers = [
        'evermax@optonline.net',
        'rmckeever@arartisan.com',
        'rmckeever@arconnex.com',
        'jcato@catosys.com',
    ];

    /**
     * Indicates if the application will expose an API.
     *
     * @var bool
     */
    protected $usesApi = false;

    /**
     * Finish configuring Spark for the application.
     *
     * @return void
     */

    public function booted()
    {
        Spark::useStripe()->noCardUpFront()->teamTrialDays(364);

        Spark::useRoles([
            User::ADVERTISER_ROLE => 'Advertiser',
            User::AUDIENCE_ROLE => 'Audience',
            User::LICENSED_ROLE => 'Licensed',
            User::LICENSED_GOLD_ROLE => 'Licensed Gold',
            User::LICENSED_PLATINUM_ROLE => 'Licensed Platinum',
            User::EDITOR_ROLE => 'Editor',
            User::PUBLISHER_ROLE => 'Publisher',
            User::ADMIN_ROLE =>'Admin',
        ]);
        Spark::useDefaultRole(User::AUDIENCE_ROLE);
        // @see https://laracasts.com/discuss/channels/spark/assigning-user-to-correct-team-role-when-sending-invitation
        // @see https://spark.laravel.com/docs/5.0/customization

        if (Schema::hasTable('plans')) {
            $plans = Plan::where('active', true)->get();

            foreach ($plans as $plan) {
                Spark::teamPlan($plan->name, $plan->stripe_plan)
                    ->price($plan->price)
                    ->maxTeamMembers($plan->members)
                    ->features(explode(',', $plan->features));
            }
        }
    }

    public function register()
    {
        Spark::referToTeamAs('ARGroup');
    }
}
