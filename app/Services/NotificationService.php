<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\NotificationRepository;
use App\User;
use Illuminate\Support\Facades\Log;
use Laravel\Spark\Notification;

/**
 * Class NotificationService
 * @package App\Services
 */
class NotificationService
{
    /** @var NotificationRepository */
    protected $notificationRepository;

    /** @var PusherBeamsService */
    protected $pusherBeamsService;

    /**
     * NotificationService constructor.
     * @param NotificationRepository $notificationRepository
     * @param PusherBeamsService $pusherBeamsService
     */
    public function __construct(NotificationRepository $notificationRepository, PusherBeamsService $pusherBeamsService)
    {
        $this->notificationRepository = $notificationRepository;
        $this->pusherBeamsService = $pusherBeamsService;
    }

    /**
     * @param array $data
     * @param array $interests
     * @return array
     */
    public function sendToAll(array $data, array $interests = [PusherBeamsService::MAIN_INTEREST]): array
    {
        if (!isset($data['icon']))    $data['icon'] = 'fa-bell';
        if (!isset($data['payload'])) $data['payload'] = [];

        $result = [
            'notifications' => [],
            'publishId' => null
        ];
        $now = now();
        $notifications = [];

        /** @var User $user */
        foreach (User::cursor() as $user) {
            $notification = $this->notificationRepository->prepare($user, $data, $now);
            $result['notifications'][$user->id] = (string)$notification['id'];
            $notifications[] = $notification;
        }

        if ($notifications) {
            $isInserted = Notification::insert($notifications);

            $notification = new Notification(reset($notifications));
            try {
                $publishRequest = PusherBeamsService::convertToPublishRequest($notification, $data['payload']);
                $publishResponse = $this->pusherBeamsService->publishToInterests($interests, $publishRequest);
                $result['publishId'] = $publishResponse->publishId;
            } catch (\Exception $e) {
                $context = ['notification' => $notification, 'user' => $user->toArray(), 'data' => $data, 'interests' => $interests];
                Log::error($e->getMessage(), $context);
            }
        }

        return $result;
    }

    /**
     * @param User[] $users
     * @param array $data
     * @return array
     */
    public function sendToUsers(array $users, array $data): array
    {
        if (!isset($data['icon']))    $data['icon'] = 'fa-bell';
        if (!isset($data['payload'])) $data['payload'] = [];

        $result = [];

        foreach ($users as $user) {
            $result[$user->id] = [];
            try {
                $notification = $this->notificationRepository->create($user, $data);
                $result[$user->id]['notificationId'] = (string)$notification->id;

                $publishRequest = PusherBeamsService::convertToPublishRequest($notification, $data['payload']);
                $publishResponse = $this->pusherBeamsService->publishToUsers([$user->id], $publishRequest);
                $result[$user->id]['publishId'] = $publishResponse->publishId;
            } catch (\Exception $e) {
                $context = isset($notification) ? $notification->toArray() : ['user' => $user->toArray(), 'data' => $data];
                Log::error($e->getMessage(), $context);
            }
        }

        return $result;
    }
}