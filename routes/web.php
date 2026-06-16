<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

// Route::get('/', function()
// {
//
// });



// if (env('APP_ENV') === 'production') {
//     URL::forceScheme('https');
// }

// Guest-only auth entry points (register, login, password reset, OAuth)
Route::group(['middleware' => 'guest'], function () {
    Route::post('/register', 'Auth\RegisterController@register')->name('ver_register');
    Route::post('/login', 'Auth\LoginController@login')->name('ver_login');
    Route::post('/password/email', 'Auth\PasswordController@sendResetLinkEmail');
    Route::get('/login/{provider}', 'Auth\SocialController@redirectToProvider');
    Route::get('/login/{provider}/callback', 'Auth\SocialController@handleProviderCallback');
});

Route::get('/', 'WelcomeController@show');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', 'HomeController@show')->name('home');

    Route::post('augmentations/create/target', 'AjaxUpController@imageview')->name('ajaxupload');
    Route::post('augmentations/create/arlogo', 'AjaxUpController@ArImageview')->name('ArImageview');
    Route::post('augmentations/create/ctaBtn', 'AjaxUpController@BtnImageview')->name('BtnImageview');

    Route::post('augmentations/{augmentation}/edit/target', 'AjaxUpController@imageedit')->name('edit_ajaxupload')->where('id', '[0-9]+');
    Route::post('augmentations/{augmentation}/edit/arlogo', 'AjaxUpController@EditArImageview')->name('edit_arimageview')->where('id', '[0-9]+');
    Route::post('augmentations/{augmentation}/edit/ctaBtn', 'AjaxUpController@EditBtnImageview')->name('edit_btnimageview')->where('id', '[0-9]+');
});


Route::group(
    [

        'prefix' => 'augmentations',
    ],
    function () {

        Route::get('/', 'AugmentationsController@index')
            ->name('augmentations.augmentation.index');

        Route::get('/create', 'AugmentationsController@create')
            ->name('augmentations.augmentation.create');

        Route::get('/show/{augmentation}', 'AugmentationsController@show')
            ->name('augmentations.augmentation.show')
            ->where('id', '[0-9]+');

        Route::get('/{augmentation}/edit', 'AugmentationsController@edit')
            ->name('augmentations.augmentation.edit')
            ->where('id', '[0-9]+');

        Route::get('/{augmentation}/PushToDevice', 'PushToDeviceController@CheckForActivePush')
            ->name('augmentations.augmentation.push')
            ->where('id', '[0-9]+');

        Route::post('/', 'AugmentationsController@store')
            ->name('augmentations.augmentation.store');


        Route::put('augmentation/{augmentation}', 'AugmentationsController@update')
            ->name('augmentations.augmentation.update')
            ->where('id', '[0-9]+');

        Route::delete('/augmentation/{augmentation}', 'AugmentationsController@destroy')
            ->name('augmentations.augmentation.destroy')
            ->where('id', '[0-9]+');

        Route::post('/{augmentation}', 'RecoController@makemetadata')
            ->name('augmentations.augmentation.makemeta')
            ->where('id', '[0-9]+');

        Route::delete('/removear/{augmentation}', 'RecoController@removear')
            ->name('augmentations.augmentation.removear')
            ->where('id', '[0-9]+');

        Route::get('/augmentation/video', 'VideosController@store');

        Route::resource('video', 'VideosController');

        Route::resource('audio', 'AudioController');
        //  Route::resource('viewcount', 'Api/ARViewController');
        //  Route::resource('augmentations', 'AugmentationsController');
    

        // Route::get('/search', 'AugmentationsController@search')
        //    ->name('augmentations.augmentation.search');
    
        //Route::get('/search');
        // Route::get('/list','AugmentationsController@list')
        //        ->name('augmentations.augmentation.list');
    }
);




Route::get('/rem_users', [
    'middleware' => 'dev',
    function (App\Models\Augmentation $augmentations) {
        $augmentations = App\Models\Augmentation::all();
        //$users = Users::all();
        $users = \Auth::user()->all();
        return view('rem_users', compact(['augmentations', 'users']));
        // return compact('augmentations');
    }
]);


Route::get('/thumbs', [
    'middleware' => 'dev',
    function (App\Models\Augmentation $augmentations) {
        $augmentations = App\Models\Augmentation::where('active', 'true')->select('name', 'armode', 'live_target_display', 'target_image_url')->orderBy('augmentations.updated_at', 'DESC')->paginate(150);
        //$users = Users::all();
        //$users =  \Auth::user()->all();
        return view('thumbs', compact(['augmentations']));
        // return compact('augmentations');
    }
]);


Route::get('/io_form', [
    'middleware' => 'dev',
    'middleware' => 'auth',
    function () {

        //$users = Users::all();
        $user = \Auth::user();
        return view('io_form/io_form');
        //  return compact('augmentations');
    }
]);

Route::get('/list2', [
    'middleware' => 'dev',
    function (App\Models\Augmentation $augmentations) {
        $augmentations = App\Models\Augmentation::where('active', 'true')->select('name', 'armode', 'live_target_display', 'live_arlogo', 'landing_page_url', 'discription')->orderBy('augmentations.updated_at', 'DESC')->paginate(150);
        //$users = Users::all();
        //$users =  \Auth::user()->all();
        return view('devlist', compact('augmentations'));
        // return compact('augmentations');
    }
]);


