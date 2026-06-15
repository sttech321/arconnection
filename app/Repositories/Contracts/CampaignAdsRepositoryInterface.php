<?php
namespace App\Repositories\Contracts;


use Illuminate\Http\Request;

interface CampaignAdsRepositoryInterface extends BaseRepositoryInterface
{
    public function fileUpload(Request $request);
}