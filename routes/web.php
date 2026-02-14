<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\WebsiteController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



  Route::get('/index', function () {
      return view('index');
  })->name('index');
//     Route::get('/website', function () {
//       return view('website/index');
//   })->name('website');
  Route::get('/contactus', function () {
      return view('contact');
  })->name('contactus');
  Route::get('/contact', function () {
      return view('website/contact');
  })->name('contact');
  Route::get('/contentform', function () {
      return view('submitcontent');
  })->name('contentform');
  //  Route::get('/submitcontentform', function () {
  //     return view('website/submitcontent');
  // })->name('submitcontentform');
    Route::get('/newindex', function () {
      return view('index1');
  })->name('newindex');
  
  Route::get('/policy', function () {
      return view('privacy_policy');
  })->name('policy');
  
Route::get('/admin',[UserController::class, 'index'])->name('admin');
Route::get('/dashboard',[UserController::class, 'dashBoard'])->name('dashboard');
Route::get('/',[WebsiteController::class, 'index']);
Route::get('/submitcontentform',[UserController::class, 'submitContentForm']);
Route::get('/website',[UserController::class, 'website'])->name('website');
Route::post('/login',[UserController::class, 'login']);
Route::get('/category',[UserController::class, 'category'])->name('category');
Route::get('/addcategory',[UserController::class, 'addCategory']);
Route::post('/savecategory',[UserController::class, 'saveCategory']);
Route::get('/activecat/{id}',[UserController::class, 'activeCat']);
Route::get('/deactivecat/{id}',[UserController::class, 'deactiveCat']);
Route::get('/editcat/{id}',[UserController::class, 'editCat']);
Route::get('/approvevideo/{id}',[UserController::class, 'approveVideo']);
Route::get('/approvevideoweb/{id}',[UserController::class, 'approveVideoWeb']);
Route::get('/deletevideo/{id}',[UserController::class, 'deleteVideo']);
Route::get('/deletewebvideo/{id}',[UserController::class, 'deleteWebVideo']);
Route::get('/deletebanner/{id}',[UserController::class, 'deleteBanner']);
Route::get('/deleteadminvideo/{id}',[UserController::class, 'deleteAdminVideo']);
Route::get('/deletelivevideo/{id}',[UserController::class, 'deleteLiveVideo']);
Route::get('/makevideolive/{id}',[UserController::class, 'makeVideoLive']);
Route::get('/editlivevideo/{id}',[UserController::class, 'editLiveVideo']);
Route::get('/usersvideo',[UserController::class, 'usersVideo'])->name('usersvideo');
Route::get('/userdetails',[UserController::class, 'userDetails'])->name('userdetails');
Route::post('/updatecategory',[UserController::class, 'updateCategory']);
Route::get('/adminvideo',[UserController::class, 'adminVideo'])->name('adminvideo');
Route::get('/allvideo',[UserController::class, 'allVideo'])->name('allvideo');
Route::get('/webvideo',[UserController::class, 'webVideo'])->name('webvideo');
Route::get('/adminuploadvideo',[UserController::class, 'adminUploadVideo'])->name('adminuploadvideo');
Route::get('/adminuploaduservideo',[UserController::class, 'adminUploadUserVideo'])->name('adminuploaduservideo');
Route::get('/subscriptiondetails',[UserController::class, 'subscriptionDetails'])->name('subscriptiondetails');
Route::get('/usersubscriptiondetails',[UserController::class, 'userSubscriptionDetails'])->name('usersubscriptiondetails');
Route::get('/userquery',[UserController::class, 'userQuery'])->name('userquery');
Route::get('/editadminuploadvideo/{id}',[UserController::class, 'editAdminUploadVideo']);
Route::get('/userdetailsbyid/{id}',[UserController::class, 'userDetailsById']);
Route::get('/userdetailsbyid1/{id}',[UserController::class, 'userDetailsById1']);
Route::get('/schedulevideoform/{id}',[UserController::class, 'scheduleVideoForm']);
Route::get('/edituseruploadvideo/{id}',[UserController::class, 'editUserUploadVideo']);
Route::get('/replyuserquery/{id}',[UserController::class, 'replyUserQuery']);
Route::get('/editusersubdetails/{id}',[UserController::class, 'editUserSubDetails']);
Route::post('/uploadvideo',[UserController::class, 'uploadVideo']);
Route::post('/adminuploaduservideos',[UserController::class, 'adminUploadUserVideos']);
Route::post('/savequeryresponse',[UserController::class, 'saveQueryResponse']);
Route::post('/updateadminuploadvideo',[UserController::class, 'updateAdminUploadVideo']);
Route::post('/updateuseruploadvideo',[UserController::class, 'updateUserUploadVideo']);
Route::get('/livevideo',[UserController::class, 'liveVideo'])->name('livevideo');
Route::get('/schedulevideo',[UserController::class, 'scheduleVideo'])->name('schedulevideo');
Route::get('/deletedvideos',[UserController::class, 'deletedVideos'])->name('deletedvideos');
Route::get('/ondemandvideos',[UserController::class, 'onDemandVideos'])->name('ondemandvideos');
Route::post('/scheduleuploadedvideo',[UserController::class, 'scheduleUploadedVideo']);
Route::post('/contactquery',[UserController::class, 'contactQuery']);
Route::post('/uploadvideoweb',[UserController::class, 'uploadVideoWeb']);
Route::post('/updateusersubscription',[UserController::class, 'updateUserSubscription']);
Route::post('/updatelivevideo',[UserController::class, 'updateLiveVideo']);
Route::post('/updatepromocode',[UserController::class, 'updatePromoCode']);
Route::post('/savepromocode',[UserController::class, 'savePromoCode']);
Route::get('/blockondemandvideos/{id}',[UserController::class, 'blockOnDemandVideos']);
Route::get('/editpromocode/{id}',[UserController::class, 'editPromoCode']);
Route::get('/deletepromocode/{id}',[UserController::class, 'deletePromoCode']);
Route::get('/makevideoads/{id}',[UserController::class, 'makeVideoAds']);
Route::get('/makevideoadsfromadmin/{id}',[UserController::class, 'makeVideoAdsFromAdmin']);
Route::get('/makevideoadsfromoriginal/{id}',[UserController::class, 'makeVideoAdsFromOriginal']);
Route::get('/makevideoadsfromweb/{id}',[UserController::class, 'makeVideoAdsFromWeb']);
Route::get('/makevideoadsfromlive/{id}',[UserController::class, 'makeVideoAdsFromLive']);
Route::get('/makevideoadsfromschedule/{id}',[UserController::class, 'makeVideoAdsFromSchedule']);
Route::get('/makeVideoAdsBeforeLive/{id}',[UserController::class, 'makeVideoAdsBeforeLive']);
Route::get('/payforvideo/{id}',[UserController::class, 'payForVideo']);
Route::get('/uservideosbyid/{id}',[UserController::class, 'userVideosById']);
Route::get('/restorevideo/{id}',[UserController::class, 'restoreVideos']);
Route::get('/demo',[UserController::class, 'Demo'])->name('demo');
Route::get('/promocode',[UserController::class, 'promoCode'])->name('promocode');
Route::get('/addpromocode',[UserController::class, 'addPromoCode'])->name('addpromocode');
Route::get('/approvedvideoslist',[UserController::class, 'approvedVideosList'])->name('approvedvideoslist');
Route::get('/editoriginalvideo/{id}',[UserController::class, 'editOriginalVideo']);
Route::post('/updateoriginalvideo',[UserController::class, 'updateOriginalVideo']);
Route::get('/autofillvideos',[UserController::class, 'autofillVideos'])->name('autofillvideos');
Route::get('/todayscheduledvideos',[UserController::class, 'todayScheduledVideos'])->name('todayscheduledvideos');
Route::get('/changevideostatus',[UserController::class, 'changeVideoStatus'])->name('changevideostatus');
Route::get('/admins',[UserController::class, 'admins'])->name('admins');
Route::get('/addadminuser',[UserController::class, 'addAdminUser'])->name('addadminuser');
Route::get('/userslocation',[UserController::class, 'usersLocation'])->name('userslocation');
Route::get('/useractivity',[UserController::class, 'userActivity'])->name('useractivity');
Route::get('/banner',[UserController::class, 'banner'])->name('banner');
Route::get('/addwebsitebanner',[UserController::class, 'addWebsiteBanner'])->name('addwebsitebanner');
Route::get('/blockedvideos',[UserController::class, 'blockedVideos'])->name('blockedvideos');
Route::post('/savebannerimage',[UserController::class, 'saveBannerImage']);
Route::post('/saveadminusers',[UserController::class, 'saveAdminUsers']);
Route::post('/submitcontactdata',[UserController::class, 'submitContactData']);
Route::get('/activeadmin/{id}',[UserController::class, 'activeAdmin']);
Route::get('/deactiveadmin/{id}',[UserController::class, 'deactiveAdmin']);
Route::get('/videosbycat/{id}',[UserController::class, 'videosByCategory']);
Route::get('/userratings/{id}',[UserController::class, 'userRatings']);
Route::get('/deleteadvideo/{id}',[UserController::class, 'deleteAdVideo']);
Route::get('/unblockvideos/{id}',[UserController::class, 'unblockVideos']);
Route::post('/deleteall',[UserController::class, 'deleteAll']);
Route::get('/exportuseranalyticscsv',[UserController::class, 'exportCSVUserAnalytics']);
Route::get('/exportuserdetails',[UserController::class, 'exportUserDetails']);

