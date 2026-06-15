<?php
declare(strict_types=1);

namespace App\Services;

use Laravel\Spark\Notification;
use Laravel\Spark\Spark;
use Pusher\PushNotifications\PushNotifications;

/**
 * Class PusherBeamsService
 * @package App\Services
 */
class PusherBeamsService
{
    const MAIN_INTEREST = 'main';

    /** @var array */
    protected $config;

    /** @var PushNotifications */
    protected $client;

    /**
     * PusherService constructor.
     * @param array $options
     * @throws \Exception
     */
    public function __construct(array $options = [])
    {
        $this->config = array_merge(config('services.pusher_beams'), $options);

        $this->client = new PushNotifications($this->config);
    }

    /**
     * @see https://pusher.com/docs/beams/guides/publishing-to-multiple-devices
     *
     * @param array $interests
     * @param array $publishRequest
     * @return object
     * @throws \Exception
     */
    public function publishToInterests(array $interests, array $publishRequest): object
    {
        return $this->client->publishToInterests($interests, $publishRequest);
    }

    /**
     * @see https://pusher.com/docs/beams/guides/publish-to-specific-user
     *
     * @param array $userIds
     * @param array $publishRequest
     * @return object
     * @throws \Exception
     */
    public function publishToUsers(array $userIds, array $publishRequest): object
    {
        return $this->client->publishToUsers(array_map('strval', $userIds), $publishRequest);
    }

    /**
     * @param int $userId
     * @throws \Exception
     */
    public function deleteUser(int $userId): void
    {
        $this->client->deleteUser((string)$userId);
    }

    /**
     * @param int $userId
     * @return array
     * @throws \Exception
     */
    public function generateToken(int $userId): array
    {
        return $this->client->generateToken((string)$userId);
    }

    /**
     * @see https://pusher.com/docs/beams/guides/publishing-to-multiple-devices#differences-between-ios-and-android
     * @see https://pusher.com/docs/beams/guides/publishing-to-multiple-devices#adding-metadata-to-a-notification
     *
     * @param Notification $notification
     * @param array $payload
     * @return array
     */
    public static function convertToPublishRequest(Notification $notification, array $payload = []): array
    {
        if ($notification->title) {
            $title = $notification->title;
        } elseif ($notification->creator) {
            $title = $notification->creator->name;
        } else {
            $title = Spark::product();
        }
        $payload['notificationId'] = (string)$notification->id;

        $publishRequest = [
            'fcm' => [
                'notification' => [
                    'title' => $title,
                    'body' => $notification->body
                ],
                'data' => $payload
            ],
            'apns' => [
                'aps' => [
                    'alert' => [
                        'title' => $title,
                        'body' => $notification->body
                    ],
                    'data' => $payload
                ]
            ]
        ];

        return $publishRequest;
    }
}