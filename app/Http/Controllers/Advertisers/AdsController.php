<?php

namespace App\Http\Controllers\Advertisers;


use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignAdRequest;
use App\Http\Resources\CampaignAd;
use App\Models\CampaignAd as CampaignAdModel;
use App\Repositories\Contracts\CampaignAdsRepositoryInterface;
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

    public function create()
    {
        return view('ads.create');
    }

    public function edit($adId)
    {
        return view('ads.edit', compact('adId'));
    }

    public function store(CampaignAdRequest $request)
    {
        $data = $request->getData();
        return $this->adsRepo->store($data);
    }

    public function update($campaignAdId, CampaignAdRequest $request)
    {
        $campaign = CampaignAdModel::find($campaignAdId);
        $this->authorize('update', $campaign);
        
        // To delete the last folder before creating a new one
        Storage::disk('s3')->delete($campaign->video_url);

        $data = $request->getData($campaignAdId);
        return $this->adsRepo->update($campaignAdId, $data);
    }

    public function destroy($CampaignAdId)
    {
        if ($this->adsRepo->destroy($CampaignAdId))
            return response()->json(['success' => true]);
    }
}