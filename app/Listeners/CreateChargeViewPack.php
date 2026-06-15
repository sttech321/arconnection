<?php

namespace App\Listeners;

use App\Events\ViewPackPurchased;

class CreateChargeViewPack
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\ViewPackPurchased  $event
     * @return void
     */
    public function handle(ViewPackPurchased $event)
    {
        $pack = config('viewpacks.two_hundred_views');
        if (!$event->team->hasStripeId()) {
            $event->team->createAsStripeCustomer(request()->stripe_token);
        }

        $totalViewpack = 100 * $event->quantity;

        $charge = $event->team->charge(
            $pack['price'] * $totalViewpack,
            ['description' => "$totalViewpack view pack purchase for " . $event->team->name . ' ARGroup.']
            // ['description' => "$event->quantity ViewPack(s) purchased for " . $event->team->name . ' ARGroup.']
        );

        if ($charge) {
            $event->team->metrics->increment('viewpack', $totalViewpack * 2);

            return response()->json(["status" => true]);
        } else {
            return response()->json(["status" => false], 422);
        }
    }
}
