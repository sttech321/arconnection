<?php

// Spark hardcodes `Storage::disk('public')`.
// Augmentations/uploads hardcode `Storage::disk('s3')` and `Storage::disk('s3Storage')`.
// Set FILESYSTEM_PUBLIC_DRIVER=local in .env for WAMP/dev; production defaults to s3.
$useLocalFilesystem = env('FILESYSTEM_PUBLIC_DRIVER', 's3') === 'local';

$localPublicDisk = function ($subdir) {
    return [
        'driver' => 'local',
        'root' => storage_path('app/public/'.$subdir),
        'url' => env('APP_URL').'/storage/'.$subdir,
        'visibility' => 'public',
    ];
};

$s3Credentials = [
    'key' => env('AWS_ACCESS_KEY_ID'),
    'secret' => env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION'),
];

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    */

    'default' => env('FILESYSTEM_DRIVER', 'public'),

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        // Spark profile photos (paths like profiles/xxx.png)
        'public' => $useLocalFilesystem
            ? $localPublicDisk('')
            : array_merge(['driver' => 's3', 'bucket' => env('AWS_BUCKET2'), 'visibility' => 'public'], $s3Credentials),

        's3public' => $useLocalFilesystem
            ? $localPublicDisk('app-storage')
            : array_merge(['driver' => 's3', 'bucket' => env('AWS_BUCKET2'), 'visibility' => 'public'], $s3Credentials),

        // Main media bucket (augmentation targets, videos, etc.)
        's3' => $useLocalFilesystem
            ? $localPublicDisk('media')
            : array_merge(['driver' => 's3', 'bucket' => env('AWS_BUCKET'), 'visibility' => 'public'], $s3Credentials),

        'trash' => $useLocalFilesystem
            ? $localPublicDisk('trash')
            : array_merge(['driver' => 's3', 'bucket' => env('AWS_BUCKET_TRASH'), 'visibility' => 'public'], $s3Credentials),

        // Preview uploads on create form (AjaxUpController)
        's3Storage' => $useLocalFilesystem
            ? $localPublicDisk('app-storage')
            : array_merge(['driver' => 's3', 'bucket' => env('AWS_BUCKET2'), 'visibility' => 'public'], $s3Credentials),

        'private' => $useLocalFilesystem
            ? $localPublicDisk('private')
            : array_merge(['driver' => 's3', 'bucket' => env('AWS_BUCKET3')], $s3Credentials),

    ],

];
