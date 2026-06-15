<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;

class CanceledSubscriptions extends Notification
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
        $period_ends_on = $controller->getNextMonthBilling($this->team->subscriptions[0]->created_at);
        $period_ends_on=date("F jS, Y", strtotime($period_ends_on));
        $message = 'You have cancelled your subscription to the ' . $this->team->name . ' ARGroup.
        The benefits of your subscription will continue until your current billing period ends on ' . $period_ends_on . '. You may resume your
        subscription at no extra cost until the end of the billing period.';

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
