<?php

namespace App\Http\Controllers;

use App\Repositories\NotificationRepository;
use Laravel\Spark\Contracts\Repositories\AnnouncementRepository;
use Laravel\Spark\Http\Controllers\NotificationController as SparkNotificationController;

class NotificationController extends SparkNotificationController
{
    /**
     * Create a new controller instance.
     *
     * @param  AnnouncementRepository  $announcements
     * @param  NotificationRepository  $notifications
     * @return void
     */
    public function __construct(AnnouncementRepository $announcements,
                                NotificationRepository $notifications)
    {
        parent::__construct($announcements, $notifications);
    }
}