Route::get('/promotionbanner',[UserController::class, 'PromotionBanner'])->name('promotionbanner');
Route::get('/addpromotionbanner',[UserController::class, 'addPromotionBanner'])->name('addpromotionbanner');
Route::post('/savepromotionbanner',[UserController::class, 'savePromotionBanner'])->name('savepromotionbanner');
Route::get('/editpromotionbanner/{id}',[UserController::class, 'editPromotionBanner'])->name('editpromotionbanner');
Route::post('/updatepromotionbanner',[UserController::class, 'updatePromotionBanner'])->name('updatepromotionbanner');
Route::get('/deletepromotionbanner/{id}',[UserController::class, 'deletePromotionBanner'])->name('deletepromotionbanner');

Route::get('/edit-webseries-episode/{id}',[UserController::class, 'editWebseriesEpisode'])->name('edit-webseries-episode');
Route::get('/edit-webseries-season/{id}',[UserController::class, 'editWebseriesSeason'])->name('edit-webseries-season');
Route::get('/delete-webseries-episode/{id}',[UserController::class, 'deleteWebseriesEpisode'])->name('delete-webseries-episode');
Route::post('/update-webseries-episode',[UserController::class, 'updateWebseriesEpisode'])->name('update-webseries-episode');
Route::post('/update-webseries-season',[UserController::class, 'updateWebseriesSeason'])->name('update-webseries-season');

