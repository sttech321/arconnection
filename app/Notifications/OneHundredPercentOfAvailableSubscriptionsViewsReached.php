<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class OneHundredPercentOfAvailableSubscriptionsViewsReached extends Notification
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
        $next_month_billing = $controller->getNextMonthBilling($this->team->subscriptions[0]->created_at);
        $next_month_billing=date("F jS, Y", strtotime($next_month_billing));

        if (count($this->team->subscriptions) > 0) {
            $message = 'Your ARGroup ' . $this->team->name . ' has used all monthly available views. The AR experiences will be temporarily deactivated until '
            . $next_month_billing . ' or additional views are added. You may add ViewPacks or upgrade your subscription plan at anytime.';
        } else {
            $message = 'The ARGroup ' . $this->team->name . ' has reached 100% of available free trial views. You may add a subscription plan at anytime.';
        }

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
