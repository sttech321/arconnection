<?php

namespace App\Repositories\Concretes;


use App\Models\CampaignAd;
use App\Repositories\Contracts\CampaignAdsRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampaignAdsRepository extends BaseRepository implements CampaignAdsRepositoryInterface
{
    protected $model = CampaignAd::class;

    public function fileUpload(Request $request)
    {   
        $path = '/ads/videos';

        $request->request->add(['s3_path' => $path]);

        return Storage::disk('s3')->put($path, $request->file('video'));
    }
}