Route::post('payment', [PayPalController::class, 'payment'])->name('payment');
Route::get('cancel', [PayPalController::class, 'cancel'])->name('cancel');
Route::get('success', [PayPalController::class, 'success'])->name('success');


//Web Series
Route::get('/webserieslist',[UserController::class, 'webseriesList'])->name('webserieslist');
Route::get('/webseriesseason/{id}',[UserController::class, 'webseriesSeason']);
Route::get('/webseriesepisode/{id}',[UserController::class, 'webseriesEpisode']);
Route::get('/addwebseries',[UserController::class, 'addWebseries']);
Route::get('/addwebseriesseason',[UserController::class, 'addWebseries']);
Route::post('/savewebseries',[UserController::class, 'saveWebseries']);
Route::post('/savewebseriesseason',[UserController::class, 'saveWebseries']);
Route::get('/addepisodes/{id}',[UserController::class, 'addEpisode'])->name('addepisodes');

Route::get('/originals',[UserController::class, 'originals'])->name('originals');
Route::get('/addoriginals',[UserController::class, 'addOriginals'])->name('addoriginals');
Route::post('/addoriginalvideos',[UserController::class, 'addOriginalVideos']);
Route::get('/deleteoriginal/{id}',[UserController::class, 'deleteOriginal']);

