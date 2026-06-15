<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\UploadedFile;

interface CampaignRepositoryInterface extends BaseRepositoryInterface
{
	public function fileUpload(UploadedFile $file, string $path);

	public function assignAd($campaign, $adId);

	public function removeAd($campaign, $adId);
}