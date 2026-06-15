<?php
use App\Http\Resources\ProfileResource;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register the API routes for your application as
| the routes are automatically authenticated using the API guard and
| loaded automatically by this application's RouteServiceProvider.
|
*/

Route::group([
    'middleware' => 'auth:api'
], function () {
//routes admin

    Route::get('/experience/{augmentation_name}', 'Api\ARViewController@ExperienceView');
    Route::get('search', 'Api\SearchController@index')->name('search.index');

    Route::get('/search/showcaseindex', 'Api\SearchController@ShowcaseIndex')->name('search.showcaseindex');
    Route::get('/profile', 'Api\ProfileController@Profile')->name('profile.profile');
    Route::get('/logout', 'Api\ApiController@logout');
    Route::post('/update', 'Api\ApiController@update');
    Route::get('/mypushedexperience/{myteam}', 'Api\ArCommunicatorController@PullPushedExperience');
    Route::get('/getdeepexperience/{deepid}', 'Api\DeepLinkController@GetDeepExperience');
    Route::get('/pulldeeplink/{augmentation_name}', 'Api\DeepLinkController@PullDeepLink');
    Route::get('/user', function (Request $request) {
        return $request->user()->toJson();
    });
    Route::get('/ad/serve', 'Api\AdsController@serve');
    Route::resource('ads', 'Api\AdsController');

});


//Route::get('search/{id}','SearchController@show')->name('search.show');
// Route::get('/test', 'Api\ArCommunicatorController@PullCloudList');
// Route::get('/test2', 'Api\ArCommunicatorController@PullPushedExperience');
//Route::post('/register', 'Api\ApiController@register');
//Route::post('/view', 'Api\ApiController@GuestViewRegister');
Route::get('/myarclouds', 'Api\ArCommunicatorController@PullCloudList')->middleware('auth:api');



Route::get('/exp/{team}', 'Api\ARViewController@TeamViewContoller');
Route::post('campaigns/cta-button-upload', 'Api\CampaignsController@uploadCtaButton');
Route::post('campaigns/brand-logo/upload', 'Api\CampaignsController@uploadBrandLogo');
Route::post('campaigns/{campaign}/ads/{ad}', 'Api\CampaignsController@assignAd');
Route::delete('campaigns/{campaign}/ads/{ad}', 'Api\CampaignsController@removeAd');
//Route::resource('campaigns', 'Api\CampaignsController');
Route::post('ads/video-upload', 'Api\AdsController@videoUpload');

Route::post('guest-identity', 'Api\UserController@guestIdentity');
//Route::post('register', 'Api\UserController@store');
Route::post('federated-identity', 'Api\UserController@federatedIdentity');
Route::apiResource('users', 'Api\UserController')->middleware('auth:api');

Route::get('/pusher/beams-auth', 'Api\PusherBeams@auth')->middleware('auth:api');
Route::put('/notifications/read', 'NotificationController@markAsRead')->middleware('auth:api');

Route::get('/key', 'Api\MobileController@index')->middleware('auth:api');
Route::get('/key2', 'Api\MobileController@keyExchange');
