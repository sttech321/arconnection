<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;
class EigthyPercentOfAvailableSubscriptionsViewsReached extends Notification
{
    use Queueable;

    protected $team;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($team)
    {
        $this->team = $team;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $controller = app()->make('App\Http\Controllers\Api\ARViewController');

        if (count($this->team->subscriptions) > 0) {

            //$next_month_billing = $controller->getNextMonthBilling($this->team->subscriptions->created_at);
            $next_month_billing = $controller->getNextMonthBilling($this->team->subscriptions[0]->created_at);
            $next_month_billing=date("F jS, Y", strtotime($next_month_billing));
            $message = 'Just a friendly reminder, you have reached 80% of your monthly views on the '. $this->team->name .' ARGroup. When 100%
            is reached, the AR experiences will be temporarily deactivated until ' . $next_month_billing . ' or additional views
            are added. You may add additional ViewPacks or upgrade your view subscription at anytime';



      } 
        //else {
        //    $message = 'Just a friendly reminder you have 80% of your free trial views. See your setting panel to subscribe anytime and keep your audience engaged.';
        // }

        return (new MailMessage)
                    ->line($message)
                    ->line('Thank you for using ARConnex!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
