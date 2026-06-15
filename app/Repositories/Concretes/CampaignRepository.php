<?php

namespace App\Repositories\Concretes;


use App\Models\Campaign;
use App\Repositories\Contracts\CampaignRepositoryInterface;
use App\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CampaignRepository extends BaseRepository implements CampaignRepositoryInterface
{
    protected $model = Campaign::class;

    public function fileUpload(UploadedFile $file, string $path)
    {
        return Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->put($path, $file);
    }

    /**
     * @param User $user
     * @return mixed
     */
    public function getAllByUser(User $user)
    {
        return $user->campaigns;
    }

    public function assignAd($campaign, $adId)
    {
        return $campaign->ads()->attach($adId);
    }

    public function removeAd($campaign, $adId)
    {
        return $campaign->ads()->detach($adId);
    }
}