<?php

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlansTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(Plan::count()){
            return;
        }

        Plan::create(
            [
                'name' => 'CORE',
                'stripe_plan' => 'plan_CqouMiD0iX3Xv9',
                'price' => 59,
                'features' =>  '10 AR Experiences, 50 ARGroup Members, 700 experience views',
                'subscription_views' => 700,
                'subscription_experiences' => 10,
                'members' => 50,
                'trial_days' => 0,
                'interval' => 'monthly'
            ]  // 00.084
        );

        Plan::create(
            [
                'name' => 'PLUS',
                'stripe_plan' => 'plan_Cqoq2WQbKDHkIC',
                'price' => 99,
                'features' => '25 AR Experiences, 100 ARGroup Members, 1400 experience views',
                'subscription_views' => 1400,
                'subscription_experiences' => 25,
                'members' => 100,
                'trial_days' => 0,
                'interval' => 'monthly'
            ] // 00.070
        );

        Plan::create(
            [
                'name' => 'VISUALIZER',
                'stripe_plan' => 'plan_Cqom9MoIdYhn2J',
                'price' => 299,
                'features' => '50 AR Experiences, 500 ARGroup Members, 4500 experience views',
                'subscription_views' => 4500,
                'subscription_experiences' => 50,
                'members' => 500,
                'trial_days' => 0,
                'interval' => 'monthly'
            ]  //00.066
        );

        Plan::create(
            [
                'name' => 'CROWN',
                'stripe_plan' => 'plan_Eq1DwdNa0MyDUH',
                'price' => 599,
                'features' => '100 AR Experiences, 1000 ARGroup Members, 10000 experience views',
                'subscription_views' => 10000,
                'subscription_experiences' => 100,
                'members' => 1000,
                'trial_days' => 0,
                'interval' => 'monthly'
            ]   //00.059
        );
        Plan::create(
            [
                'name' => 'Basic ARGroup',
                'stripe_plan' => 'plan_GWqocAzNWsNv8p',
                'price' => 5.99,
                'features' => '10 AR Experiences, 30 ARGroup Members, pay as you go view packs',
                'subscription_views' => 0,
                'subscription_experiences' => 10,
                'members' => 30,
                'trial_days' => 0,
                'interval' => 'monthly'
            ]
        );
        // Plan::create(
        //     [
        //         'name' => 'ViewPack 100',
        //         'stripe_plan' => 'sku_GWrJWCdkglL3dh',
        //         'price' => 9.99,
        //         'features' => 'Pay as you go, Add to any AR Cloud, quantities as needed',
        //         'subscription_views' => 100,
        //         'subscription_experiences' => 0,
        //         'members' => 0,
        //         'trial_days' => 0,
        //         'interval' => 'monthly'
        //     ]
        // );
    }
}
