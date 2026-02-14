<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DataTables;
use Session;
use Crypt;
use Validator;
use Illuminate\Support\Facades\Hash;
use App\Providers\RouteServiceProvider;
use App\Models\Video;
use App\Models\User;
use App\Models\Category;
use App\Models\LiveVideo;
use App\Models\AdVideo;
use App\Models\UserQuery;
use App\Models\PromoCode;
use App\Models\Subscription;
use App\Models\Contact;
use App\Models\Admin;
use App\Models\Banner;
use App\Models\Notification;
use App\Models\RateVideo;
use App\Models\PromotionBanner;
use App\Models\Device;
use App\Models\Original;
use App\Models\VideoPauseDetail;
use App\Models\WatchList;
use App\Models\Partner;
use App\Models\LiveStreaming;

class WebsiteController extends Controller
{
         
    public function index(Request $request){
         if(isset($_GET['code'])){
           $code = $_GET['code'];
          // print_r($code);die;
           $res = $this->GetAccessToken($code);
           //print_r($res['access_token']);die;
           $access_token = $res['access_token'];
           $result = $this->GetUserProfileInfo($access_token);
           //print_r($result['picture']);die;
           $email = $result['email'];
           $checkemail = User::where('email', $email)->first();
           if(!empty($checkemail)){
               // print_r($checkemail);die;
             $user_id =  $checkemail->id;  
             $data = ['google_id' => $result['id'], 'profile_picture' => $result['picture']];
             $where = ['email' => $result['email']];
             $dbupdate = User::where($where)->update($data);
            }else{
               $data = [
                   'google_id' => $result['id'],
                   'email' => $result['email'],
                   'profile_picture' => $result['picture']
               ];

               $daupdate = User::create($data);
               $user_id = $daupdate->id;
            }
           
           $request->session()->put('user_id',$user_id);
           $request->session()->put('googleid',$result['id']);
           $request->session()->put('email',$result['email']);
           $request->session()->put('profile_picture',$result['picture']);

           $category = "What's Your Mass?";
          // $ondemands = LiveVideo::where('type','2')->orderBy('id','desc')->limit(10)->get()->toArray();
           $ondemands1 = LiveVideo::where('type','2')->orderBy('id','desc')->limit(10)->get()->toArray();
           $unique_arr = array_unique(array_column($ondemands1 , 'source'));
           $newarray[] = array_intersect_key($ondemands1 , $unique_arr);  
           $ondemands = call_user_func_array('array_merge', $newarray);
             foreach($ondemands as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','ondemand')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
               $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $ondemand[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $ondemand[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }           
                    
         } 
           $webseriesss = Video::where('category','Web Series')->orderBy('id','desc')->limit(10)->get()->toArray();
           foreach($webseriesss as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','webseries')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
              $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $webseries[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $webseries[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }        
         }
           $original = Original::where('status','1')->orderBy('id','desc')->limit(10)->get()->toArray();
            foreach($original as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','original')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $originals[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $originals[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }            
           
        }
           $banner = Banner::orderBy('id','desc')->limit(10)->get();
           $promotionbanner = PromotionBanner::where('status',1)->where('deleted_at',null)->orderBy('id','desc')->limit(10)->get();
           $massvideos = Video::where('category', $category)->where('status',1)->where('admin_approved',1)->orderBy('id','desc')->limit(10)->get()->toArray();
            foreach($massvideos as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','whatsyourmass')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
             
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $massvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $massvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }            
           
        } 
       // print_r($massvideo);die;
           $notification = $this->usersNotification();
            $latestvideoss = Video::orderBy('created_at','desc')->limit(1)->first();
        
        $latestoriginalvideos = Original::orderBy('created_at','desc')->limit(1)->first();
         if(strtotime($latestvideoss->created_at) > strtotime($latestoriginalvideos->created_at)){
             $latest = $latestvideoss;
             $latest_category = $latest->category;
            
          $latestvideossss = Video::where('videos.category', $latest->category)->where('videos.admin_approved', "1")->orderBy('videos.created_at','desc')->limit(10)->get()->toArray();
         }else{
             $latest = $latestoriginalvideos;
             $latestvideossss = Original::orderBy('created_at','desc')->limit(10)->get()->toArray();
         }
          
         foreach($latestvideossss as $valsss){
            $data = $valsss;
           // print_r($valsss['id']); echo "</br>";
             $watchlistdetails = WatchList::where('video_id',$valsss['id'])->where('user_id',$user_id)->where('type', $latestvideoss->category)->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$valsss['id'])->where('user_id',$user_id)->first();
             
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$valsss['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$valsss['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$valsss['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $massvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$valsss['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$valsss['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $latestvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    } 

           
        } 
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/homepage', compact('ondemand','webseries','banner','originals','promotionbanner','massvideo','notification','latestvideo','streamdetails'));


       }elseif(session()->has('email')){
          // print_r('hi');die;
            $data = session()->all();
           // $user_id = $data['user_id'];
            $user_id = "72";
           // print_r($data);die;
            $email = $data['email'];

           $category = "What's Your Mass?";
          // $ondemands = LiveVideo::where('type','2')->orderBy('id','desc')->limit(10)->get()->toArray();
           $ondemands1 = LiveVideo::where('type','2')->orderBy('id','desc')->limit(10)->get()->toArray();
           $unique_arr = array_unique(array_column($ondemands1 , 'source'));
           $newarray[] = array_intersect_key($ondemands1 , $unique_arr);  
           $ondemands = call_user_func_array('array_merge', $newarray);
           if(!empty($ondemands)){
             foreach($ondemands as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','ondemand')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
               $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $ondemand[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $ondemand[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }           
                    
         }
           }else{
              $ondemand[] = []; 
           }
        // print_r($ondemand);die;
           $webseriesss = Video::where('category','Web Series')->orderBy('id','desc')->limit(10)->get()->toArray();
           if(!empty($webseriesss)){
           foreach($webseriesss as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','webseries')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
              $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $webseries[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $webseries[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }        
         }
           }else{
              $webseries[] = []; 
           }
         //print_r($webseries);die;
           $original = Original::where('status','1')->orderBy('id','desc')->limit(10)->get()->toArray();
           if(!empty($originals)){
            foreach($original as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','original')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $originals[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $originals[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }            
           
        }
           }else{
              $originals[] = []; 
           }
        //print_r($originals);die;
           $banner = Banner::orderBy('id','desc')->limit(10)->get();
           $promotionbanner = PromotionBanner::where('status',1)->where('deleted_at',null)->orderBy('id','desc')->limit(10)->get();
           $massvideos = Video::where('category', $category)->where('status',1)->where('admin_approved',1)->orderBy('id','desc')->limit(10)->get()->toArray();
           if(!empty($massvideos)){
            foreach($massvideos as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','whatsyourmass')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
             
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $massvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $massvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    } 

           
        } 
           }else{
              $massvideo[] = []; 
           }
       // print_r($massvideo);die;
           $notification = $this->usersNotification();
            $latestvideoss = Video::orderBy('created_at','desc')->limit(1)->first();
        $latestoriginalvideos = Original::orderBy('created_at','desc')->limit(1)->first();
        if(!empty($latestvideoss) && !empty($latestoriginalvideos)){
         if(strtotime($latestvideoss->created_at) > strtotime($latestoriginalvideos->created_at)){
             $latest = $latestvideoss;

             $latest_category = $latest->category;
             
          
             $latestvideossss = Video::where('videos.category', $latest->category)->where('videos.admin_approved', "1")->orderBy('videos.created_at','desc')->limit(10)->get()->toArray();
         }else{
             $latest = $latestoriginalvideos;
             $latestvideossss = Original::orderBy('created_at','desc')->limit(10)->get()->toArray();
         }
        }else{
           $latestvideossss = []; 
        }
        // print_r($latestvideoss->category);die;
         if(!empty($latestvideossss)){
         foreach($latestvideossss as $valsss){
            $data = $valsss;
             $watchlistdetails = WatchList::where('video_id',$valsss['id'])->where('user_id',$user_id)->where('type', $latestvideoss->category)->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$valsss['id'])->where('user_id',$user_id)->first();
             
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$valsss['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$valsss['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$valsss['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $massvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$valsss['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$valsss['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $latestvideo[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    } 

           
        } 
         }else{
           $latestvideo[] = []; 
        }
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/homepage', compact('ondemand','webseries','banner','originals','promotionbanner','massvideo','notification','latestvideo','streamdetails'));
       }else{
         //  print_r('hello');die;
        $category = "What's Your Mass?";
        //$ondemand = LiveVideo::where('type','2')->orderBy('id','desc')->limit(10)->get()->toArray();
        $ondemands1 = LiveVideo::where('type','2')->orderBy('id','desc')->limit(10)->get()->toArray();
        $unique_arr = array_unique(array_column($ondemands1 , 'source'));
        $newarray[] = array_intersect_key($ondemands1 , $unique_arr);  
        $ondemand = call_user_func_array('array_merge', $newarray);
        $webseries = Video::where('category','Web Series')->orderBy('id','desc')->limit(10)->get()->toArray();
        $originals = Original::where('status','1')->orderBy('id','desc')->limit(10)->get()->toArray();
        $banner = Banner::orderBy('id','desc')->limit(10)->get();
        $promotionbanner = PromotionBanner::where('status',1)->where('deleted_at',null)->orderBy('id','desc')->limit(10)->get();
        $massvideo = Video::where('category', $category)->where('status',1)->where('admin_approved',1)->orderBy('id','desc')->limit(10)->get(); 
        //print_r($promotionbanner);die;
        $notification = $this->usersNotification();
         $latestvideoss = Video::orderBy('created_at','desc')->limit(1)->first();
        $latestoriginalvideos = Original::orderBy('created_at','desc')->limit(1)->first();
        // print_r($latestoriginalvideos);die;
        if(!empty($latestvideoss) && !empty($latestoriginalvideos)){
         if(strtotime($latestvideoss->created_at) > strtotime($latestoriginalvideos->created_at)){
             $latest = $latestvideoss;
             $latest_category = $latest->category;
          $latestvideo = Video::where('videos.category', $latest->category)->where('videos.admin_approved', "1")->where('videos.status', "1")->orderBy('videos.created_at','desc')->limit(10)->get()->toArray();
         }else{
             $latest = $latestoriginalvideos;
             $latestvideo = Original::where('status','1')->orderBy('created_at','desc')->limit(10)->get()->toArray();
         }
        }else{
            $latest = [];
            $latestvideo = [];
        }
         $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/homepage', compact('ondemand','webseries','banner','originals','promotionbanner','massvideo','notification','latestvideo','streamdetails'));
       }
    }

    public function aboutUs(){
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
    	return view('frontend/aboutus', compact('notification','streamdetails'));
    }

    public function faq(){
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
    	return view('frontend/faq', compact('notification'), compact('notification','streamdetails'));
    }

    public function login(){
    	return view('frontend/login', compact('notification'));
    }

    public function manageProfile(){
      
       $data = session()->all();
       $user_id = $data['user_id'];
       $user_details = User::where('id', $user_id)->first();
       //dd($user_details);die;
        $videos = Video::where('user_id',$user_id)->orderBy('created_at','desc')->get()->toArray();
       // print_r($videos);die;
        if(!empty($videos)){
         foreach($videos as $val){
            $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
            print_r($ratingdetails);die;
             if(!empty($ratingdetails)){
                $is_rated = true;
                $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                $totalusersrated = count($userratingdetails);
                 if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                $avgrate = $totalrating/$totalusersrated;
                }
                $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                if(empty($userlastrating)){
                    $userlastrating = 0;
                }else{
                   $userlastrating = $userlastrating->rating; 
                }         
                 
             }else{
                  $is_rated = false;
                $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                $totalusersrated = count($userratingdetails);
                 if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                $avgrate = $totalrating/$totalusersrated;
                }
                 $userlastrating = 0; 
             }
                  $data = array(
                        'id'=> $val['id'],
                        'user_id'=> $val['user_id'],
                        'title'=> $val['title'],
                        'source'=> 'https://d3ogz6xbro5l3w.cloudfront.net/'.$val['source_key'],
                        'subtitle'=> $val['subtitle'],
                        'thumb'=> url('images').'/'.$val['thumb'],
                        'category'=> $val['category'],
                        'admin_approved'=> $val['admin_approved'],
                        'status'=> $val['status'],
                      );
                     
                $new[] = array_merge($data, array('earning' => '0', 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));      
              }
          }else{
               $new = [];
              }
            $usersvideos = $new;
       $notification = $this->usersNotification();
       $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
       return view('frontend/profile', compact('user_details','notification','usersvideos','streamdetails'));
    }

    public function policy(){
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
    	return view('frontend/privacy-policy', compact('notification'), compact('notification'), compact('notification','streamdetails'));
    }

    public function signup(){
    	return view('frontend/sign-up');
    }

    public function contact(){
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
    	return view('frontend/contact', compact('notification'), compact('notification','streamdetails'));
    }
    
    public function careers(){
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/career', compact('notification','streamdetails'));
    }
    
     public function partners(){
         $partners = Partner::where('status','1')->orderBy('id','desc')->get();
         $notification = $this->usersNotification();
         $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/partners', compact('partners','notification','streamdetails'));
    }
    
    public function advertisements(){
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/advertisement', compact('notification','streamdetails'));
    }
    
    public function original(){
        if (session()->get('user_id')){
       $data = session()->all();
          $user_id = $data['user_id'];
        $original = Original::where('status','1')->orderBy('id','desc')->get()->toArray();
        foreach($original as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','original')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $videos[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $videos[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }            
           
        }
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/original', compact('videos','notification','streamdetails'));
         }else{
            return redirect()->route('website');
          } 
    }
    
    public function webContent(){
        $category = Category::where('name','!=', 'Web Series')->where('name', '!=', 'Advertisement')->where('status',1)->get();
       // print_r($category);die;
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/submitcontent', compact('category','notification','streamdetails'));
    }
    
    public function playVideo(Request $request,$id){
       // print_r($id);die;
       $videos = LiveVideo::where('id',$id)->first();
       $notification = $this->usersNotification();
       $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/movie-details', compact('videos','notification','streamdetails'));
    }
    
    public function playWebSeries(Request $request,$id){
        $videos = Video::where('id',$id)->first();
        $notification = $this->usersNotification();
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/movie-details', compact('videos','notification','streamdetails')); 
    }
    
    public function playOriginals(Request $request,$id){
       // print_r($id);die;
       $videos = Original::where('id',$id)->first();
      // print_r($videos);die;
       $notification = $this->usersNotification();
       $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/movie-details', compact('videos','notification','streamdetails'));   
    }
    
    public function movieCategories(Request $request,$id){
    	if(session()->has('email')){
        $data = session()->all();
          $user_id = $data['user_id'];
        if($id == "videoondemand"){
            $videos = LiveVideo::where('type',2)->orderBy('id','desc')->limit(5)->get();
            //$ondemands = LiveVideo::where('type',2)->orderBy('id','desc')->get()->toArray();
            $ondemands1 = LiveVideo::where('type','2')->orderBy('id','desc')->get()->toArray();
           $unique_arr = array_unique(array_column($ondemands1 , 'source'));
           $newarray[] = array_intersect_key($ondemands1 , $unique_arr);  
           $ondemands = call_user_func_array('array_merge', $newarray);
               foreach($ondemands as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','ondemand')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
               $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }           
                    
         } 
            $title = "Video On Demand";
        }elseif($id == "webseries"){
            $videos = Video::where('category','Web Series')->orderBy('id','desc')->limit(5)->get();
            $ondemands = Video::where('category','Web Series')->orderBy('id','desc')->get()->toArray();
             foreach($ondemands as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','webseries')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
               $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }           
                    
         } 
            $title = "Web Series";
            //print_r($videos);die;
        }elseif($id == "originals"){
            //print_r($id);die;
           $videos = Original::where('status','1')->orderBy('id','desc')->limit(5)->get();
            $ondemands = Original::where('status','1')->orderBy('id','desc')->get()->toArray();
             foreach($ondemands as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','original')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
               $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }           
                    
         } 
            $title = "Originals";  
        }elseif($id = "whatsyourmass"){
             $category = "What's Your Mass?";
            $videos = Video::where('category',$category)->orderBy('id','desc')->limit(5)->get();
            $ondemands = Video::where('category',$category)->orderBy('id','desc')->get()->toArray();
            foreach($ondemands as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->where('type','whatsyourmass')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
               $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $videosdetails[] = array_merge($data, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }           
                    
         } 
            $title = "What's Your Mass?";
        }else{

        }
         if(session()->has('email')){
          $data = session()->all();
          $user_id = $data['user_id'];
          $user_email = $data['email'];
          
          $result = $this->fetchHomeScreenData($user_id);
         // print_r($result);die;
          $notification = $this->usersNotification();
          $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/movie-category', compact('videos','videosdetails','title','result','notification','streamdetails'));
        }else{
        echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "OOPS!",
                    text: "Please Login To Enjoy MassTV Services!",
                    type: "warning",
                    confirmButtonText: "Ok"
                }, function() {
                    window.location = "https://masstv.app/";
                }, 1000);
            });
            </script> ';   
        }
      }else{
          echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "OOPS!",
                    text: "Please Login To Enjoy MassTV Services!",
                    type: "warning",
                    confirmButtonText: "Ok"
                }, function() {
                    window.location = "https://masstv.app/";
                }, 1000);
            });
            </script> ';   
      }  
        
    }
    
    public function liveTV(){
       // $url = "http://44.238.240.101/api/livevideo";
        $videos = $this->liveVideo();
        //$videos = json_decode($videos);
       // print_r($videos);die;
        $notification = $this->usersNotification();
        if(!empty($videos[0])){
         $videos = $videos;
        }else{
        echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
        
        }
       // dd($videos);die;
        $streamdetails =  LiveStreaming::orderBy('id','desc')->first();
        return view('frontend/movie-live', compact('videos','notification','streamdetails'));
    }
    
   

      /**
     * function to fetch live video
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function liveVideo(){
         $live= User::fetchLiveVideo(); 
        // print_r($live);die;
         if(!empty($live[0])){
             date_default_timezone_set("America/Los_Angeles");
            $time = date("H:i:s");
            $timestamp = strtotime($time) + 60*60;
            $time_after = date('H:i:s', $timestamp);
           // print_r($time); echo'<br>'; print_r($time_after);die;
            $date = date('Y-m-d');
           // print_r($date);die;
             foreach($live as $val){
                 $data = array();
                  //print_r($time);echo('<br>');print_r($val->id);die;
                 if($val->schedule_date = $date and $val->schedule_time <= $time and $val->duration > $time){
                    //print_r("hello");die;
                    $srt = Video::where('source',$val->source)->select('srt')->first();
                     if(!empty($srt->srt)){
                         $srt = url('subtitle').'/'.$srt->srt;
                     }else{
                         $srt = '';
                     }
                 $data = array(
                'id' => $val->id,
                //'user_id' => $val->user_id,
                'title' => $val->title,
                'source_ad' => url('videos').'/6.1.mp4',
                'source' => 'https://d3ogz6xbro5l3w.cloudfront.net/'.$val->source_key,
                'subtitle' => $val->subtitle,
                'thumb' => url('images').'/'.$val->thumb,
                'category' => $val->category,
                'schedule_time' => $val->schedule_time,
                'schedule_date' => $val->schedule_date,
                'duration' => $val->duration,
                'video_type' => 'live',
                'srt' => $srt
                );
               
              } 
              // print_r($data);die; 
                $success = $data;
               return $success; 
             } 
            //print_r($data);die; 
             if($data){
               $success = $data;
               return $success; 
             }else{
                // return $this->sendError('Unauthorised.', ['error'=>'No live video found.']); 
              $offset = "1"; 
              $limit = "1";
           //  $res = AdVideo::where('status','1')->inRandomOrder()->get(); 
              $res = Video::where('category','Songs')->where('status','1')->where('admin_approved','1')->inRandomOrder()->get();
               foreach($res as $val){
                   $srt = Video::where('source',$val->source)->select('srt')->first();
                    if(!empty($srt->srt)){
                         $srt = url('subtitle').'/'.$srt->srt;
                     }else{
                         $srt = '';
                     }
                    $data = array(
                        'id' => $val->id,
                        //'user_id' => $val->user_id,
                        'title' => $val->title,
                        'source_ad' => url('videos').'/6.1.mp4',
                        'source' => 'https://d3ogz6xbro5l3w.cloudfront.net/'.$val->source_key,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category,
                        // 'schedule_time' => $val->schedule_time,
                        // 'schedule_date' => $val->schedule_date,
                        // 'duration' => $val->duration,
                        'video_type' => $val->category,
                        'srt' => $srt
                        );
                 $date = date('Y-m-d');
                // $time = date('H:i:s');
                 $live = LiveVideo::where('schedule_date', $date)->where('schedule_time','>=', $time)->get(); 
                 $new_array = array_merge($data, ['livevideo_details' => $live]);
                 
               }//print_r($new_array);die;
              if(!empty($new_array)){
                $success = $new_array;
               return $success; 
             // print_r($new_array);die; 
              }else{
                 return false;   
              }
             }
         }else{

             date_default_timezone_set("America/Los_Angeles");
            $time = date("H:i:s");
            $timestamp = strtotime($time) + 60*60;
            $time_after = date('H:i:s', $timestamp);
           // print_r($time); echo'<br>'; print_r($time_after);die;
            $date = date('Y-m-d');
                $offset = "1"; 
              $limit = "1";
            // $res = AdVideo::where('status','1')->inRandomOrder()->get();
              $res = Video::where('category','Songs')->where('status','1')->where('admin_approved','1')->inRandomOrder()->get(); 
               foreach($res as $val){
                   $srt = Video::where('source',$val->source)->select('srt')->first();
                    if(!empty($srt->srt)){
                         $srt = url('subtitle').'/'.$srt->srt;
                     }else{
                         $srt = '';
                     }
                    $data = array(
                        'id' => $val->id,
                        //'user_id' => $val->user_id,
                        'title' => $val->title,
                        'source_ad' => url('videos').'/6.1.mp4',
                        'source' => 'https://d3ogz6xbro5l3w.cloudfront.net/'.$val->source_key,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category,
                        // 'schedule_time' => $val->schedule_time,
                        // 'schedule_date' => $val->schedule_date,
                        // 'duration' => $val->duration,
                        'video_type' => $val->category,
                        'srt' => $srt
                        );
                 $date = date('Y-m-d');
                // $time = date('H:i:s');
                 $live = LiveVideo::where('schedule_date', $date)->where('schedule_time','>=', $time)->get(); 
                 $new_array = array_merge($data, ['livevideo_details' => $live]);
                 
               }//print_r($new_array);die;
              if(!empty($new_array)){
                $success = $new_array;
               return $success; 
             // print_r($new_array);die; 
              }else{
                 return false;   
              } 
         }
     }


    /**
     * function for fetching data for home screen
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchHomeScreenData($user_id){
        //$user_id = $request->user_id;
        $categories = User::fetchCategoryList();
        $new_array = [];
        foreach($categories as $val){
            if(!empty($val->banner_image)){
                $banner_image = url('images').'/'.$val->banner_image;
            }else{
                $banner_image = null;
            }
            $data = array(
                'id' => $val->id,
                'name' => $val->name,
                'banner_image' => url('images').'/'.$categories[0]->banner_image,
                'source_ad' => url('videos').'/6.1.mp4',
            );
            
            $query = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')->where('videos.category', $val->name)->where('videos.admin_approved', "1")->where('videos.status', "1")->orderBy('videos.created_at','desc');
            if($val->name == 'Web Series'){
                $query = $query->groupBy('videos.title');
            }
            
            $list  = $query->offset(0)->limit(15)->get();
            $count = $query->count();
            $success = [];
            if(!empty($list[0])){
                
                foreach($list as $live){
                     $playback = VideoPauseDetail::where('user_id', $user_id)->where('video_id', $live->id)->orderBy('id','desc')->first();
                     if(empty($playback)){
                         $playback_time = "00:00:00";
                     }else{
                         $playback_time = $playback->playback_time;
                     }
                     if(!empty($live->srt)){
                         $srt = url('subtitle').'/'.$live->srt;
                     }else{
                         $srt = '';
                     }
                    $new = array(
                        'id' => $live->id,
                        'user_id' => $live->user_id,
                        'title' => $live->title,
                        'source_ad' => url('videos').'/6.1.mp4',
                        'source' => 'https://d3ogz6xbro5l3w.cloudfront.net/'.$live->source_key,
                        'srt' => $srt,
                        'subtitle' => $live->subtitle,
                        'thumb' => url('images').'/'.$live->thumb,
                        'category' => $live->category,
                        'total_video_count' => $count,
                        'playback_time' => $playback_time,
                        'banner_image' => isset($live->banner_image)?url('images').'/'.$live->banner_image:'',
                    );
                 
                    $watchlistdetails = WatchList::where('video_id',$live->id)->where('user_id',$user_id)->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    $ratingdetails = RateVideo::where('video_id',$live->id)->where('user_id',$user_id)->first();
                     if(!empty($ratingdetails)){
                        $is_rated = true;
                        $totalrating = RateVideo::where('video_id',$live->id)->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$live->id)->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                        $userlastrating = RateVideo::where('video_id',$live->id)->where('user_id',$user_id)->orderBy('id','desc')->first();
                        $success[] = array_merge($new, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
                    }else{
                         $is_rated = false;
                        $totalrating = RateVideo::where('video_id',$live->id)->sum('rating');
                        $userratingdetails = RateVideo::where('video_id',$live->id)->get();
                        $totalusersrated = count($userratingdetails);
                         if($totalusersrated == 0){
                            $avgrate = 0;
                        }else{
                        $avgrate = $totalrating/$totalusersrated;
                        }
                         $userlastrating = 0;
                         $success[] = array_merge($new, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated,'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));
                    }    
                }
                $new_array[] = array_merge($data, ['video_list' => $success]);
            }
             
           
        }

        $promotion_banner = PromotionBanner::where('deleted_at',null)->where('status',1)->get()->toArray();
        foreach ($promotion_banner as $key => &$value) {
            if(!empty($value['banner_image']) && file_exists(base_path('images/').$value['banner_image'])){
                $value['banner_image'] = url('images').'/'.$value['banner_image'];
            }else{
                unset($promotion_banner[$key]);
                $value['banner_image'] = '';
            }
        }

        $success = ['category_list' => $new_array,'promotion_banners' => $promotion_banner];
        return $success;
   
    } 

     public function googleLogin(){
       // print_r("hello");die;
       /* Google App Client Id */
        define('CLIENT_ID', '900790170885-qslj31mrmnvusskp4p3utekektco6dg0.apps.googleusercontent.com');
        
        /* Google App Client Secret */
        define('CLIENT_SECRET', '6548eL0noJUDHCaoSy61TIL7');
        
        /* Google App Redirect Url */
        define('CLIENT_REDIRECT_URL', 'https://masstv.app/website');
        
        $client_id = '900790170885-qslj31mrmnvusskp4p3utekektco6dg0.apps.googleusercontent.com';
        $redirect_uri = 'https://masstv.app/website';
        $client_secret = 'X1GcnVrGvKmad6ir-ie-lbOj';
        
      //  $login_url = 'https://accounts.google.com/o/oauth2/v2/auth?scope=' . urlencode('https://www.googleapis.com/auth/userinfo.profile https://www.googleapis.com/auth/userinfo.email') . '&redirect_uri=' . urlencode($redirect_uri) . '&response_type=code&client_id=' . $client_id . '&access_type=online';
        $login_url = 'https://accounts.google.com/o/oauth2/v2/auth/oauthchooseaccount?redirect_uri=https%3A%2F%2Fmasstv.app%2Fwebsite&prompt=consent&response_type=code&client_id=900790170885-qslj31mrmnvusskp4p3utekektco6dg0.apps.googleusercontent.com&scope=https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fuserinfo.email&access_type=online&flowName=GeneralOAuthFlow';
       // print_r($login_url);die;
      // $res = $this->curlGET($login_url);
       
      return redirect($login_url);
       


    }

     private function curlGET($url)
    {
       $curl = curl_init(); 
       curl_setopt_array($curl, array(
       CURLOPT_URL => $url,
       CURLOPT_RETURNTRANSFER => true,
       CURLOPT_ENCODING => "",
       CURLOPT_MAXREDIRS => 10,
       CURLOPT_TIMEOUT => 0,
       CURLOPT_FOLLOWLOCATION => true,
       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
       CURLOPT_CUSTOMREQUEST => "GET",
       ));

       $response = curl_exec($curl);

       curl_close($curl); 
      // echo $response;die();
       $res = json_decode($response,1);
       //print_r($res);die(); 
       return $res;
     
    } 

        private function GetAccessToken($code) {
        $client_id = "900790170885-qslj31mrmnvusskp4p3utekektco6dg0.apps.googleusercontent.com";
        $redirect_uri = "https://masstv.app/website";
        $client_secret = "X1GcnVrGvKmad6ir-ie-lbOj";
    $url = 'https://www.googleapis.com/oauth2/v4/token';            

    $curlPost = 'client_id=900790170885-qslj31mrmnvusskp4p3utekektco6dg0.apps.googleusercontent.com&redirect_uri=https://masstv.app/website&client_secret=X1GcnVrGvKmad6ir-ie-lbOj&code='. $code . '&grant_type=authorization_code';
   // print_r($curlPost);die;
    $ch = curl_init();      
    curl_setopt($ch, CURLOPT_URL, $url);        
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);        
    curl_setopt($ch, CURLOPT_POST, 1);      
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $curlPost);    
    $data = json_decode(curl_exec($ch), true);
    $http_code = curl_getinfo($ch,CURLINFO_HTTP_CODE); 
   // print_r($http_code);die;     
    if($http_code != 200) {
        echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "OOPS!",
                    text: "Failed to receieve access token!",
                    type: "error",
                    confirmButtonText: "Ok"
                }, function() {
                    window.location = "https://masstv.app/";
                }, 1000);
            });
            </script> ';     
    
    }else{
    return $data;
   }
}


   private function GetUserProfileInfo($access_token) { 
    $url = 'https://www.googleapis.com/oauth2/v2/userinfo?fields=name,email,gender,id,picture,verified_email';  
    
    $ch = curl_init();      
    curl_setopt($ch, CURLOPT_URL, $url);        
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $access_token));
    $data = json_decode(curl_exec($ch), true);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);     
    if($http_code != 200){ 
       // throw new Exception('Error : Failed to get user information');
     echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "OOPS!",
                    text: "Failed to get user information!",
                    type: "error",
                    confirmButtonText: "Ok"
                }, function() {
                    window.location = "https://masstv.app/";
                }, 1000);
            });
            </script> ';   
     }else{   
      return $data;
    }
  }

   public function addToWatchlist(Request $request){
       $video_id = $request->video_id;
       $type = $request->type;
       if(session()->has('email')){
       $data = session()->all();
       $user_id = $data['user_id'];
           $data = [
              'user_id' => $user_id,
              'video_id' => $video_id,
              'type' => $type
           ];
       $res = WatchList::create($data);
       return '1';
      }else{
         return '2';
      }
   }


   public function usersNotification(){ 
        if(session()->has('email')){
          $data = session()->all();
        //  $user_id = $data['user_id'];
          $user_id = "72";
          $notification = Notification::where('user_id', $user_id)->orderBy('id','desc')->limit(10)->get();
         // print_r($notification);die;
         if(!empty($notification[0])){
             $notification = $notification;
         }else{
             $notification = [];
         }
        }else{
            $notification = [];
        } 
         
         return $notification;
    }


 public function liveTVs(){
        $url = "https://masstv.app/api/livevideo";
        $videos = $this->curlGET($url);
       // print_r($videos);die;
        $notification = $this->usersNotification();
        if($videos['success'] == "1"){
         $videos = $videos['data'];
         return $videos;
        }
     }


    public function userRating(Request $request){
        $data = session()->all();
       $user_id = $data['user_id'];
         $check_rating = RateVideo::where('user_id',$user_id)->where('video_id', $request->video_id)->first();
       // print_r($check_rating);die;
        if(empty($check_rating)){
            $input = $request->all();
            $input['user_id'] = "72";
            $input['rating'] = $request->rating;
            dd($input);die;
            $res = RateVideo::create($input);
            if($res){
                $success = $res;
                 return $this->sendResponse($success, 'User video rating submitted successfully.'); 
            }
        }else{
           $data = ['rating' => $request->rating];
            $details = RateVideo::where('user_id', $request->user_id)->where('video_id', $request->video_id)->update($data); 
           if($details){
                $check_rating1 = RateVideo::where('user_id', $request->user_id)->where('video_id', $request->video_id)->first();
                $success = $check_rating1;
                 return $this->sendResponse($success, 'User video rating updated successfully.'); 
            }
        }
    }

    public function liveStreaming(Request $request){
        $video_path = url('videos');
        $stream =  VideoStream::VideoStream($video_path);
        $stream->start();
    }
    
     public function massliveStreaming(Request $request){
       // print_r('hello');die;
       $streamdetails =  LiveStreaming::orderBy('id','desc')->first();  
        return view('frontend/streaming', compact('streamdetails'));
    }




  }    
