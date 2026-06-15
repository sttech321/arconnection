<?php

namespace App\Repositories;

use App\User;
use Illuminate\Support\Carbon;
use Laravel\Spark\Notification;
use Laravel\Spark\Repositories\NotificationRepository as SparkNotificationRepository;
use Ramsey\Uuid\Uuid;

class NotificationRepository extends SparkNotificationRepository
{
    /**
     * {@inheritdoc}
     */
    public function recent($user)
    {
        // Retrieve all unread notifications for the user...
        $unreadNotifications = Notification::with('creator')
                                    ->where('user_id', $user->id)
                                    ->where('read', 0)
                                    ->orderBy('created_at', 'desc')
                                    ->get();

        // Retrieve the 8 most recent read notifications for the user...
        $readNotifications = Notification::with('creator')
                                    ->where('user_id', $user->id)
                                    ->where('read', 1)
                                    ->orderBy('created_at', 'desc')
                                    ->take(8)
                                    ->get();

        // Add the read notifications to the unread notifications so they show afterwards...
        $notifications = $unreadNotifications->merge($readNotifications)->sortByDesc('created_at');

        if (count($notifications) > 0) {
            Notification::whereNotIn('id', $notifications->pluck('id'))
                        ->where('user_id', $user->id)
                        ->where('created_at', '<', $notifications->first()->created_at)
                        ->delete();
        }

        return $unreadNotifications->values();
    }

    /**
     * @param User $user
     * @param array $data
     * @param Carbon $date
     * @return array
     */
    public function prepare(User $user, array $data, Carbon $date): array
    {
        $creator = array_get($data, 'from');

        $notification = [
            'id' => Uuid::uuid4(),
            'user_id' => $user->id,
            'created_by' => $creator ? $creator->id : null,
            'icon' => $data['icon'],
            'body' => $data['body'],
            'action_text' => array_get($data, 'action_text'),
            'action_url' => array_get($data, 'action_url'),
            'created_at' => $date,
            'updated_at' => $date,
        ];

        return $notification;
    }
}
