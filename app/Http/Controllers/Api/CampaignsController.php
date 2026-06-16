<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignRequest;
use App\Http\Resources\Campaign;
use App\Repositories\Contracts\CampaignRepositoryInterface;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Campaign as ModelCampaign;
use App\Models\CampaignAd;

class CampaignsController extends Controller
{
    protected $campaignRepo;

    public function __construct(CampaignRepositoryInterface $campaignRepo)
    {
        $this->campaignRepo = $campaignRepo;
    }

    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        return Campaign::collection($this->campaignRepo->getAllByUser(Auth::user()));
    }

    public function show(\App\Models\Campaign $campaign)
    {
        return new Campaign($campaign);
    }

    /**
     * @param CampaignRequest $request
     * @return Campaign
     */
    public function store(CampaignRequest $request)
    {
        $data = $request->all();

        $data['user_id'] = Auth::user()->id;
        $data['status'] = Carbon::parse($request->get('end_date'))->isPast()
            ? ModelCampaign::STATUS_EXPIRED : ModelCampaign::STATUS_ACTIVE;

        return new Campaign($this->campaignRepo->store($data));
    }

    public function update($campaignId, CampaignRequest $request)
    {
        $campaign = ModelCampaign::find($campaignId);
        $request_field_exceptions = ['daily_budget'];

        if ($campaign->cta_btn) {
            if (Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->url($campaign->cta_btn) == $request->cta_btn) {
                array_push($request_field_exceptions, 'cta_btn');
            }
        }
        if ($campaign->brand_logo) {
            if (Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->url($campaign->brand_logo) == $request->brand_logo) {
                array_push($request_field_exceptions, 'brand_logo');
            }
        }

        return $this->campaignRepo->update($campaignId, $request->except($request_field_exceptions));
    }

    public function destroy($campaignId)
    {
        if ($this->campaignRepo->destroy($campaignId))
            return response()->json(['success' => true]);
    }

    public function uploadCtaButton(Request $request)
    {
        $request->validate([
            'cta_btn' => 'required|file|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $path = $this->campaignRepo->fileUpload($request->file('cta_btn'), '/cta_buttons/images');

        return response()->json([
            'imagePath' => $path,
            'imageUrl' => Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->url($path)
        ]);
    }

    public function uploadBrandLogo(Request $request)
    {
        $request->validate([
            'brand_logo' => 'required|file|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $path = $this->campaignRepo->fileUpload($request->file('brand_logo'), '/campaigns/brand-logo');

        return response()->json([
            'imagePath' => $path,
            'imageUrl' => Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->url($path)
        ]);
    }

    public function assignAd(\App\Models\Campaign $campaign, $adId)
    {
        $this->authorizeCampaignAccess($campaign);

        $ad = CampaignAd::findOrFail($adId);
        if ((int) $ad->user_id !== (int) Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $this->campaignRepo->assignAd($campaign, $adId);
    }

    public function removeAd(\App\Models\Campaign $campaign, $adId)
    {
        $this->authorizeCampaignAccess($campaign);

        return $this->campaignRepo->removeAd($campaign, $adId);
    }

    /**
     * @param  \App\Models\Campaign  $campaign
     * @return void
     */
    protected function authorizeCampaignAccess(ModelCampaign $campaign)
    {
        if ((int) $campaign->user_id !== (int) Auth::id()) {
            abort(403, 'Forbidden');
        }
    }
}