Route::get('/hunt', [
    'middleware' => 'dev',
    function (App\Models\Augmentation $augmentations, App\Models\Viewcount $viewcounts) {
        $augmentations = App\Models\Augmentation::all();
        //$users = Users::all();
        //$viewcounts=App\Models\Viewcount::where('team_counts_id', '26')->select('created_at','augmentation_id','viewer_id')->orderBy('viewer_id', 'DESC');
        //$viewcounts=App\Models\Viewcount::where('team_counts_id', '1')->get();
        $viewcounts = App\Models\Viewcount::all();
        $users = \Auth::user()->all();
        //$data['augmentations']=App\Models\Augmentation::all();
        //$data['viewcounts']=App\Models\Viewcount::all();
        //return view('hunt', ['viewcounts'=> $viewcounts, 'augmentations'=> $augmentations, 'users'=>$users]);
        return view('hunt', compact('viewcounts', 'augmentations', 'users'));
        // return compact('augmentations');
    }
]);
Route::get('/hunt/leaderboard', 'HuntController@GetLeaderboardNY_A');
//  Route::get('/hunt2', 'HuntController@GetLeaderboardNY_A',['middleware' => 'dev']);




Route::group(['middleware' => 'dev'], function () {

    Route::get('showcase-select', 'ShowcaseSelectController@ShowcaseSelect')->name('showcase-select');
    Route::get('showcase-set/{augmentation}/{rank}', 'ShowcaseSelectController@ShowcaseSet')->name('showcase-set');
});






//  Route::get('/targetsAll', ['middleware' => 'dev', function (App\Models\Augmentation $augmentations) {
//   $augmentations = App\Models\Augmentation::all();
//
//   //$users = Users::all();
//   $users =  \Auth::user()->all();
// return view('targetsAll',  compact(['augmentations', 'users']));
//       // return compact('augmentations');
//  }]);


// Route::get('/learn', ['middleware' => 'web', function () {

//  return view('/learn');
// return compact('augmentations');
// }]);




// Route::get('/hitindex','ViewcountController@index')->name('viewindex');
// Route::get('/count','ViewcountController@create')->name('viewcounter');
// Route::post('/addhit', 'ViewcountController@store');


// Route::group(
// [
//
//     'prefix' => 'arconnects',
// ], function () {
//
//     Route::get('/', 'ArconnectController@index')
//          ->name('arconnects.arconnect.index');
//
//     Route::get('/create','ArconnectController@create')
//          ->name('arconnects.arconnect.create');
//
//     Route::get('/show/{augmentation}','ArconnectController@show')
//          ->name('arconnects.arconnect.show')
//          ->where('id', '[0-9]+');
//
//     Route::post('/', 'AugmentationsController@store')
//           ->name('arconnects.arconnect.store');
//
//     // Route::put('arconnects/{augmentation}', 'ArconnectController@update')
//     //      ->name('arconnects.arconnect.update')
//     //      ->where('id', '[0-9]+');
//
//     Route::delete('arconnects/{arconnect}','ArconnectController@destroy')
//          ->name('arconnects.arconnect.destroy')
//          ->where('id', '[0-9]+');
//
//
//
//
// });

Route::group(['middleware' => 'auth'], function () {
    Route::resource('campaigns', 'CampaignsController');
    Route::resource('ads', 'AdsController');
    Route::resource('api/campaigns', 'Api\CampaignsController');

    // Campaign/ad uploads and assignments — session auth (Vue axios + CSRF)
    Route::post('api/campaigns/cta-button-upload', 'Api\CampaignsController@uploadCtaButton');
    Route::post('api/campaigns/brand-logo/upload', 'Api\CampaignsController@uploadBrandLogo');
    Route::post('api/campaigns/{campaign}/ads/{ad}', 'Api\CampaignsController@assignAd');
    Route::delete('api/campaigns/{campaign}/ads/{ad}', 'Api\CampaignsController@removeAd');
    Route::post('api/ads/video-upload', 'Api\AdsController@videoUpload');
});

Route::group(['prefix' => 'advertisers', 'as' => 'advertisers.', 'middleware' => 'role:advertiser'], function () {
    Route::get('/', 'Advertisers\AdvertiserController@index')->name('index');
    Route::resource('ads', 'Advertisers\AdsController');
    Route::resource('campaigns', 'Advertisers\CampaignsController');
});



// Notifications
Route::get('/notifications/recent', 'NotificationController@recent');

//Admin UI
Route::group(['prefix' => 'admin', 'middleware' => 'role:admin'], function () {
    Route::post('/users/add-role', 'Api\Admin\UserController@addRoleToUser');
    Route::post('/users/remove-role', 'Api\Admin\UserController@removeRoleToUser');
    Route::get('/users/{id}', 'Api\Admin\UserController@show');
    Route::get('/users/search/{term}', 'Api\Admin\UserController@searchUsers');
    Route::get('/users', 'Api\Admin\UserController@index');
});

// Teams...
if (Spark::usesTeams()) {
    $pluralTeamString = str_plural(Spark::teamString());

    // General Settings...
    Route::get('/settings/' . $pluralTeamString . '/roles', 'Settings\Teams\TeamMemberRoleController@all');

    // Invitations...
    Route::post('/settings/' . $pluralTeamString . '/{team}/bulk-invitations', 'Settings\Teams\MailedInvitationController@bulkStore')->middleware('role:licensed');

    Route::get('/' . $pluralTeamString . '/{team}/switch', 'TeamController@switchCurrentTeam');

    Route::post('/settings/' . $pluralTeamString . '/buy/viewpacks', 'TeamController@buyViewPacks');

    Route::post('/settings/' . $pluralTeamString . '/create/manual/subscription/{team_id}', 'TeamController@createSubscription');

    Route::post('/settings/' . $pluralTeamString . '/create/enterprise/cloud', 'TeamController@createEnterpriseCloud');
}