Route::get('/partner',[UserController::class, 'partner'])->name('partner');
Route::get('/addpartner',[UserController::class, 'addPartner'])->name('addpartner');
Route::post('/savepartners',[UserController::class, 'savePartners'])->name('savepartners');
Route::get('/activepartner/{id}',[UserController::class, 'activePartner']);
Route::get('/deactivepartner/{id}',[UserController::class, 'deactivePartner']);

Route::get('/jobportal',[UserController::class, 'jobPortal'])->name('jobportal');
Route::get('/addjob',[UserController::class, 'addJob'])->name('addjob');
Route::post('/savejobs',[UserController::class, 'saveJobs'])->name('savejobs');
Route::get('/activejob/{id}',[UserController::class, 'activeJob']);
Route::get('/deactivejob/{id}',[UserController::class, 'deactiveJob']);

Route::get('/notification',[UserController::class, 'notification'])->name('notification');
Route::post('/sendnotification',[UserController::class, 'sendNotification'])->name('sendnotification');

Route::get('/awsupload',[UserController::class, 'awsupload'])->name('awsupload');
Route::post('/doawsupload',[UserController::class, 'doAwsUpload'])->name('doawsupload');
Route::get('/awstranscodeingtest',[UserController::class, 'awsTranscodeingTest'])->name('awstranscodeingtest');

Route::get('/useranalytics',[UserController::class, 'userAnalytics'])->name('useranalytics');
Route::get('/useranalyticsdetails/{id}',[UserController::class, 'userAnalyticsDetails']);

Route::get('/livestreamingadmin',[UserController::class, 'liveStreamingAdmin'])->name('livestreamingadmin');
Route::get('/activatestream/{id}',[UserController::class, 'activateStream']);
Route::get('/deactivestream/{id}',[UserController::class, 'deactiveStream']);

//frontend website
Route::get('/website',[WebsiteController::class, 'index'])->name('website');
Route::get('/aboutus',[WebsiteController::class, 'aboutUs'])->name('aboutus');
Route::get('/contact',[WebsiteController::class, 'contact'])->name('contact');
Route::get('/faq',[WebsiteController::class, 'faq'])->name('faq');
Route::get('/login',[WebsiteController::class, 'login'])->name('login');
Route::get('/manageprofile',[WebsiteController::class, 'manageProfile'])->name('manageprofile');
Route::get('/policy',[WebsiteController::class, 'policy'])->name('policy');
Route::get('/signup',[WebsiteController::class, 'signup'])->name('signup');
Route::get('/webcontent',[WebsiteController::class, 'webContent'])->name('webcontent');
Route::get('/playvideo/{id}',[WebsiteController::class, 'playVideo']);
Route::get('/playwebseries/{id}',[WebsiteController::class, 'playWebSeries']);
Route::get('/playoriginals/{id}',[WebsiteController::class, 'playOriginals']);
Route::get('/moviecategories/{id}',[WebsiteController::class, 'movieCategories']);
Route::get('/livetv',[WebsiteController::class, 'liveTV'])->name('livetv');
Route::get('/careers',[WebsiteController::class, 'careers'])->name('careers');
Route::get('/partners',[WebsiteController::class, 'partners'])->name('partners');
Route::get('/advertisements',[WebsiteController::class, 'advertisements'])->name('advertisements');
Route::get('/original',[WebsiteController::class, 'original'])->name('original');
Route::get('/googlelogin',[WebsiteController::class, 'googleLogin'])->name('googlelogin');
Route::post('/addtowatchlist',[WebsiteController::class, 'addToWatchlist']);
Route::get('/livetvs',[WebsiteController::class, 'liveTVs'])->name('livetvs');
Route::post('/userrating',[WebsiteController::class, 'userRating']);
Route::get('/streaming',[WebsiteController::class, 'liveStreaming'])->name('streaming');
Route::get('/masstvstreaming',[WebsiteController::class, 'massliveStreaming'])->name('masstvstreaming');

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return "Cache is cleared";
});

Route::get('logout', function ()
{
    auth()->logout();
    Session()->flush();

    return Redirect::to('/admin');
})->name('logout');

Route::get('logout-web', function ()
{
    auth()->logout();
    Session()->flush();

    return Redirect::to('/website');
})->name('logout-web');
