<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignAdRequest;
use App\Http\Resources\CampaignAd;
use App\Models\CampaignAd as CampaignAdModel;
use \App\Http\Resources\Campaign as CampaignResource;
use App\Jobs\ConvertVideoForDownloading;
use App\Models\Campaign;
use App\Models\Video;
use App\Repositories\Contracts\CampaignAdsRepositoryInterface;
use App\Services\AdServeService\AdServeService;
use App\Services\AdServeService\Types\AdServeType;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdsController extends Controller
{
    protected $adsRepo;

    public function __construct(CampaignAdsRepositoryInterface $adsRepo)
    {
        $this->adsRepo = $adsRepo;
    }

    public function index()
    {
        return CampaignAd::collection(CampaignAdModel::where('user_id', request()->user()->id)->get());
    }

    public function show(\App\Models\CampaignAd $ad)
    {
        $this->authorize('view', $ad);
        return new CampaignAd($ad);
    }

    public function store(CampaignAdRequest $request)
    {
        return $this->adsRepo->store($request->all());
    }

    public function update($CampaignAdId, CampaignAdRequest $request)
    {
        return $this->adsRepo->update($CampaignAdId, $request->all());
    }

    public function destroy($CampaignAdId)
    {
        if ($this->adsRepo->destroy($CampaignAdId))
            return response()->json(['success' => true]);
    }

    public function videoUpload(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimes:mp4,mov,avi,wmv|max:51200',
        ]);

        $path = $this->adsRepo->fileUpload($request);

        return response()->json(
            [
                'videoPath' => $path,
                'videoUrl' => Storage::disk('s3')->url($path)
            ]
        );
    }

    /**
     * @return array
     */
    public function serve()
    {

        $user = Auth::user();
        $lastAd = $user->servedAds()->latest()->first();

        $type = new AdServeType();

        if ($lastAd)
            $type->setData($lastAd);

        $service = new AdServeService($type);

        $nextAd = $service->getNextAd();

        $response = [
            'ad' => null,
            'campaign' => null,
            'advertiser' => null
        ];

        if ($nextAd) {

            $user->servedAds()->create([
                'ad_id' => $nextAd->getAdId(),
                'campaign_id' => $nextAd->getCampaignId(),
                'advertiser_id' => $nextAd->getAdvertiserId()
            ]);

            $response['ad'] = new CampaignAd(CampaignAdModel::find($nextAd->getAdId()));
            $response['campaign'] = new CampaignResource(Campaign::find($nextAd->getCampaignId()));
            $response['advertiser'] = User::find($nextAd->getAdvertiserId());

        }

        return $response;
    }
}
