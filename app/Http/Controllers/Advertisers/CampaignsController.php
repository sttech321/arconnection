<?php

namespace App\Http\Controllers\Advertisers;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CampaignsController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $campaigns = Auth::user()->campaigns;

        return view('campaigns.index', ['campaigns' => $campaigns]);
    }

    public function show($campaignId)
    {
        return view('campaigns.show', compact('campaignId'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function edit($campaignId)
    {
        return view('campaigns.edit', compact('campaignId'));
    }
}