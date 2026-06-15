<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampaignRequest;
use App\Http\Resources\Campaign;
use App\Repositories\Contracts\CampaignRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign as ModelCampaign;

class CampaignsController extends Controller
{
    /**
     * @var CampaignRepositoryInterface
     */
    protected $campaignRepo;

    /**
     * CampaignsController constructor.
     * @param CampaignRepositoryInterface $campaignRepo
     */
    public function __construct(CampaignRepositoryInterface $campaignRepo)
    {
        $this->campaignRepo = $campaignRepo;
    }

    public function index()
    {
        $campaigns = Auth::user()->campaigns;

        return view('campaigns.index', ['campaigns' => $campaigns]);
    }

    /**
     * @param $campaignId
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show($campaignId)
    {
        return view('campaigns.show', compact('campaignId'));
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('campaigns.create');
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

    /**
     * @param $campaignId
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($campaignId)
    {
        return view('campaigns.edit', compact('campaignId'));
    }
}
