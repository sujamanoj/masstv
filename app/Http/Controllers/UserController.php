<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DataTables;
use Session;
use Crypt;
use Validator;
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
use App\Models\Original;
use App\Models\Partner;
use App\Models\Job;
use App\Models\UserSubscription;
use App\Models\UserVideoAnalytic;
use Illuminate\Support\Facades\Hash;
use App\Providers\RouteServiceProvider;
use Twilio\Rest\Client;
use Stripe;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactEmail;
use App\Models\PromotionBanner;
use App\Models\Device;
use App\Models\LiveStreaming;
use App\Rules\CategoryNameRule;
use App\Rules\CheckWebseriesTitle;

use Aws\S3\S3Client;
use Aws\Sts\StsClient;
use Aws\Exception\AwsException;
use Aws\Credentials\CredentialsInterface;
use Aws\Credentials\CredentialProvider;
use Aws\Credentials\Credentials;
use Aws\ElasticTranscoder\ElasticTranscoderClient;
//use Illuminate\Support\Facades\Storage;
use Storage;
use Config;
use Aws\Common\Exception\MultipartUploadException;
use Aws\S3\Model\MultipartUpload\UploadBuilder;
use Aws\S3\MultipartUploader;
use Aws\S3\ObjectUploader;

use Aws\MediaConvert\MediaConvertClient;

class UserController extends Controller
{

   
    
    /**
     * function for loading login page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function index(){
        return view('login');
    }
    
    public function website(){
        if (session()->get('admin_id')){
        $banner = Banner::orderBy('id','desc')->limit(5)->get();
       // print_r($banner);die;
        return view('website/index',compact('banner'));
         }else{
           return redirect()->route('admin');
         }
        
    }
    
     /**
     * function for loading admin dashboard 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function dashBoard(){
         if (session()->get('admin_id')){
        $cat = Category::getAllCategories();
        $totalcat = count($cat);
        $uservideo = Video::where('uploaded_by','1')->get();
        $totaluservideo = count($uservideo);
        $adminvideo = Video::where('uploaded_by','2')->get();
        $totaladminvideo = count($adminvideo);
        $webvideo = Video::where('uploaded_by','3')->get();
        $totalwebvideo = count($webvideo);
        $approvedvideos = Video::where('admin_approved',1)->where('status',1)->get();
        $totalapprovedvideos = count($approvedvideos);
        $recentvideos = Video::where('admin_approved',0)->where('status',1)->get();
        $totalrecentvideos = count($recentvideos);
        
        // $userdetails = User::all();
        // foreach($userdetails as $val){
        //     $ip = $val->ip_address;
        //     $mapdata = $this->getGeoLocationDetails($ip);
        //     //print_r($mapdata);
        //     if(!empty($mapdata->loc)){
        //     $location = explode(',',$mapdata->loc);
        //     $latitude = $location[0];
        //     $longitude = $location[1];
        //     }else{
        //         $latitude = null;
        //         $longitude = null;
        //     }
        //    // print_r($location);die;
        //     $userdata[] = array(
        //           'id' => $val->id,
        //           'name' => $val->name,
        //           'ip_address' => $val->ip_address,
        //           'latitude' => $latitude,
        //           'longitude' => $longitude,
        //           'icon' => url('images/googlemapimage.png')
        //         );
        // }//die;

       // print_r($userdata);die;
        return view('dashboard', ["category"=>$totalcat, "uservideo"=>$totaluservideo, "adminvideo"=>$totaladminvideo, "webvideo"=>$totalwebvideo, "approvedvideo"=>$totalapprovedvideos, "totalrecentvideos"=>$totalrecentvideos]);
         }else{
           return redirect()->route('admin');
         }
    }
    
    /**
     * function for retriving user location details by user's ip address 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     
     private function getGeoLocationDetails($ip){
       
           $details = json_decode(file_get_contents("https://ipinfo.io/{$ip}?token=07678cbf589bfb")); 
           return $details;
     }
    
    /**
     * function for login 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request){
       // dd($request);die;
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $userdata = \DB::table('admins')->select('*')->where('email', $request->email)->where('status', 1)->first();
       // print_r($userdata->email);die;
        if(!empty($userdata->email)){
       if($userdata->password == $request->password){
          // print_r("login done");die;
           
            $request->session()->put('email',$userdata->email);
            $request->session()->put('admin_id',$userdata->id);
                  $request->session()->put('user_type',$userdata->user_type);
        
        //  return redirect('dashBoard');
            return redirect()->route('dashboard');
       }else{
          // print_r("wrong");die;
           return back()->with('error','wrong credentials!');
       }
        }else{
           return back()->with('error','email does not exist!'); 
        }
    }
    
    /**
     * function for loading category data
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function category(){
         if (session()->get('admin_id')){
      $category = Category::getAllCategories();
         return view('category',compact('category'));
          }else{
           return redirect()->route('admin');
         }
        
     }
     
      /**
     * function for loading add category page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function addCategory(){
         if (session()->get('admin_id')){
         return view('addcategory');
         }else{
           return redirect()->route('admin');
         }
     }
     
     /**
     * function for saving new category
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function saveCategory(Request $request){
        $validation_array = [
            'name'          => ['required',new CategoryNameRule()],
            'banner_image'  => 'required|file|image'
        ];

        $validator = Validator::make($request->all(), $validation_array);
        $validation_message   = get_message_from_validator_object($validator->errors());
        
        if($validator->fails()){
            return back()->with('error', $validation_message);       
        }else{
            $destinationPath = base_path('images');
            $profile_picture = time().'.'.$request->banner_image->getClientOriginalExtension();

            $request->banner_image->move($destinationPath, $profile_picture); 
            $data = array(
                'name' => $request->name,
                'banner_image' => $profile_picture
            );
               
            $res = Category::create($data);
            
            return redirect()->route('category')->withSuccess('Category added successfully!'); 
        }
    }
     
     
     /**
     * function for making category active
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function activeCat(Request $request,$id){
        // dd($id);die;
         $data = ['status' => 1];
         $res = Category::where('id','=',$id)->update($data);
         return redirect()->route('category')->withSuccess('Category status updated successfully!');
        
     }
     
     /**
     * function for making category deactive
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function deactiveCat(Request $request,$id){
         $data = ['status' => 0];
         $res = Category::where('id','=',$id)->update($data);
         return redirect()->route('category')->withSuccess('Category status updated successfully!'); 
     }
     
     /**
     * function for load details for edit category
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function editCat(Request $request,$id){
        if (session()->get('admin_id')){
        $data = Category::getCategoryById($id);
        
        return view('editcategory', ["category"=>$data]);
        }else{
           return redirect()->route('admin');
         }
    }
     
      /**
     * function for update category details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function updateCategory(Request $request){

        $validation_array = [
            'name'          => ['required',new CategoryNameRule($request->id)],
            'banner_image'  => 'file|image'
        ];

        $validator = Validator::make($request->all(), $validation_array);
        $validation_message   = get_message_from_validator_object($validator->errors());

        if($validator->fails()){
            return back()->with('error', $validation_message);       
        }else{
            $id = $request->id;
    
            $data = ['name' => $request->name];

            if(!empty($request->banner_image)){

                $destinationPath = base_path('images');
                $profile_picture = time().'.'.$request->banner_image->getClientOriginalExtension();
                
                $request->banner_image->move($destinationPath, $profile_picture); 
                $data['banner_image'] = $profile_picture;
            } 

            $res = Category::updateCategoryById($id,$data);
            return redirect()->route('category')->withSuccess('Category updated successfully!');
        }

    }
     
      /**
     * function for loading user's uploaded video details page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function usersVideo(){
      if (session()->get('admin_id')){
          $videos = Video::where('uploaded_by',1)->where('status',1)->join('users', 'videos.user_id', '=', 'users.id')->select('users.name', 'videos.*')->orderBy('videos.id','desc')->get();
         return view('usersvideo',compact('videos'));
          }else{
           return redirect()->route('admin');
         }
     }
     
     
      /**
     * function for admin to approve user's uploaded video
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function approveVideo(Request $request,$id){
       $videodata = Video::where('id',$id)->first();
      // print_r($videodata);die;
       if(!empty($videodata->title) and !empty($videodata->category)){
       $videos = LiveVideo::orderBy('id','desc')->limit(1)->first();
      //print_r($videos);die;
        $data = ['admin_approved' => 1];
        
        $res  = Video::where('id','=',$id)->update($data);

        $videodata  = Video::where('id','=',$id)->first();
        $user_id    = $videodata->user_id;

        // $res = $this->pushNotification($user_id,['reference_id'=> $id,'reference_module' => 'videos','thumb' => url('images').'/'.$videodata->thumb]);
        $res = $this->pushNotificationIOS($user_id,['reference_id'=> $id,'reference_module' => 'videos','thumb' => url('images').'/'.$videodata->thumb]);

        $videos = Video::where('id',$id)->first();
        $cat = Category::all();
        
         return view('schedulevideoform',compact('videos','cat'));
        // return redirect()->route('usersvideo')->withSuccess('Video approved and set to live section successfully!');  
     }else{
         return back()->with('error','Please fill tilte and category for videos.');   
     }
     }
     
        /**
     * function for sending push notification for ios
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function pushNotificationIOS($user_id,$data = []){
       
        //print_r($data);die;
         $url = 'https://fcm.googleapis.com/fcm/send';
        
         $api_key = 'AAAA0btHNQU:APA91bEWnWrZ9FfoqbfDzpipLjhqDvKtv0Nx3PTUc203-fPdJ42eKjy4W8h5lXDGtsi9E6OuSS7s2k3ejoJiuo7Gctd2rpqH1QlDsuwKpWvem9-YJlOJv_1AV79XYS7VYzuCNxpIvJ4F';
                        
            // $tokendetails = User::where('id',$user_id)->first();
            $tokendetails = Device::getDevicesByUserId($user_id);
           if(empty($tokendetails)){
                return $this->sendError('Unauthorised.', ['error'=>'No fcm token found for this user id.']); 
           }else{
         
            $userfcm = [];
            foreach ($tokendetails as $key => $value) {
                $userfcm[] = $value['device_token'];
            }
            $title = 'Video Approved';
            $body = 'Your video is approved by the admin.';
           // $notification = array('title' =>$title , 'text' => $body, 'sound' => 'default', 'badge' => '1');
           // $arrayToSend = array('to' => $userfcm, 'notification' => $notification,'priority'=>'high');
            
           $notification = [
            'title' => $title,
            'body'  => $body,
            'image' => isset($data['thumb'])?$data['thumb']:'',
            'badge' => 1,
            'icon' =>'default', 
            'sound' => 'default'
        ];
        
           $datas = [
                'title' => $title,
                'body'  => $body,
                'badge' => 0,
                'thumb' => isset($data['thumb'])?$data['thumb']:''
            ];
            
            $arrayToSend = [
            // 'to' => $userfcm,
            'registration_ids' => $userfcm,
            'notification' => $notification,
            "data" => $datas
        ];
            
            $headers = [
            'Authorization: key=' . $api_key,
            'Content-Type: application/json'
           ];
            
             $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arrayToSend));
            $response = curl_exec($ch);
          // print_r($response);die;
            if ($response === FALSE) {
            die('FCM Send Error: ' . curl_error($ch));
            }
            curl_close($ch);
            $savenotification = array(
                  'user_id' => $user_id,
                  'title' => "Video Approved",
                  'message' => "Your video is approved by the admin.",
                  'reference_id' => isset($data['reference_id'])?$data['reference_id']:null,
                  'reference_module' => isset($data['reference_module'])?$data['reference_module']:null,
                  'thumb' => isset($data['thumb'])?$data['thumb']:''
                );
           // print_r($savenotification);die;    
            $res11 = Notification::create($savenotification); 
            return $response;
         
           }
        
        
     }  
     
     public function approveVideoWeb(Request $request,$id){
        $videodata = Video::where('id',$id)->first();
       if(!empty($videodata->title) and !empty($videodata->category)){
       $videos = LiveVideo::orderBy('id','desc')->limit(1)->first(); 
       $data = ['admin_approved' => 1];
         $res = Video::where('id','=',$id)->update($data);
        $videodata = Video::where('id','=',$id)->first();
        $user_id = $videodata->user_id;
        //$res = $this->pushNotification($user_id);
       // print_r($videodata->user_id);die;
         
     return redirect()->route('webvideo')->withSuccess('Video approved successfully!');  
     }else{
         return back()->with('error','Please fill tilte and category for videos.');   
     }
     }
     
     /**
     * function for add two times in 24 hours format
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     private function CalculateTime($time1, $time2) {
      $time1 = date('H:i:s',strtotime($time1));
      $time2 = date('H:i:s',strtotime($time2));
      $times = array($time1, $time2);
      $seconds = 0;
      foreach ($times as $time)
      {
        list($hour,$minute,$second) = explode(':', $time);
        $seconds += $hour*3600;
        $seconds += $minute*60;
        $seconds += $second;
      }
      $hours = floor($seconds/3600);
      $seconds -= $hours*3600;
      $minutes  = floor($seconds/60);
      $seconds -= $minutes*60;
      if($seconds < 9)
      {
      $seconds = "0".$seconds;
      }
      if($minutes < 9)
      {
      $minutes = "0".$minutes;
      }
        if($hours < 9)
      {
      $hours = "0".$hours;
      }
      return "{$hours}:{$minutes}:{$seconds}";
    }
     
     /**
     * function for sending push notification
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     private function pushNotification($user_id,$data = []){
        
          $url = 'https://fcm.googleapis.com/fcm/send';
        
         $api_key = 'AAAA0btHNQU:APA91bEWnWrZ9FfoqbfDzpipLjhqDvKtv0Nx3PTUc203-fPdJ42eKjy4W8h5lXDGtsi9E6OuSS7s2k3ejoJiuo7Gctd2rpqH1QlDsuwKpWvem9-YJlOJv_1AV79XYS7VYzuCNxpIvJ4F';
                        
           $tokendetails = User::where('id',$user_id)->first();
           if(empty($tokendetails)){
                return back()->with('error','No fcm token found for this user id'); 
           }else{
         
         $userfcm = $tokendetails->fcm_token;
        // print_r($userfcm);die;
            $fields = array(
                 'to' => $userfcm,
                 'data' => array(
                     "body" => "Your video is approved by the admin.",
                     "title"=> "Video Approved",
                     "content_available" => 1,
                     "thumb" => isset($data['thumb'])?$data['thumb']:''
                     )
                  );
        
            //header includes Content type and api key
            $headers = array(
                'Content-Type:application/json',
                'Authorization:key='.$api_key
            );
                        
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            $result = curl_exec($ch);
            if ($result === FALSE) {
                die('FCM Send Error: ' . curl_error($ch));
            }
            curl_close($ch);
           // print_r($result);die;
            $savenotification = array(
                  'user_id' => $user_id,
                  'title' => "Video Approved",
                  'message' => "Your video is approved by the admin.",
                  'reference_id' => isset($data['reference_id'])?$data['reference_id']:null,
                  'reference_module' => isset($data['reference_module'])?$data['reference_module']:null
                );
            $res11 = Notification::create($savenotification);    
            return $result; 
     }
     } 
     
     
      /**
     * function for loading admin uploaded video details page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function adminVideo(){
         //  $videos = Video::where('uploaded_by',2)->where('status',1)->latest()->paginate(10);
         // return view('adminvideo',compact('videos'))->with('i', (request()->input('page', 1) - 1) * 10);
       if (session()->get('admin_id')){
        $videos = Video::where('uploaded_by',2)->where('status',1)->orderBy('id','desc')->get();
         return view('adminvideo',compact('videos'));
         }else{
           return redirect()->route('admin');
         }
     }
     
     
       /**
     * function for loading website uploaded video details page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function webVideo(){
         //  $videos = Video::where('uploaded_by',3)->where('status',1)->latest()->paginate(10);
         // return view('webvideo',compact('videos'))->with('i', (request()->input('page', 1) - 1) * 10);
     
         if (session()->get('admin_id')){
             $videos = Video::where('uploaded_by',3)->where('status',1)->orderBy('id','desc')->get();
           return view('webvideo',compact('videos'));
          }else{
            return redirect()->route('admin');
         }
     }
     
     
     /**
     * function for loading admin upload video form
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function adminUploadVideo(){
        if (session()->get('admin_id')){
         $cat = Category::where('status','1')->get();
         return View('adminuploadvideo',compact('cat'));
          }else{
            return redirect()->route('admin');
         }
     }
     
      /**
     * function for loading admin upload user video form
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function adminUploadUserVideo(){
         
          if (session()->get('admin_id')){
            $cat = Category::where('status','1')->get();
            $user = User::all();
            return View('adminuploaduservideo',compact('cat','user'));
          }else{
            return redirect()->route('admin');
          }
     }
     
     
     /**
     * function for admin upload video 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function uploadVideo(Request $request){
        
          $validator = Validator::make($request->all(), [
              'title' => 'required',
              'category' => 'required',
             // 'thumb' => 'required',
             // 'source' => 'required',
             // 'subtitle' => 'required',
         ]);
   
         if($validator->fails()){
              return back()->with('error',$validator->errors());       
         } 
        
        //  $absolute_path = realpath($request->source);
        //  $path = realpath($_FILES["source"]["tmp_name"]);
        // print_r($absolute_path); echo('</br>'); 
        // print_r($path);die;
          // print_r($request->source);die;
      // dd($request->hasFile('source'));die;

        $dur = $request->duration;
        $seconds = round($dur);
 
       $duration = sprintf('%02d:%02d:%02d', ($seconds/ 3600),($seconds/ 60 % 60), $seconds% 60);
      //  print_r($duration);print_r('<br>');
      
       $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
      
        if(!empty($request->thumb)){
             $destinationPath = base_path('images');
              $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
            //  print_r($thumb);die;
              $request->thumb->move($destinationPath, $thumb); 
       }else{
           $thumb = '';
       } 
   
       
       if (!empty($request->source)) {
       
            $file = $request->source;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
            $mime = $file->getMimeType();
            $path = realpath($_FILES["source"]["tmp_name"]);
            $fullpath = $path;
           // print_r($mime11); echo('</br>');
          //  print_r($mimes);die;
       
            //  $uploader = new ObjectUploader(
            //       $client,
            //       $bucket,
            //       $key,
            //       $fullpath,
            //       $acl = 'public-read',
            //       array('params' => array('ContentType' => 'video/mp4'))
            //   );
            
             $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => $mime
                    ]
            ]);
            
            
             $result = $uploader->upload();
             $videoname = $result->get('ObjectURL');
        } else {
            $name = 'novideo.mp4';
        }
       // print_r($result); echo('</br>');
        if ($request->hasFile('srt')) {
             $filenameWithExt = $request->file('srt')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('srt')->getClientOriginalExtension();
            $srt = $filename.time().'.'.$extension;

            $video = $request->srt;
           // $input = time().$video->getClientOriginalExtension();
            $destinationPath = base_path('subtitle');
            $video->move($destinationPath, $srt);
        } else {
            $srt = '';
        }
        
      
       if (!empty($request->trailer_video)) {
       
            $files = $request->trailer_video;
            $names = time() . $files->getClientOriginalName();
            $trailer_video_keys =  $names;
            $mimes = $file->getMimeType();
            // $mimess = $files->getClientOriginalName();
            // $mimes1 = explode('.',$mimess);
            // $mimesss = $mimes1[1];
            $paths = realpath($_FILES["trailer_video"]["tmp_name"]);
            $fullpaths = $paths;
           // print_r($key);die;
        
            //  $results = $client->putObject([
            //     'Bucket' => $bucket,
            //     'Key' => $trailer_video_keys,
            //     'SourceFile' => $fullpaths,
            // ]);
             $uploaders = new MultipartUploader($client, $fullpaths, [
                  'bucket' => $bucket,
                  'key'    => $trailer_video_keys,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => $mimes
                    ]
            ]);
            
            
             $results = $uploaders->upload();
             $trailer_video = $results->get('ObjectURL');
        } else {
            $names = 'novideo.mp4';
        }
     //   print_r($results); echo('</br>');
        
        $data = array(
              'user_id' => '0',
              'title' => $request->title,
              'category' => $request->category,
              'duration' => $duration,
              'thumb' => $thumb,
             // 'source_key' => $key,
              'source' => $name,
              'trailer_video' => $names,
              'subtitle' => $request->subtitle,
              'srt' => $srt,
              'uploaded_by' => '2',
              'admin_approved' => '1',
              'tags' => $request->tags
            );
       //  print_r($data);die;   
        $res = Video::create($data);
        return redirect()->route('adminvideo')->withSuccess('Video uploaded successfully!');
        
        
     }
     
     
     public function adminUploadUserVideos(Request $request){
          $validator = Validator::make($request->all(), [
            'title' => 'required',
            'user_id' => 'required',
            'category' => 'required',
           // 'thumb' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
           // 'thumb' => 'required',
           // 'source' => 'required',
           // 'subtitle' => 'required',
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory! And Please select correct data types');       
        } 
        
     //  print_r($request->source);die;

        $dur = $request->duration;
        $seconds = round($dur);
        
           $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;
 
  $duration = sprintf('%02d:%02d:%02d', ($seconds/ 3600),($seconds/ 60 % 60), $seconds% 60);
        //print_r($output);die;
        if(!empty($request->thumb)){
             $destinationPath = base_path('images');
              $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
            //  print_r($thumb);die;
              $request->thumb->move($destinationPath, $thumb); 
       }else{
           $thumb = '';
       } 
    
        if (!empty($request->source)) {
       
            $file = $request->source;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
            $mime = $file->getMimeType();
            $path = realpath($_FILES["source"]["tmp_name"]);
            $fullpath = $path;
          //  print_r($mime);die;
          
           // $result = $client->upload($bucket, $key, 'public-read');
         
               $uploader = new MultipartUploader($client, $fullpath, [
                   'bucket' => $bucket,
                   'key'    => $key,
                   'ACL'    => 'public-read',
                   'params' => [
                        'ContentType' => $mime
                    ]
             ]);
            
            
             $result = $uploader->upload();
             $fileNameToStore = $result->get('ObjectURL');
        } else {
            $key = 'novideo.mp4';
        }
        if ($request->hasFile('srt')) {
             $filenameWithExt = $request->file('srt')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('srt')->getClientOriginalExtension();
            $srt = $filename.time().'.'.$extension;

            $video = $request->srt;
           // $input = time().$video->getClientOriginalExtension();
            $destinationPath = base_path('subtitle');
            $video->move($destinationPath, $srt);
        } else {
            $srt = '';
        }
        
        $data = array(
              'user_id' => $request->user_id,
              'title' => $request->title,
              'category' => $request->category,
              'duration' => $duration,
              'thumb' => $thumb,
             // 'source_key' => $key,
              'source' => $key,
              'subtitle' => $request->subtitle,
              'srt' => $srt,
              'uploaded_by' => '1',
              'admin_approved' => '0',
              'tags' => $request->tags
            );
            
        $res = Video::create($data);
        return redirect()->route('usersvideo')->withSuccess('Video uploaded successfully!');
     }


     /**
     * function for calculating file duartion or total play time of video
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     private function getDuration($file){

        if (file_exists($file)){
         ## open and read video file
        $handle = fopen($file, "r");
        ## read video file size
        $contents = fread($handle, filesize($file));

        fclose($handle);
        $make_hexa = hexdec(bin2hex(substr($contents,strlen($contents)-3)));

        if (strlen($contents) > $make_hexa){

        $pre_duration = hexdec(bin2hex(substr($contents,strlen($contents)-$make_hexa,3))) ;
        $post_duration = $pre_duration/1000;
        $timehours = $post_duration/3600;
        $timeminutes =($post_duration % 3600)/60;
        $timeseconds = ($post_duration % 3600) % 60;
        $timehours = explode(".", $timehours);
        $timeminutes = explode(".", $timeminutes);
        $timeseconds = explode(".", $timeseconds);
        $duration = $timehours[0]. ":" . $timeminutes[0]. ":" . $timeseconds[0];}
        return $duration;

        }
        else {

        return false;
        }
}
     
     /**
     * function for loading admin upload video edit form
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function editAdminUploadVideo(Request $request,$id){
        if (session()->get('admin_id')){
          $videos = Video::where('id',$id)->first();
          $cat = Category::where('status','1')->get();
         // print_r($videos);die;
         return View('editadminuploadvideo',compact('videos','cat'));
         }else{
            return redirect()->route('admin');
          }
     }
     
     
     /**
     * function for loading detailed subscription plans
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     
     public function subscriptionDetails(){
    // $subscriptions = \DB::table('subscriptions')->get();
     $subscriptions = Subscription::latest()->paginate(10);
    // print_r($subscriptions);die;
    return View('subscriptionplan',compact('subscriptions'))->with('i', (request()->input('page', 1) - 1) * 10);
     
     }
     
      /**
     * function for loading user queries
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function userQuery(){
         if (session()->get('admin_id')){
      $query = UserQuery::orderBy('id','desc')->get();
         return view('userquery',compact('query'));
          }else{
            return redirect()->route('admin');
          }
     }
     
     /**
     * function for loading user queries reply page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function replyUserQuery(Request $request,$id){
        if (session()->get('admin_id')){
         $query = UserQuery::where('id',$id)->first();
        // print_r($query);die;
         return View('replyuserquery',compact('query'));
          }else{
            return redirect()->route('admin');
          }
         
     }
     
     
     /**
     * function for capturing admin response to user query
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function saveQueryResponse(Request $request){
          $validator = Validator::make($request->all(), [
            'response' => 'required',
            
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory!');       
        }
        
        $id = $request->id;
        $data = ['response' => $request->response];
        $res = UserQuery::where('id','=',$id)->update($data);
         return redirect()->route('userquery')->withSuccess('User query replied successfully!');  
     }
     
      /**
     * function for update admin uploaded video 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function updateAdminUploadVideo(Request $request){
          $validator = Validator::make($request->all(), [
             'title' => 'required',
             'category' => 'required',
             'thumb' => 'required',
             'source' => 'required',
             'subtitle' => 'required',
            
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory!');       
        } 
        $id = $request->id;
          $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;
        if(!empty($request->thumb1)){
            $ext = $request->thumb1->getClientOriginalExtension();
             if($ext != "jpg" && $ext != "png" && $ext != "jpeg"
                && $ext != "gif" && $ext != "svg" ) {
                  return back()->with('error','Please select supported format for thumbnail i.e "jpeg,jpg,png,gif,svg"!'); 
                }
             $destinationPath = base_path('images');
             $thumb = time().'.'.$request->thumb1->getClientOriginalExtension();
             $request->thumb1->move($destinationPath, $thumb); 
        }else{
             $thumb = $request->thumb;
        }
        
      
         if (!empty($request->source1)) {
       
            $file = $request->source1;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
           // $mime = $file->getMimeType();
            $path = realpath($_FILES["source1"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
           
            
             $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                 'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
           
                $result = $uploader->upload();
            
             $videoname = $result->get('ObjectURL');
        } else {
            $name = $request->source;
        }

        if (!empty($request->trailer_video1)) {
       
            $file = $request->trailer_video1;
            $names = time() . $file->getClientOriginalName();
            $trailer_video_keys =  $names;
           // $mimes = $file->getMimeType();
            $paths = realpath($_FILES["trailer_video1"]["tmp_name"]);
            $fullpaths = $paths;
           // print_r($key);die;
           
           // $result = $client->upload($bucket, $key, 'public-read');
          
             $uploaders = new MultipartUploader($client, $fullpaths, [
                  'bucket' => $bucket,
                  'key'    => $trailer_video_keys,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
            
            
             $results = $uploaders->upload();
             $trailer_video = $result->get('ObjectURL');
        } else {
            $trailer_video_keys = $request->trailer_video;
        }
        
        if($request->hasFile('source1')){
         $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
             // 'source_key' => $name,
              'source' => $name,
              'trailer_video' => $trailer_video_keys,
              'subtitle' => $request->subtitle,
            );
        }else{
           $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
              'source' => $name,
              'trailer_video' => $trailer_video_keys,
              'subtitle' => $request->subtitle,
            );  
        }   
        $res = Video::where('id','=',$id)->update($data);
        return redirect()->route('adminvideo')->withSuccess('Video updated successfully!');
        
        
     }
     
     
    
      /**
     * function for loading user upload video edit form
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
      public function editUserUploadVideo(Request $request,$id){
        if (session()->get('admin_id')){
          $videos = Video::where('id',$id)->first();
          $cat = Category::where('status','1')->get();
         // print_r($videos);die;
         return View('edituseruploadvideo',compact('videos','cat'));
          }else{
            return redirect()->route('admin');
          }
     }
     
      public function updateUserUploadVideo(Request $request){
          $validator = Validator::make($request->all(), [
             'title' => 'required',
             'category' => 'required',
            // 'thumb' => 'required',
            // 'source' => 'required',
             'subtitle' => 'required',
            
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory!');       
        } 
        $id = $request->id;
          $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;
        if(!empty($request->thumb1)){
             $ext = $request->thumb1->getClientOriginalExtension();
             if($ext != "jpg" && $ext != "png" && $ext != "jpeg"
                && $ext != "gif" && $ext != "svg" ) {
                  return back()->with('error','Please select supported format for thumbnail i.e "jpeg,jpg,png,gif,svg"!'); 
                }
             $destinationPath = base_path('images');
             $thumb = time().'.'.$request->thumb1->getClientOriginalExtension();
             $request->thumb1->move($destinationPath, $thumb); 
        }else{
             $thumb = $request->thumb;
        }
        
      
        if (!empty($request->source1)) {
       
            $file = $request->source1;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
           // $mime = $file->getMimeType();
            $path = realpath($_FILES["source1"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
           
          //  $result = $client->upload($bucket, $key, 'public-read');
            
           $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
                $result = $uploader->upload();
            
             $fileNameToStore = $result->get('ObjectURL');
        } else {
            $key = $request->source;
        }
        if($request->hasFile('source1')){
         $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
             // 'source_key' => $key,
              'source' => $key,
              'subtitle' => $request->subtitle,
              'tags' => $request->tags,
            );
        }else{
            $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
              'source' => $key,
              'subtitle' => $request->subtitle,
              'tags' => $request->tags,
            ); 
        }  
        $res = Video::where('id','=',$id)->update($data);
        return redirect()->route('usersvideo')->withSuccess('Video updated successfully!');
        
        
     }
     
     
      /**
     * function for loading user details page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function userDetails(){
      if (session()->get('admin_id')){
       $users = User::orderBy('id','desc')->get();
          return view('userdetails',compact('users'));
           }else{
            return redirect()->route('admin');
          }
         
     }
     
     /**
     * function for loading live video details page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function liveVideo(){
      if (session()->get('admin_id')){
      $videos = LiveVideo::where('type', '=', '1')->orderBy('id','desc')->get(); 
      // print_r($videos);die;
       return view('livevideo',compact('videos'));
        }else{
            return redirect()->route('admin');
          }
     }
     
     
     /**
     * function for loading on demand video details page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function ondemandvideos(){
       if (session()->get('admin_id')){
       $videos = LiveVideo::where('type', '=', '2')->orderBy('id','desc')->get(); 
     // print_r($videos);die;
       return view('ondemandvideo',compact('videos')); 
        }else{
            return redirect()->route('admin');
          }
     }
     
     
     public function blockedVideos(){
         if (session()->get('admin_id')){
         $videos = LiveVideo::where('type', '=', '3')->orderBy('id','desc')->get(); 
     // print_r($videos);die;
       return view('blockedvideos',compact('videos')); 
       }else{
            return redirect()->route('admin');
          } 
     }
     
     
     /**
     * function for loading videos for schedule video 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function scheduleVideo(){
     if (session()->get('admin_id')){
      $videos = Video::where('admin_approved', '=', '1')->where('status',1)->orderBy('id','desc')->get();
     // print_r($videos);die; 
        return view('schedulevideo',compact('videos'));
        }else{
            return redirect()->route('admin');
          } 
     }
     
     
     /**
     * function for loading schedule video form with video details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function scheduleVideoForm(Request $request,$id){
        if (session()->get('admin_id')){
         $videos = Video::where('id',$id)->first();
        $cat = Category::where('status','1')->get();
        // print_r($videos);die;
         return view('schedulevideoform',compact('videos','cat'));
          }else{
            return redirect()->route('admin');
          } 
         
     }
     

     /**
     * function for schedule video to live or video on demand section
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function scheduleUploadedVideo(Request $request){
         $validator = Validator::make($request->all(), [
             'title' => 'required',
             'category' => 'required',
             'subtitle' => 'required',
             //'schedule_time' => 'required',
            // 'schedule_date' => 'required',
             'duration' => 'required',
            
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory!');       
        } 
        $secs = strtotime($request->duration)-strtotime("00:00:00");
        $endtime = date("H:i:s",strtotime($request->schedule_time)+$secs);
       // print_r($request->schedule_time);print_r('<br>');print_r($request->duration);print_r('<br>');print_r($endtime);die;
       $time = $request->schedule_time.":00";
       // print_r($time);die;  
        if($request->get('btnSubmit') == 'livelivebutton'){
           // print_r("hi");die;
            if(!empty($request->thumb1)){
             $destinationPath = base_path('images');
             $thumb = time().'.'.$request->thumb1->getClientOriginalExtension();
             $request->thumb1->move($destinationPath, $thumb); 
            }else{
                 $thumb = $request->thumb;
            }
            if(empty($request->schedule_time)){
              return redirect()->route('schedulevideo')->withSuccess('Schedule Time is mandatory fields!');  
            }
            if(empty($request->schedule_date)){
              return redirect()->route('schedulevideo')->withSuccess('Schedule Date is mandatory fields!');  
            }
             
           
            $data = array(
                 'title' => $request->title,
                 'source' => $request->source,
                 'subtitle' => $request->subtitle,
                 'thumb' => $thumb,
                 'category' => $request->category,
                 'schedule_time' => $time,
                 'schedule_date' => $request->schedule_date,
                 'duration' => $endtime,
                 'type' => 1
                 
                );
            $live_videos =User::scheduleVideos($data);
            return redirect()->route('livevideo')->withSuccess('Video scheduled for live videos successfully!');
            
        }else{
           // print_r("hello");die;
            if(!empty($request->thumb1)){
             $destinationPath = base_path('images');
             $thumb = time().'.'.$request->thumb1->getClientOriginalExtension();
             $request->thumb1->move($destinationPath, $thumb); 
            }else{
                 $thumb = $request->thumb;
            }
            
            $data = array(
                 'title' => $request->title,
                 'source' => $request->source,
                 'subtitle' => $request->subtitle,
                 'thumb' => $thumb,
                 'category' => $request->category,
                 //'schedule_time' => $time,
                 //'schedule_date' => $request->schedule_date,
                 'duration' => $endtime,
                 'type' => 2
                 
                );
            $live_videos =User::scheduleVideos($data);
            return redirect()->route('ondemandvideos')->withSuccess('Video scheduled for on demand videos successfully!');
        }
     }
     
     
     /**
     * function for blocking on demand videos
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function blockOnDemandVideos(Request $request,$id){
         $data = ['type' => 3];
         $res = User::blockOnDemandVideo($id,$data);
         return redirect()->route('ondemandvideos')->withSuccess('Video blocked successfully!');  
     }
     
     
     public function unblockVideos(Request $request,$id){
         $data = ['type' => 2];
          $res = LiveVideo::where('id','=',$id)->update($data);
         return redirect()->route('blockedvideos')->withSuccess('Video unblocked successfully!');  
     }
     
     
      /**
     * function for loading users subscription details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function userSubscriptionDetails(){
         $details = UserSubscription::latest()->join('users', 'user_subscriptions.user_id', '=', 'users.id')->select('users.name', 'user_subscriptions.*')->paginate(10); 
      //  print_r($details);die;
        return view('usersubscriptiondetails',compact('details'))->with('i', (request()->input('page',1) - 1) * 10);
         
     }
     
     
     /**
     * function for loading users subscription details for edit by admin
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function editUserSubDetails(Request $request,$id){
         $details = Subscription::where('id',$id)->first();
         return view('editusersubscription', compact('details'));
     }
     
      /**
     * function for updating users subscription details for edit by admin
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function updateUserSubscription(Request $request){
         $id = $request->id;
         $data = array(
         'price' => $request->amount,
         'currency' => $request->currency,
         );
         $res = Subscription::where('id','=',$id)->update($data);
        return redirect()->route('subscriptiondetails')->withSuccess('Subscription updated successfully!');
         
     }
     
      /**
     * function for submit contact us data from website
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function contactQuery(Request $request){
         $input = $request->all();
        // dd($input);die;
         $res = Contact::create($input);
         return redirect()->route('index'); 
     }
     
     
      /**
     * function for upload video from website
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function uploadVideoWeb(Request $request){
       $input = $request->all();
       //dd($input);die;
        $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;
        if(!empty($request->thumb)){
             $destinationPath = base_path('images');
              $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
            //  print_r($thumb);die;
              $request->thumb->move($destinationPath, $thumb); 
       }else{
           $thumb = '';
       } 
       
   
         if (!empty($request->source)) {
       
            $file = $request->source;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
           // $mime = $file->getMimeType();
            $path = realpath($_FILES["source"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
            
           // $result = $client->upload($bucket, $key, 'public-read');
           
            $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
           
                $result = $uploader->upload();
            
             $fileNameToStore = $result->get('ObjectURL');
        } else {
            $key = 'novideo.mp4';
        }
        
         if(!empty($request->subtitle)){
         $destinationPath1 = base_path('subtitle');
        $subtitle = time().'.'.$request->subtitle->getClientOriginalExtension();
       $request->subtitle->move($destinationPath1, $subtitle); 
        }else{
            $subtitle = '';
        }
        
        $data = array(
              'user_id' => '0',
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
             // 'source_key' => $key,
              'source' => $key,
              'subtitle' => $request->description,
              'srt' => $subtitle,
              'tags' => $request->tags,
              'uploaded_by' => '3',
              'admin_approved' => '0'
            );
            
        $res = Video::create($data);
        //  echo ("<script LANGUAGE='JavaScript'>
        //             window.alert('Video uploaded successfully');
        //             window.location.href='http://tec24.in/androidtv/website';
        //             </script>");
        // return redirect()->route('website');
          echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
    echo '<script>
        setTimeout(function() {
            swal({
                title: "CONGRATULATIONS!",
                text: "Your Video Uploaded Successfully!",
                type: "success",
                confirmButtonText: "Ok"
            }, function() {
                window.location = "http://masstv.app/website";
            }, 1000);
        });
        </script> ';     
     }
     
     
     public function Demo(Request $request){
          $videos = \DB::table('live_videos')->where('type','1')->latest()->paginate(10); 
         // print_r($videos);die;
         return view('demo',compact('videos'))->with('i', (request()->input('page', 1) - 1) * 10);
     }
     
      /**
     * function for deleting videos uploaded by user
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function deleteVideo(Request $request,$id){
        $data = ['status' => '0'];
        // print_r($id);die;
        $res = Video::where('id','=',$id)->update($data);
        // $res = Video::where('id',$id)->delete();
         return redirect()->route('usersvideo')->withSuccess('Video deleted successfully!');  
     }
     
      public function deleteAdminVideo(Request $request,$id){
        $data = ['status' => '0'];
        // print_r($id);die;
        $res = Video::where('id','=',$id)->update($data);
        // $res = Video::where('id',$id)->delete();
         return redirect()->route('adminvideo')->withSuccess('Video deleted successfully!');  
     }
     
     
     
     public function deleteLiveVideo(Request $request,$id){
         
        // print_r($id);die;
         $res = LiveVideo::where('id',$id)->delete();
         return redirect()->route('livevideo')->withSuccess('Live Video deleted successfully!');  
     }
     
     public function deleteBanner(Request $request,$id){
         
        // print_r($id);die;
         $res = Banner::where('id',$id)->delete();
         return redirect()->route('banner')->withSuccess('Banner deleted successfully!');  
     }


     public function restoreVideos(Request $request,$id){
      $data = ['status' => '1'];
        // print_r($id);die;
        $res = Video::where('id','=',$id)->update($data);
        // $res = Video::where('id',$id)->delete();
      return redirect()->route('deletedvideos')->withSuccess('Video restored successfully!'); 
     }
     
      /**
     * function for transferring on demand videos to live videos
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function makeVideoLive(Request $request,$id){
          $videodata = LiveVideo::where('id',$id)->first();
          
       
       $videos = LiveVideo::orderBy('id','desc')->limit(1)->first();
      // print_r($videos);die; 
       if(!empty($videos)){
           $ip = $_SERVER['REMOTE_ADDR'];
        $details = json_decode(file_get_contents("http://ipinfo.io/{$ip}"));
        $timezone = $details->timezone;
       // print_r($timezone);die;
           date_default_timezone_set($timezone); 
         $videodata = LiveVideo::where('id',$id)->first();
         $date = date('Y-m-d');
         $time = date('H:i:s');
         $last_schedule_date = $videos->schedule_date;
         $last_schedule_time = $videos->schedule_time;
         $duration1 = $videos->duration;
         $duration = $this->CalculateTime($last_schedule_time, $duration1);
       // print_r($duration);die;
        if($duration < $time){
            $scheduletime = $time;
        }else{
            $scheduletime = $duration1;
        }
        
        //  $next_schedule_time = $this->CalculateTime($last_schedule_time, $duration);
         $secs = strtotime($duration)-strtotime("00:00:00");
         $endtime = date("H:i:s",strtotime($scheduletime)+$secs);
        // print_r($endtime);die;
         if($scheduletime < '23:40:00'){
             $data = array(
              'title' => $videodata->title,
              'source' => $videodata->source,
              'subtitle' => $videodata->subtitle,
              'thumb' => $videodata->thumb,
              'category' => $videodata->category,
              'schedule_time' => $scheduletime,
              'schedule_date' => $date,
              'duration' => $endtime,
              'type' => '1'
            ); 
           // print_r($data);die;
             $res = LiveVideo::create($data);
         }else{
             $time1 ="00:00:00";
              $secs1 = strtotime($duration)-strtotime("00:00:00");
        $endtime1 = date("H:i:s",strtotime($time1)+$secs1);
            $tomorrow = date("Y-m-d", strtotime('tomorrow'));
             $data = array(
              'title' => $videodata->title,
              'source' => $videodata->source,
              'subtitle' => $videodata->subtitle,
              'thumb' => $videodata->thumb,
              'category' => $videodata->category,
              'schedule_time' => "00:00:00",
              'schedule_date' => $tomorrow,
              'duration' => $endtime1,
              'type' => '1'
            ); 
           // print_r($data);die;
             $res = LiveVideo::create($data);
         }
         
       }
       
       // print_r($videodata->user_id);die;
        
         return redirect()->route('usersvideo')->withSuccess('Video transferred to live videos successfully!');  
     
        //  $data = ['type' => 1];
        //  $res = User::sendVideoToLive($id,$data);
        // return redirect()->route('ondemandvideos')->withSuccess('Video transferred to live videos successfully!'); 
     }
     
     
      /**
     * function for loading edit live video details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function editLiveVideo(Request $request,$id){
        if (session()->get('admin_id')){
         $videos = LiveVideo::where('id',$id)->first();
        // print_r($videos[0]->title);die;
         return view('editlivevideo',compact('videos'));
          }else{
            return redirect()->route('admin');
          } 
     }
     
     
     /**
     * function for updating live videos
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function updateLiveVideo(Request $request){
        // dd($request);die;
        $id = $request->id;
       // $data = ['schedule_time' => $request->schedule_time, 'schedule_date' => $request->schedule_date];
        $details = LiveVideo::where('id',$id)->first();
        $prescheduletime = $details->schedule_time;
        $duration = $details->duration;
        
       $timediff = date("H:i:s",strtotime($duration) - strtotime($prescheduletime));
       $videoduration = $timediff;
       
        $secs = strtotime($videoduration)-strtotime("00:00:00");
        $endtime = date("H:i:s",strtotime($request->schedule_time)+$secs);
        
        $exist = LiveVideo::where('schedule_date',$request->schedule_date)->where('schedule_time', '>=', $request->schedule_time)->orWhere('duration', '<=', $endtime)->first();
       // print_r($exist);die;
        if(empty($exist)){
        $data = ['schedule_time' => $request->schedule_time, 'schedule_date' => $request->schedule_date, 'duration' => $endtime];
       
       $res = LiveVideo::where('id',$id)->update($data);
       return redirect()->route('livevideo')->withSuccess('Live video details updated successfully!');
        }else{
           return redirect()->route('livevideo')->withSuccess('This time slot is already alloted to other live video. Please select different time slot!');    
        }
     }
     
     
     public function userDetailsById(Request $request,$id){
         if (session()->get('admin_id')){
         $details = User::where('id',$id)->first();
         if(empty($details)){
            return redirect()->route('schedulevideo')->withSuccess('Uploaded By Admin!'); 
         }else{
          // print_r($details);die; 
           return view('userdetailsview',compact('details'));
         }
         }else{
            return redirect()->route('admin');
          }  
         
     }
     
      public function userDetailsById1(Request $request,$id){
        if (session()->get('admin_id')){
         $details = User::where('id',$id)->first();
         if(empty($details)){
            return redirect()->route('userdetails')->withSuccess('User not found!'); 
         }else{
          // print_r($details);die; 
           return view('userdetailsview_new',compact('details'));
         }
         }else{
            return redirect()->route('admin');
          }  
         
     }
     
     public function promoCode(){
         $details = PromoCode::latest()->paginate(10);
         return view('promocodedetails',compact('details'))->with('i', (request()->input('page', 1) - 1) * 10);
         
     }

     public function deletedVideos(){
      if (session()->get('admin_id')){
      $videos = Video::where('status',0)->join('users', 'videos.user_id', '=', 'users.id')->select('users.name', 'videos.*')->orderBy('id','desc')->get();
        return view('deletedvideos',compact('videos'));
        }else{
            return redirect()->route('admin');
          }
     }

     public function autofillVideos(){
      if (session()->get('admin_id')){
       $videos = AdVideo::where('status',1)->orderBy('id','desc')->get();
        return view('autofillvideos',compact('videos'));
        }else{
            return redirect()->route('admin');
          }
     }
     
     public function originals(){
        if (session()->get('admin_id')){
         $videos = Original::where('status','1')->get();
         return view('originals', compact('videos'));
         }else{
            return redirect()->route('admin');
          } 
     }
     
     public function addOriginals(){
         if (session()->get('admin_id')){
         $cat = Category::where('status','1')->get();
         return view('add_originals', compact('cat'));
         }else{
            return redirect()->route('admin');
          }  
     }
     
     public function addOriginalVideos(Request $request){
          $validator = Validator::make($request->all(), [
            'title' => 'required',
            'category' => 'required',
            'thumb' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'source' => 'required',
            'subtitle' => 'required',
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory! And Please select correct data types');       
        } 
        
         $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;

        $dur = $request->duration;
        $seconds = round($dur);
 
  $duration = sprintf('%02d:%02d:%02d', ($seconds/ 3600),($seconds/ 60 % 60), $seconds% 60);
        //print_r($output);die;
        if(!empty($request->thumb)){
             $destinationPath = base_path('images');
              $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
            //  print_r($thumb);die;
              $request->thumb->move($destinationPath, $thumb); 
       }else{
           $thumb = '';
       } 
   
         if (!empty($request->source)) {
       
            $file = $request->source;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
            //$mime = $file->getMimeType();
            $path = realpath($_FILES["source"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
            
          //  $result = $client->upload($bucket, $key, 'public-read');
           
            $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
                $result = $uploader->upload();
            
             $fileNameToStore = $result->get('ObjectURL');
        } else {
            $key = 'novideo.mp4';
        }
        if ($request->hasFile('srt')) {
             $filenameWithExt = $request->file('srt')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('srt')->getClientOriginalExtension();
            $srt = $filename.time().'.'.$extension;

            $video = $request->srt;
           // $input = time().$video->getClientOriginalExtension();
            $destinationPath = base_path('subtitle');
            $video->move($destinationPath, $srt);
        } else {
            $srt = '';
        }
        
        $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'duration' => $duration,
              'thumb' => $thumb,
              'source' => $key,
              'subtitle' => $request->subtitle,
              'srt' => $srt,
              'tags' => $request->tags,
              'status' => '1'
            );
            
        $res = Original::create($data);
        return redirect()->route('originals')->withSuccess('Video uploaded successfully!');
          
     }
     
     public function deleteOriginal(Request $request,$id){
          $data = ['status' => '0'];
          $res = Original::where('id','=',$id)->update($data);
        // $res = Original::where('id',$id)->delete();
         return redirect()->route('originals')->withSuccess('Video deleted successfully!');   
     }

      public function deleteWebseriesEpisode(Request $request,$id){
          $data = ['status' => '0'];
          $res = Video::where('id','=',$id)->delete();
        // $res = Original::where('id',$id)->delete();
         return redirect()->route('webserieslist')->withSuccess('Episode deleted successfully!');   
     }

     public function todayScheduledVideos(){
        if (session()->get('admin_id')){
      $date = date('Y-m-d');
      $videos = LiveVideo::where('type',1)->where('schedule_date',$date)->orderBy('id','desc')->get();
       return view('todayschedulevideo',compact('videos'));
        }else{
            return redirect()->route('admin');
          } 
     }
     
     public function editPromoCode(Request $request,$id){
         $details = PromoCode::where('id',$id)->first();
        // print_r($details);die;
         return view('editpromocode',compact('details'));
     }
     
     public function updatePromoCode(Request $request){
         $id = $request->id;
         $data = ['promo_code_name' => $request->promo_code_name, 'discount' => $request->discount];
        // print_r($id);die;
        $res = PromoCode::where('id','=',$id)->update($data);
        return redirect()->route('promocode')->withSuccess('Promo Code updated successfully!');
     }
     
     public function deletePromoCode(Request $request,$id){
         $id = $request->id;
         $res = PromoCode::where('id','=',$id)->delete();
        return redirect()->route('promocode')->withSuccess('Promo Code deleted successfully!');
     }
     
     public function deleteAdVideo(Request $request,$id){
        $id = $request->id;
         $res = AdVideo::where('id','=',$id)->delete();
        return redirect()->route('autofillvideos')->withSuccess('Ad Video deleted successfully!'); 
     }
     
     public function addPromoCode(){
         return view('addpromocode');
     }
     
     public function savePromoCode(Request $request){
         $input = $request->all();
         $res = PromoCode::create($input);
         return redirect()->route('promocode')->withSuccess('Promo Code added successfully!');
     }
     
     public function makeVideoAds(Request $request,$id){
        // print_r($id);die;
        $details = LiveVideo::where('id',$id)->first();
       // print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
             'schedule_time' => $details->schedule_time,
             'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
           
         $res = AdVideo::create($data); 
         return redirect()->route('ondemandvideos')->withSuccess('Video added at empty slots successfully!');
     }
     
     
     public function makeVideoAdsFromAdmin(Request $request,$id){
         //  print_r($id);die;
        $details = Video::where('id',$id)->first();
      //  print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
             'schedule_time' => $details->schedule_time,
             'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
        //  print_r($data);die; 
         $res = AdVideo::create($data); 
         return redirect()->route('adminvideo')->withSuccess('Video added at empty slots successfully!'); 
     }

      public function makeVideoAdsFromOriginal(Request $request,$id){
        // print_r($id);die;
         $details = Video::where('id',$id)->first();
      //  print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
             'schedule_time' => $details->schedule_time,
             'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
        //  print_r($data);die; 
         $res = AdVideo::create($data); 
         return redirect()->route('originals')->withSuccess('Video added at empty slots successfully!'); 
     }
     
     public function makeVideoAdsFromWeb(Request $request,$id){
           //  print_r($id);die;
        $details = Video::where('id',$id)->first();
      //  print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
             'schedule_time' => $details->schedule_time,
             'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
        //  print_r($data);die; 
         $res = AdVideo::create($data); 
         return redirect()->route('webvideo')->withSuccess('Video added at empty slots successfully!'); 
     }
     
     public function makeVideoAdsFromLive(Request $request,$id){
           // print_r($id);die;
        $details = LiveVideo::where('id',$id)->first();
       // print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
             'schedule_time' => $details->schedule_time,
             'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
           
         $res = AdVideo::create($data); 
         return redirect()->route('livevideo')->withSuccess('Video added at empty slots successfully!'); 
     }

          public function editOriginalVideo(Request $request,$id){
         if (session()->get('admin_id')){
          $videos = Original::where('id',$id)->first();
          $cat = Category::where('status','1')->get();
         // print_r($videos);die;
         return View('editoriginalvideo',compact('videos','cat'));
          }else{
            return redirect()->route('admin');
          } 
     }
     
      public function updateOriginalVideo(Request $request){
          $validator = Validator::make($request->all(), [
             'title' => 'required',
             'category' => 'required',
            // 'thumb' => 'required',
            // 'source' => 'required',
             'subtitle' => 'required',
            
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory!');       
        } 
        $id = $request->id;
         $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;
        if(!empty($request->thumb1)){
             $ext = $request->thumb1->getClientOriginalExtension();
             if($ext != "jpg" && $ext != "png" && $ext != "jpeg"
                && $ext != "gif" && $ext != "svg" ) {
                  return back()->with('error','Please select supported format for thumbnail i.e "jpeg,jpg,png,gif,svg"!'); 
                }
             $destinationPath = base_path('images');
             $thumb = time().'.'.$request->thumb1->getClientOriginalExtension();
             $request->thumb1->move($destinationPath, $thumb); 
        }else{
             $thumb = $request->thumb;
        }
        
       
         if (!empty($request->source1)) {
       
            $file = $request->source1;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
           // $mime = $file->getMimeType();
            $path = realpath($_FILES["source1"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
            
          //  $result = $client->upload($bucket, $key, 'public-read');
            
            $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
           
                $result = $uploader->upload();
            
             $fileNameToStore = $result->get('ObjectURL');
        } else {
            $key = $request->source;
        }
         if ($request->hasFile('source1')) {
         $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
              'source' => $key,
              'subtitle' => $request->subtitle,
              'tags' => $request->tags,
            );
         }else{
            $data = array(
              'title' => $request->title,
              'category' => $request->category,
              'thumb' => $thumb,
              'source' => $fileNameToStore,
              'subtitle' => $request->subtitle,
              'tags' => $request->tags,
            ); 
         }    
            
        $res = Original::where('id','=',$id)->update($data);
        return redirect()->route('originals')->withSuccess('Video updated successfully!');
        
        
     }
     
       public function makeVideoAdsFromSchedule(Request $request,$id){
           // print_r($id);die;
        $details = Video::where('id',$id)->first();
       // print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
             'schedule_time' => $details->schedule_time,
             'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
           
         $res = AdVideo::create($data); 
         return redirect()->route('schedulevideo')->withSuccess('Video added at empty slots successfully!'); 
     }
     
      public function makeVideoAdsBeforeLive(Request $request,$id){
        // print_r($id);die;
        $details = Video::where('id',$id)->first();
       // print_r($details);die;
       $data = array(
             'title' => $details->title,
             'source' => $details->source,
             'subtitle' => $details->subtitle,
             'thumb' => $details->thumb,
             'category' => $details->category,
            //  'schedule_time' => $details->schedule_time,
            //  'schedule_date' => $details->schedule_date,
             'duration' => $details->duration,
           );
           
         $res = AdVideo::create($data); 
         return redirect()->route('ondemandvideos')->withSuccess('Video added at empty slots successfully!');
     }
     
     
     public function approvedVideosList(){
      if (session()->get('admin_id')){
       $videos = Video::where('admin_approved',1)->where('status',1)->join('users', 'videos.user_id', '=', 'users.id')->select('users.name', 'videos.*')->orderBy('id','desc')->get();
       //  print_r($videos);die;
         return view('approvedvideolist',compact('videos'));
       }else{
            return redirect()->route('admin');
          }   
     }
     
     // public function payForVideo(Request $request,$id){
     //     $videodetails = Video::where('id',$id)->first();
     //     $user_id = $videodetails->user_id;
     //     $userdetails = User::where('id',$user_id)->first();
     //     if(!empty($userdetails->stripe_token)){
     //         $destination = $userdetails->stripe_token;
     //         $amount = $request->amount;
     //         $pay =  $this->paymentProcessByAdmin($destination,$amount);
     //     }else{
     //       return back()->with('error','Stripe token of user is not available');   
     //     }
        
     // }

     public function payForVideo(Request $request,$id){
         if (session()->get('admin_id')){
       $userdetails = Video::where('videos.id',$id)->join('users', 'videos.user_id', '=', 'users.id')->select('users.name','users.paypal_id','users.email','users.fcm_token','videos.*')->first();
           
           // print_r($userdetails);die;
           return view('paypal',compact('userdetails')); 
           }else{
            return redirect()->route('admin');
          }   
      }  
     
     public function userVideosById(Request $request,$id){
       if (session()->get('admin_id')){
      $videos = Video::where('user_id', $id)->where('status',1)->orderBy('id','desc')->get();
         return view('uservideodetails',compact('videos'));
          }else{
            return redirect()->route('admin');
          } 
     }
     
     
     
      /**
     * function for processing payments
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     private function paymentProcessByAdmin($destination,$amount){
       
     
        require_once(base_path('/vendor/stripe/stripe-php/init.php'));
        Stripe\Stripe::setApiKey('sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3');
       
        $amount *= 100;
        $amount = (int) $amount;
        $currency = "usd";
        
        $pay = \Stripe\transfers::create([
          'amount' => $amount,
          'currency' => $currency,
          'destination' => $destination,
        ]);
        
        return $pay;
    
    }


     /**
     * function for processing videos from live to video on demand
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function changeVideoStatus(){
      $date = date('Y-m-d');
      $time = date('H:i:s');
      $data = ['type' => 2];
      
      $videos = LiveVideo::where('schedule_date', '<', $date)->update($data);
      print_r("video send to video on demand section successfully");
    }

     /**
     * function for admins page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function admins(){
        if (session()->get('admin_id')){
      $admindetails = Admin::get();
      // print_r($admindetails);die;
      
      return view('admins',compact('admindetails'));
       }else{
            return redirect()->route('admin');
          } 
    }
    
    
     /**
     * function for loading add admins user page
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function addAdminUser(){
         if (session()->get('admin_id')){
       return view('addadmins');
        }else{
            return redirect()->route('admin');
          } 
     }

     public function saveAdminUsers(Request $request){
        $input = $request->all();
        $input['status'] = "1";
        $input['user_type'] = "2";

        $res = Admin::create($input);
        return redirect()->route('admins')->withSuccess('Admin user created successfully!');
     }
     
     
      public function activeAdmin(Request $request,$id){
         $id = $request->id;
         $data = ['status' => '1'];
        // print_r($id);die;
        $res = Admin::where('id','=',$id)->update($data);
        return redirect()->route('admins')->withSuccess('Admin activated successfully!'); 
     }
     
      public function deactiveAdmin(Request $request,$id){
         $id = $request->id;
         $data = ['status' => '0'];
        // print_r($id);die;
        $res = Admin::where('id','=',$id)->update($data);
        return redirect()->route('admins')->withSuccess('Admin deactivated successfully!'); 
     }
     
     
     public function videosByCategory(Request $request,$id){
        // print_r($id);die;
        $cat = Category::where('id',$id)->first();
        $cat_name = $cat->name;
       $videos = Video::where('category',$cat_name)->where('status','1')->orderBy('id','desc')->get();
     // print_r($videos);die;
       return view('categoryvideos',compact('videos'));
     }
     
     public function usersLocation(){
          $userdetails = User::all();
          foreach($userdetails as $val){
             if(!empty($val->ip_address)){
              $ipdetails = $this->getIpDetails($val->ip_address);
              if(!empty($ipdetails->country)){
                      $country =  $ipdetails->country;
                      }else{
                        $country = '';
                      }
             }else{
               $country = '';
             }
              $data = array(
                    'name' => $val->name,
                    'email' => $val->email,
                    'ip_address' => $val->ip_address,
                    'country' => $country,
                  );
              $details[] = $data;      
          }
         // print_r($data);die;
         return view('userslocationdetails',compact('details'));
     }
     
    private function getIpCountry($ip){
       // $ips = $_SERVER['REMOTE_ADDR'];
        //print_r($ips); echo ("</br>"); print_r($ip);die;
        $details = json_decode(file_get_contents("http://ipinfo.io/{$ip}?token=07678cbf589bfb"));
       // print_r($details->country);die;
        return $details->country; 
    }

   
    
    public function userRatings(Request $request,$id){
        if (session()->get('admin_id')){
        $ratings = RateVideo::orderBy('id','desc')->get();
        return view('videoratingbyuser',compact('ratings'));
        }else{
            return redirect()->route('admin');
          } 
    }
    
    public function banner(){
        if (session()->get('admin_id')){
         $banner = Banner::get();
     // print_r($banner);die;
       return view('websitebanner',compact('banner'));
       }else{
            return redirect()->route('admin');
          } 
    }
    
    public function addWebsiteBanner(){
        if (session()->get('admin_id')){
        $cat = Category::where('status','1')->get();
        return view('addwebsitebanner', compact('cat'));
        }else{
            return redirect()->route('admin');
          } 
    }
    
     public function saveBannerImage(Request $request){
          $validator = Validator::make($request->all(), [
            'name' => 'required',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            //'source' => 'required',
            //'subtitle' => 'required',
        ]);
   
        if($validator->fails()){
             return back()->with('error','All fields are mandatory! And Please select correct data types');       
        }  
            $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
           // print_r($disk);die;
          // $provider = CredentialProvider::env();
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           $client = new S3Client($credentials);
          // print_r($client);die;
        if(!empty($request->source)){
         $dur = $request->duration;
        
        $seconds = round($dur);
 
        $duration = sprintf('%02d:%02d:%02d', ($seconds/ 3600),($seconds/ 60 % 60), $seconds% 60);
        }else{
          $duration = null;  
        }

        if(!empty($request->banner_image)){
              $destinationPath = base_path('images');
              $thumb = time().'.'.$request->banner_image->getClientOriginalExtension();
              $request->banner_image->move($destinationPath, $thumb); 
         }else{
             $thumb = '';
        } 
        
     
         if (!empty($request->source)) {
       
            $file = $request->source;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
          //  $mime = $file->getMimeType();
            $path = realpath($_FILES["source"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
         
           // $result = $client->upload($bucket, $key, 'public-read');
         
            $uploader = new MultipartUploader($client, $fullpath, [
                  'bucket' => $bucket,
                  'key'    => $key,
                  'ACL'    => 'public-read',
                  'params' => [
                        'ContentType' => 'video/mp4'
                    ]
            ]);
           
                $result = $uploader->upload();
             $fileNameToStore = $result->get('ObjectURL');
        } else {
            $key = 'novideo.mp4';
        }
        if ($request->hasFile('srt')) {
             $filenameWithExt = $request->file('srt')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('srt')->getClientOriginalExtension();
            $srt = $filename.time().'.'.$extension;

            $video = $request->srt;
           // $input = time().$video->getClientOriginalExtension();
            $destinationPath = base_path('subtitle');
            $video->move($destinationPath, $srt);
        } else {
            $srt = '';
        }
            
              $data = array(
                    'name' => $request->name,
                    'banner_image' => $thumb,
                    'duration' => $duration,
                    'source' => $key,
                    'subtitle' => $request->subtitle,
                    'srt' => $srt,
                    'tags' => $request->tags,
                    'status' => '1'
                    );
           // print_r($data);die;
         $res = Banner::create($data);
         return redirect()->route('banner')->withSuccess('Website Banner added successfully!'); 
           
    }
    
   public function PromotionBanner(){
    if (session()->get('admin_id')){
        $promotion_banner = PromotionBanner::getPromotionBanner();
        foreach ($promotion_banner as $key => &$value) {
            if(!empty($value['banner_image']) && file_exists(base_path('images/').$value['banner_image'])){
                $value['banner_image'] = url('images').'/'.$value['banner_image'];
            }else{
                $value['banner_image'] = '';
            }
        }
        
        return view('promotionbanner',compact('promotion_banner'));
        }else{
            return redirect()->route('admin');
          } 
    }

    public function addPromotionBanner()
    {
        if (session()->get('admin_id')){
        return view('addpromotionbanner');
         }else{
            return redirect()->route('admin');
          } 
    }

    public function editPromotionBanner($id)
    {
        $id = ___decrypt($id);
        $promotion_banner      = PromotionBanner::getPromotionBannerById($id);

        if(!empty($promotion_banner['banner_image']) && file_exists(base_path('images/').$promotion_banner['banner_image'])){
            $previous_banner_image            = $promotion_banner['banner_image'];
            $promotion_banner['banner_image'] = url('images').'/'.$promotion_banner['banner_image'];
        }else{
            $previous_banner_image = $promotion_banner['banner_image'] = '';
        }

        return view('editpromotionbanner',compact('promotion_banner'));
    }

    public function savePromotionBanner(Request $request){

        if($request->all()){
            $validation_array = [
                'name'          => 'required',
                'website_url'   => 'required',
                'banner_image'  => 'required|file|image'
            ];

            $validator = Validator::make($request->all(), $validation_array);
            $validation_message   = get_message_from_validator_object($validator->errors());
            
            if($validator->fails()){
                return back()->with('error', $validation_message);       
            }else{
                $data = array(
                    'name'          => $request->name,
                    'website_url'   => $request->website_url,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s')
                );

                if(!empty($request->banner_image)){
                    $destinationPath = base_path('images/');
                    $profile_picture = quickRandom(3).date('YmdHis').'pb.'.$request->banner_image->getClientOriginalExtension();
                    $request->banner_image->move($destinationPath, $profile_picture); 
                    $data['banner_image'] = $profile_picture;
                }

                PromotionBanner::insert($data);
                return redirect()->route('promotionbanner')->withSuccess('Promotion Banner added successfully!');
            }
        }
        return redirect()->route('promotionbanner');
    }

    public function updatePromotionBanner(Request $request){
        $id = ___decrypt($request->id);
        $promotion_banner      = PromotionBanner::getPromotionBannerById($id);

        if(!empty($promotion_banner['banner_image']) && file_exists(base_path('images/').$promotion_banner['banner_image'])){
            $previous_banner_image            = $promotion_banner['banner_image'];
            $promotion_banner['banner_image'] = url('images').'/'.$promotion_banner['banner_image'];
        }else{
            $previous_banner_image = $promotion_banner['banner_image'] = '';
        }

        if($request->all()){
            $validation_array = [
                'name'          => 'required',
                'website_url'   => 'required'
            ];

            if($promotion_banner['banner_image'] == '' && empty($request->banner_image)){
                $validation_array['banner_image'] = 'required|file|image';
            }else{
                $validation_array['banner_image'] = 'file|image';
            }
            

            $validator = Validator::make($request->all(), $validation_array);
            $validation_message   = get_message_from_validator_object($validator->errors());
            
            if($validator->fails()){
                return back()->with('error', $validation_message);       
            }else{
                $data = array(
                    'name'          => $request->name,
                    'website_url'   => $request->website_url,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s')
                );

                if(!empty($request->banner_image)){
                    $destinationPath = base_path('images/');
                    $profile_picture = quickRandom(3).date('YmdHis').'pb.'.$request->banner_image->getClientOriginalExtension();
                    $request->banner_image->move($destinationPath, $profile_picture); 
                    $data['banner_image'] = $profile_picture;

                    if($promotion_banner['banner_image'] != ''){
                        unlink(base_path('images/').$previous_banner_image);
                    }
                }

                if(empty($promotion_banner['id'])){
                    $res = PromotionBanner::insert($data);
                }else{
                    PromotionBanner::where('id',$promotion_banner['id'])->update($data);
                }
                return redirect()->route('promotionbanner')->withSuccess('Promotion Banner updated successfully!');
            }
        }
        return redirect()->route('promotionbanner');
    }

    public function deletePromotionBanner(Request $request){

        if($request->id){
            $id = ___decrypt($request->id);
            
            $promotion_banner      = PromotionBanner::getPromotionBannerById($id);

            if(!empty($promotion_banner['banner_image']) && file_exists(base_path('images/').$promotion_banner['banner_image'])){
                $previous_banner_image            = $promotion_banner['banner_image'];
                $promotion_banner['banner_image'] = url('images').'/'.$promotion_banner['banner_image'];
            }else{
                $previous_banner_image = $promotion_banner['banner_image'] = '';
            }

            if($promotion_banner['banner_image'] != ''){
                unlink(base_path('images/').$previous_banner_image);
            }

            PromotionBanner::where('id',$promotion_banner['id'])->update(['deleted_at' => date('Y-m-d H:i:s')]);
            return redirect()->route('promotionbanner')->withSuccess('Promotion Banner deleted successfully!');
        }
        return redirect()->route('promotionbanner');
    }
    
    
    public function submitContactData(Request $request){
        $mailData = array(
              'name' => $request->name,
              'email' => $request->email,
              'subject' => $request->subject,
              'message' => $request->message
            );
        //print_r($mailData);die; 
        Mail::to('admin@masstv.app')->send(new \App\Mail\ContactEmail($mailData));
        //  echo ("<script LANGUAGE='JavaScript'>
        //             window.alert('Query submitted successfully');
        //             window.location.href='http://tec24.in/androidtv/website';
        //             </script>");
        // return redirect()->route('website');
         echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
    echo '<script>
        setTimeout(function() {
            swal({
                title: "CONGRATULATIONS!",
                text: "Your Message Submitted To Us.We Will Reach You Soon!",
                type: "success",
                confirmButtonText: "Ok"
            }, function() {
                window.location = "http://masstv.app/website";
            }, 1000);
        });
        </script> ';     
    }
    
    // WebSeries Module Functions 
    
    public function webseriesList(Request $request){
        if (session()->get('admin_id')){
        $videos   = Video::where('category','Web Series')->groupBy('title')->orderBy('id','desc')->get();
        return view('web_series_list',compact('videos'));
         }else{
            return redirect()->route('admin');
          } 
    }

    public function webseriesSeason(Request $request,$id){
        if (session()->get('admin_id')){
        $webseries              = Video::where('id',$id)->first();
        $videos['content_info'] = $webseries;
        $videos['seasons']      = Video::where('category','Web Series')->where('title',$webseries->title)->groupBy('season')->orderBy('id')->get();
        return view('web_series_seasons',compact('videos'));
         }else{
            return redirect()->route('admin');
          } 
    }

    public function webseriesEpisode(Request $request,$id){
         if (session()->get('admin_id')){
        $webseries               = Video::where('id',$id)->first();
        $videos['content_info']  = $webseries;
        $videos['episodes']      = Video::where('category','Web Series')->where('title',$webseries->title)->where('season',$webseries->season)->orderBy('id','desc')->get();
        
        return view('web_series_episodes',compact('videos'));
         }else{
            return redirect()->route('admin');
          } 
    }


    public function addWebseries()
    {
         if (session()->get('admin_id')){
        $video = [
            'title'             => '',
            'next_season'       => 'S1',
            'next_episode'      => 1,
            'redirect_url'      => 'webserieslist',
            'form_type'         => 'web_series'
        ];
        return view('add_webseries',compact('video'));
        }else{
            return redirect()->route('admin');
          }
    }

    public function addWebseriesSeason(Request $request,$series_id)
    {
        if (session()->get('admin_id')){

        $webseries = Video::where('id',$series_id)->first()->toArray();

        $webseries = Video::where('title',$webseries['title'])->orderBy('season','desc')->first();
        
        $season = $webseries->season;
        $season = str_replace('S','',$season);
        $next_season = $season + 1;
        $next_season = 'S'.$next_season;
        
        $video  = [
            'id'            => $series_id,
            'title'         => $webseries->title,
            'next_season'   => $next_season,
            'next_episode'  => 1,
            'redirect_url'  => 'webseriesseason/'.$series_id,
            'form_type'     => 'season'
        ];
        
        return view('add_webseries',compact('video'));
        }else{
            return redirect()->route('admin');
          }
    }

    public function addEpisode(Request $request,$season_id)
    {
        if (session()->get('admin_id')){

        $webseries = Video::where('id',$season_id)->first()->toArray();

        $webseries = Video::where('title',$webseries['title'])->where('season',$webseries['season'])->orderBy('episode','desc')->first()->toArray();
        
        
        $episode = $webseries['episode'];
        $episode = str_replace('E','',$episode);
        
        $webseries['next_season']     =  $webseries['season'];
        $webseries['next_episode']    =  (int)$episode + 1;
        $webseries['redirect_url']    = 'webseriesepisode/'.$season_id;
        $webseries['form_type']       = 'episodes';
        $video  = $webseries;
        
        return view('add_webseries',compact('video'));
        }else{
            return redirect()->route('admin');
          }
    }

    public function saveWebseries(Request $request)
    {
        
        if($request->all()){

            $validation_array = [
                'title'                                 => ['required',new CheckWebseriesTitle($request->video_id)],
                //'subtitle'                              => 'required',
                'episode_array'                         => 'required|array',
                'episode_array.*.episode_name'          => 'required',
                'episode_array.*.episode_description'   => 'required',
                'episode_array.*.episode'               => 'required|file|mimes:mp4,x-flv,x-mpegURL,MP2T,3gpp,quicktime,x-msvideo,x-ms-wmv',
                //'episode_array.*.srt'                   => 'required|file|mimes:txt,srt',
            ];

            $validation_attributes = [
                'title'                                 => 'Web Series Title',
               // 'subtitle'                              => 'Web Series Description',
                'episode_array.*.episode_name'          => 'Episode Name',
                'episode_array.*.episode_description'   => 'Episode Description',
                'episode_array.*.episode'               => 'Episode Video',
               // 'episode_array.*.srt'                   => 'Episode Subtitle'
            ];

            if(empty($request->no_thumb)){
                $validation_array['thumb'] = 'required|file|image';
            }

            $validator = Validator::make($request->all(), $validation_array,[],$validation_attributes);
            $validation_message   = get_message_from_validator_object($validator->errors());
            
            if($validator->fails()){
                return back()->with('error', $validation_message);       
            }else{


                if(!empty($request->thumb)){
                    $destinationPath = base_path('images');
                    $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
                    $request->thumb->move($destinationPath, $thumb); 
                }else{
                    $thumb = isset($request->no_thumb) ? $request->no_thumb : '';
                } 
                $i = isset($request->next_episode) ? $request->next_episode : 1;

                foreach ($request->episode_array as $key => $value) {
                    $dur = $value['duration'];
                    if($dur){
                        $seconds = round($dur);
                 
                        $duration = sprintf('%02d:%02d:%02d', ($seconds/ 3600),($seconds/ 60 % 60), $seconds% 60);
                    }else{
                        $duration = '00:00:00';
                    }
                    
                       $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
                         $bucket = Config::get('filesystems.disks.s3.bucket');
                       // print_r($disk);die;
                      // $provider = CredentialProvider::env();
                       $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
                         $credentials = array (
                                         'version' => 'latest',
                                         'region' => 'us-west-2',
                                         'credentials' =>$provider
                                         );
                       $client = new S3Client($credentials);
                      // print_r($client);die;
                    
                
                     if ($value['episode']) {
       
                        $file = $value['episode'];
                        $name = time() . $file->getClientOriginalName();
                        $key =  $name;
                       // $mime = $file->getMimeType();
                        $path = realpath($value["episode"]["tmp_name"]);
                        $fullpath = $path;
                       // print_r($key);die;
                      
                       // $result = $client->upload($bucket, $key, 'public-read');
                     
                        $uploader = new MultipartUploader($client, $fullpath, [
                              'bucket' => $bucket,
                              'key'    => $key,
                              'ACL'    => 'public-read',
                              'params' => [
                                    'ContentType' => 'video/mp4'
                                ]
                        ]);
                       
                            $result = $uploader->upload();
                        
                         $fileNameToStore = $result->get('ObjectURL');
                    } else {
                        $key = 'novideo.mp4';
                    }

                    if (!empty($value['srt'])) {
                        $filenameWithExt = $value['srt']->getClientOriginalName();
                        $filename         = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension        = $value['srt']->getClientOriginalExtension();
                        $srt              = $filename.time().'.'.$extension;

                        $video = $value['srt'];
                       
                        $destinationPath = base_path('subtitle');
                        $video->move($destinationPath, $srt);
                    } else {
                        $srt = '';
                    }
                    
                    $data = array(
                        'user_id'               => '0',
                        'title'                 => $request->title,
                        'category'              => 'Web Series',
                        'season'                => $request->season,
                        'episode_name'          => $value['episode_name'],
                        'episode_description'   => $value['episode_description'],
                        'episode'               => 'E'.$i++,
                        'duration'              => $duration,
                        'thumb'                 => $thumb,
                        'source'                => $key,
                        'subtitle'              => $request->subtitle,
                        'srt'                   => $srt,
                        'uploaded_by'           => '2',
                        'admin_approved'        => '1',
                        'video_type'            => 'web_series',
                        'tags'                  => $request->tags
                    );
                        
                    $res = Video::insert($data);
                }

                return redirect()->to($request->redirect_url)->withSuccess('Webseries added successfully!');
            }
        }
        return redirect()->route('webserieslist');
    }
    
    
    public function editWebseriesEpisode(Request $request,$id){
       if (session()->get('admin_id')){
        $episode               = Video::where('id',$id)->first();

        if(!empty($episode->source) && file_exists(base_path('videos/').$episode->source)){
            $episode->source = url('videos').'/'.$episode->source;
        }else{
            $episode->source = '';
        }

        if(!empty($episode->srt) && file_exists(base_path('subtitle/').$episode->srt)){
            $episode->srt_name = $episode->srt;
            $episode->srt = url('subtitle').'/'.$episode->srt;
        }else{
            $episode->srt_name = $episode->srt = '';
        }
        $episode->redirect_url = 'webseriesepisode/'.$id;

        return view('edit_webseries_episode',compact(['episode']));
        }else{
            return redirect()->route('admin');
          }
    }

    public function updateWebseriesEpisode(Request $request)
    {
        if($request->all()){

            $episode = Video::where('id',$request->id)->first();

            if(!empty($episode->source) && file_exists(base_path('videos/').$episode->source)){
                $previous_source = $episode->source;
                $episode->source = url('videos').'/'.$episode->source;
            }else{
                $previous_source = $episode->source = '';
            }

            if(!empty($episode->srt) && file_exists(base_path('subtitle/').$episode->srt)){
                $previous_srt = $episode->srt;
                $episode->srt = url('subtitle').'/'.$episode->srt;
            }else{
                $previous_srt = $episode->srt = '';
            }

            $validation_array = [
                'id'                    => 'required',
                'episode_name'          => 'required',
                'episode_description'   => 'required'
            ];

            if($episode->source == '' && empty($request->source)){
                $validation_array['source'] = 'required|file|mimes:mp4,x-flv,x-mpegURL,MP2T,3gpp,quicktime,x-msvideo,x-ms-wmv';
            }else{
                $validation_array['source'] = 'file|mimes:mp4,x-flv,x-mpegURL,MP2T,3gpp,quicktime,x-msvideo,x-ms-wmv';
            }

            if($episode->srt == '' && empty($request->srt)){
                $validation_array['srt'] = 'required|mimes:txt,srt';
            }else{
                $validation_array['srt'] = 'mimes:txt,srt';
            }

            $validation_attributes = [
                'episode_name'         => 'Episode Name',
                'episode_description'  => 'Episode Description',
                'srt'                  => 'Subtitles',
                'source'               => 'Episode Video'
            ];

            $validator = Validator::make($request->all(), $validation_array,[],$validation_attributes);
            $validation_message   = get_message_from_validator_object($validator->errors());
            
            if($validator->fails()){
                
                return back()->with('error', $validation_message);       
            }else{

                if(!empty($request->duration)){
                    $seconds = round($request->duration);
             
                    $duration = sprintf('%02d:%02d:%02d', ($seconds/ 3600),($seconds/ 60 % 60), $seconds% 60);
                }else{
                    $duration = $episode->duration;
                }
                    
                $data = array(
                    'category'              => 'Web Series',
                    'episode_name'          => $request->episode_name,
                    'episode_description'   => $request->episode_description,
                    'duration'              => $duration,
                    'uploaded_by'           => '2',
                    'admin_approved'        => '1',
                    'video_type'            => 'web_series',
                );

               
                  if ($request->source) {
       
                        $file = $request->source;
                        $name = time() . $file->getClientOriginalName();
                        $data['source'] =  $name;
                      //  $mime = $file->getMimeType();
                        $path = realpath($_FILES["source"]["tmp_name"]);
                        $fullpath = $path;
                       // print_r($key);die;
                         $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
                         $bucket = Config::get('filesystems.disks.s3.bucket');
                       // print_r($disk);die;
                      // $provider = CredentialProvider::env();
                       $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
                         $credentials = array (
                                         'version' => 'latest',
                                         'region' => 'us-west-2',
                                         'credentials' =>$provider
                                         );
                       $client = new S3Client($credentials);
                      // print_r($client);die;
                      //  $result = $client->upload($bucket, $key, 'public-read');
                    
                        $uploader = new MultipartUploader($client, $fullpath, [
                              'bucket' => $bucket,
                              'key'    => $key,
                              'ACL'    => 'public-read',
                              'params' => [
                                    'ContentType' => 'video/mp4'
                                ]
                        ]);
                       
                            $result = $uploader->upload();
                        
                        
                         $fileNameToStore = $result->get('ObjectURL');
                    } else {
                        $key = 'novideo.mp4';
                    }

                if ($request->srt) {
                    $filenameWithExt  = $request->srt->getClientOriginalName();
                    $filename         = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension        = $request->srt->getClientOriginalExtension();
                    $srt              = $filename.time().'.'.$extension;
                    $video            = $request->srt;
                    
                    $destinationPath = base_path('subtitle');
                    $video->move($destinationPath, $srt);
                    $data['srt'] = $srt;

                    if($episode->srt != ''){
                        unlink(base_path('subtitle/').$previous_srt);
                    }
                }
                
                        
                $res = Video::where('id',$request->id)->update($data);

                return redirect()->to('webseriesepisode/'.$request->id)->withSuccess('Episode details updated successfully!');
            }
        }
        return redirect()->to('webseriesepisode/'.$request->id);
    }

    public function editWebseriesSeason(Request $request,$id){
        if (session()->get('admin_id')){
        $season               = Video::where('id',$id)->where('status',1)->first();
        if(empty($season)){
            return back();
        }

        if(!empty($season->thumb) && file_exists(base_path('images/').$season->thumb)){
            $season->thumb = url('images').'/'.$season->thumb;
        }else{
            $season->thumb = '';
        }

        $season->redirect_url = 'webseriesseason/'.$id;

        return view('edit_webseries_season',compact(['season']));
        }else{
            return redirect()->route('admin');
          } 
    }

    public function updateWebseriesSeason(Request $request)
    {
        if($request->all()){

            $season = Video::where('id',$request->id)->first();

            if(!empty($season->thumb) && file_exists(base_path('images/').$season->thumb)){
                $previous_thumb = $season->thumb;
                $season->thumb = url('images').'/'.$season->thumb;
            }else{
                $previous_thumb = $season->thumb = '';
            }

            $validation_array = [
                'id'                    => 'required',
                'subtitle'              => 'required'
            ];

            if($season->thumb == '' && empty($request->thumb)){
                $validation_array['thumb'] = 'required|file|image';
            }else{
                $validation_array['thumb'] = 'file|image';
            }

            $validation_attributes = [
                'subtitle'  => 'Season Description',
                'thumb'     => 'Season Banner'
            ];

            $validator = Validator::make($request->all(), $validation_array,[],$validation_attributes);
            $validation_message   = get_message_from_validator_object($validator->errors());
            
            if($validator->fails()){
                
                return back()->with('error', $validation_message);       
            }else{
                    
                $data = array(
                    'category'              => 'Web Series',
                    'subtitle'              => $request->subtitle,
                    'uploaded_by'           => '2',
                    'admin_approved'        => '1',
                    'video_type'            => 'web_series',
                );

                if(!empty($request->thumb)){
                    $destinationPath = base_path('images');
                    $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
                    $request->thumb->move($destinationPath, $thumb); 

                    if($season->thumb != ''){
                        unlink(base_path('images/').$previous_thumb);
                    }
                    $data['thumb'] = $thumb;
                }
                     
                $res = Video::where('title',$season->title)->where('season',$season->season)->update($data);

                return redirect()->to('webseriesseason/'.$request->id)->withSuccess('Season details updated successfully!');
            }
        }
        return redirect()->to('webseriesseason/'.$request->id);
    }
    
    public function partner(){
        $details = Partner::orderBy('id','desc')->get();
        return view('partner', compact('details'));
    }
    
    public function addPartner(){
        if (session()->get('admin_id')){
        return view('addpartner');
        }else{
            return redirect()->route('admin');
          } 
    }
    
    public function savePartners(Request $request){
         if(!empty($request->partner_image)){
             $destinationPath = base_path('images');
              $partner_image = time().'.'.$request->partner_image->getClientOriginalExtension();
            //  print_r($thumb);die;
              $request->partner_image->move($destinationPath, $partner_image); 
          }else{
             $partner_image = '';
         }
         
         $data = [
               'name' => $request->name,
               'image' => $partner_image,
               'status' => "1"
             ];
        $res = Partner::create($data); 
        return redirect()->route('partner')->withSuccess('Partner added successfully!');
    }
    
    public function activePartner(Request $request,$id){
        $data = ['status' => '1'];
        $where = ['id' => $id];
        
        $res = Partner::where($where)->update($data);
        return redirect()->route('partner')->withSuccess('Partner activated successfully!');
    }
    
    public function deactivePartner(Request $request,$id){
        $data = ['status' => '0'];
        $where = ['id' => $id];
        
        $res = Partner::where($where)->update($data);
        return redirect()->route('partner')->withSuccess('Partner deactivated successfully!');
    }
    
    public function jobPortal(){
        if (session()->get('admin_id')){
        $alljobs = Job::where('status','1')->orderBy('id','desc')->get();
        return view('alljobs', compact('alljobs'));
         }else{
            return redirect()->route('admin');
          } 
    }
    
    public function addJob(){
         if (session()->get('admin_id')){
        return view('addjobs');
         }else{
            return redirect()->route('admin');
          } 
    }
    
    public function saveJobs(Request $request){
        $input = $request->all();
        $input['status'] = "1";
        $details = Job::create($input);
        return redirect()->route('jobportal')->withSuccess('Job created successfully!');
        
    }
    
    public function activeJob(Request $request,$id){
        $data = ['status' => '1'];
        $where = ['id' => $id];
        
        $res = Job::where($where)->update($data);
        return redirect()->route('jobportal')->withSuccess('Job activated successfully!'); 
    }
    
     public function deactiveJob(Request $request,$id){
        $data = ['status' => '0'];
        $where = ['id' => $id];
        
        $res = Job::where($where)->update($data);
        return redirect()->route('jobportal')->withSuccess('Job deactivated successfully!');
    }


     public function notification(Request $request){
         if (session()->get('admin_id')){
        $userdetails = User::all();
        return view('sendnotification', compact('userdetails'));
        }else{
            return redirect()->route('admin');
          } 
    }
    
    public function sendNotification(Request $request){
        $validator = Validator::make($request->all(), [
            'user' => 'required',
            'title' => 'required',
            'message' => 'required',
        ]);
   
        if($validator->fails()){
             return back()->with('error','User field is mandatory!');       
        } 
        
         $url = 'https://fcm.googleapis.com/fcm/send';
        
         $api_key = 'AAAA0btHNQU:APA91bEWnWrZ9FfoqbfDzpipLjhqDvKtv0Nx3PTUc203-fPdJ42eKjy4W8h5lXDGtsi9E6OuSS7s2k3ejoJiuo7Gctd2rpqH1QlDsuwKpWvem9-YJlOJv_1AV79XYS7VYzuCNxpIvJ4F';
          // print_r($request->user);die;             
            // $tokendetails = User::where('id',$request->user_id)->first();
            $tokendetails = Device::getDevicesByUserId($request->user);
           // print_r($tokendetails);die;
          if(empty($tokendetails)){
                return back()->with('Unauthorised.', 'No fcm token found for this user id.'); 
           }else{
         
            $userfcm = [];
            foreach ($tokendetails as $key => $value) {
                $userfcm[] = $value['device_token'];
            }
           // print_r($userfcm);die;
            
            $title = $request->title;
            $body = $request->message;
           // $notification = array('title' =>$title , 'text' => $body, 'sound' => 'default', 'badge' => '1');
           // $arrayToSend = array('to' => $userfcm, 'notification' => $notification,'priority'=>'high');
            
           $notification = [
            'title' => $title,
            'body'  => $body,
            //'image' => 'https://www.penang-traveltips.com/0-pics/2018/matta-fair-balkans-1.jpg',
            'badge' => 1,
            'icon' =>'default', 
            'sound' => 'default'
        ];
        
           $data = [
            'title' => $title,
            'body'  => $body,
            'badge' => 0,
            ];
            
            $arrayToSend = [
            // 'to' => $userfcm, 
            'registration_ids' => $userfcm, 
            'notification' => $notification,
            "data" => $data
        ];
            
            $headers = [
            'Authorization: key=' . $api_key,
            'Content-Type: application/json'
           ];
            
             $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arrayToSend));
            $response = curl_exec($ch);
           
          // print_r($response);die;
            if ($response === FALSE) {
              die('FCM Send Error: ' . curl_error($ch));
             return back()->with('error','Please try later!');
            }else{
                
             return back()->with('success','Notification send successfully!');    
                
            }
             curl_close($ch);
           // return $response;
           
         
           }
           
    }


      public function awsupload(Request $request){
         if (session()->get('admin_id')){
         $cat = Category::getAllCategories();
            return view('awsuploadform', compact('cat'));
            }else{
            return redirect()->route('admin');
          } 
        } 
        
        
     public function doAwsUpload(Request $request){
         
          $provider = CredentialProvider::env();
          $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );

         $s3 = new S3Client($credentials);
         //print_r($s3);die;
       
        
         if ($request->hasFile('source')) {
            $file = $request->file('source');
            $name = time() . $file->getClientOriginalName();
            $filePath =  $name;
            $disk = Storage::disk('s3');
            $disk->put($filePath, fopen($file, 'r+'));
            //$disk->put($filePath, file_get_contents($file));
            $disk->setVisibility($filePath, 'public');

            $url = $disk->url($filePath);
            
           print_r("uploaded");
           echo "<br>";
           print_r($url);die;
            }else{
                print_r("Please select video source file");die;
            }
             
            // return back()->withSuccess('Image uploaded successfully');
     }  
     
     
       public function awsTranscodeingTest(Request $request){
            
             $provider = CredentialProvider::env();
             $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );
           // print_r($credentials);die;                 
           $s3 = new S3Client($credentials);
            $videourl = Storage::disk('s3')->url('1628164004WhatsAppVideo.mp4');
          // print_r($videourl);die;
            
           
            $etc_provider = new Credentials(env('AWS_ACCESS_KEY_ID'), env('AWS_SECRET_ACCESS_KEY'));
            $sts = StsClient::factory(array(
                'profile' => 'technodroids',
                'version' => 'latest',
                'region' => 'us-west-2',
                'credentials' => $etc_provider
            ));
            // $result = $sts->getSessionToken();
           // print_r($sts);die;
           $elasticTranscoder = ElasticTranscoderClient::factory(array(
                // 'profile' => 'technodroids',
                 'region'  => 'us-west-2',
                 'version' => 'latest',
                 'credentials' => $etc_provider
             ));
             
           // print_r($elasticTranscoder);die;
          
        //    $job = $elasticTranscoder->createJob(array(

        //     'PipelineId' => '1627927997062-3wf75u',
        
        //     'Input' => array(
        //         'Key' => $videourl,
        //         'FrameRate' => 'auto',
        //         'Resolution' => 'auto',
        //         'AspectRatio' => 'auto',
        //         'Interlaced' => 'auto',
        //         'Container' => 'auto',
        //     ),
          
        //     'Outputs' => array(
        //         array(
        //             'Key' => 'masstv.mp4',
        //             'Rotate' => 'auto',
        //             'PresetId' => '1627928361486-ugtj7w',
        //             'SegmentDuration'=>'10'
        //         ),
        //     ),
        //    // 'OutputKeyPrefix' => 'masstv/',
        // ));
        // dd($job);die;
        // $jobData = $job->get('Job');
        // $jobId = $jobData['Id'];  
        // print_r($jobId);die;
        
        //To get job status
        // $response = $elasticTranscoder->readJob(array('Id' => $jobId));
        // $jobData = $response->get('Job');

          $disk = Storage::disk('s3');
          $stream = $disk->getDriver()
                         ->readStream($videourl);
          file_put_contents($targetFile, stream_get_contents($stream), FILE_APPEND);
          print_r($stream);die;
       }
       
       
        private function jobStatus($jobId){
            
             $ElasticTranscoder = AWS::createClient('ElasticTranscoder');
             $result = $ElasticTranscoder->readJob(['Id' => $jobId]);
             dd($result);
        } 

         public function userAnalytics(Request $request){
             if (session()->get('admin_id')){
            $details = UserVideoAnalytic::join('videos', 'videos.id', '=', 'user_video_analytics.video_id')->selectRaw('SUM(total_watched_duration) as total_duration,COUNT(user_video_analytics.user_id) as total_views, DATE(user_video_analytics.created_at) as createdDate, user_video_analytics.video_id, user_video_analytics.id as analytics_id, user_video_analytics.from_country, videos.title')->groupBy('createdDate')->groupBy('video_id')->get();
            //dd($details);die;
            return view('useranalytics', compact('details'));
             }else{
            return redirect()->route('admin');
          } 
        }  

         public function userAnalyticsDetails(Request $request,$id){
            $details = UserVideoAnalytic::where('id', $id)->first();
            $result = UserVideoAnalytic::where('video_start_date', $details->video_start_date)->where('video_id', $details->video_id)->get()->toArray();
            //dd($res);die;
            return view('useranalyticsdetails', compact('result'));
        }  

         public function deleteAll(Request $request)
        {
            $id = $request->id;
            foreach ($id as $ids) 
            {
                Video::where('id', $ids)->delete();
            }
    
          return redirect()->route('deletedvideos')->withSuccess('Video deleted successfully!');
        } 


        public function liveStreamingAdmin(Request $request){
            $details = LiveStreaming::all();
           // print_r($details);die;
            return view('live_streaming',compact('details'));
        }
        
        public function activateStream(Request $request,$id){
            $update = ['status' => 1];
            $where = ['id' => $id];
            $details = LiveStreaming::where($where)->update($update);
            return redirect()->route('livestreamingadmin')->withSuccess('Streaming activated successfully!');
        }
        
         public function deactiveStream(Request $request,$id){
            $update = ['status' => 0];
            $where = ['id' => $id];
            $details = LiveStreaming::where($where)->update($update);
            return redirect()->route('livestreamingadmin')->withSuccess('Streaming deactivated successfully!');
        } 

        public function exportCSVUserAnalytics(Request $request){
          // $query = UserVideoAnalytic::orderBy('id','desc')->get()->toArray();

           $query = UserVideoAnalytic::join('videos', 'videos.id', '=', 'user_video_analytics.video_id')->selectRaw('SUM(total_watched_duration) as total_duration,COUNT(user_video_analytics.user_id) as total_views, DATE(user_video_analytics.created_at) as createdDate, user_video_analytics.video_id, user_video_analytics.id as analytics_id, user_video_analytics.from_country, videos.title')->groupBy('createdDate')->groupBy('video_id')->get()->toArray();
          // dd($result);die;

           if($query){ 
                $delimiter = ","; 
                $filename = "analytics-data_" . date('Y-m-d') . ".csv"; 
                 
                // Create a file pointer 
                $f = fopen('php://memory', 'w'); 
                 
                // Set column headers 
                $fields = array('ID', 'Watch Start', 'Minutes watched', 'Total Views', 'Title', 'Filmhub SKU', 'Country of Watch', 'Unit Rate', 'Sales Currency', 'Final Revenue', 'Revenue currency'); 
                fputcsv($f, $fields, $delimiter); 
                 
                // Output each row of the data, format line as csv and write to file pointer 
               // while($row = $query){ 
                $x = 1;
                    foreach($query as $row){
                   // $status = ($row['status'] == 1)?'Active':'Inactive';
                     $staticvalue = 'Filmhub SKU'; 
                     $unitrate = '0.20';
                     $salescurrency = 'USD';
                    $lineData = array($x++, $row['createdDate'], $row['total_duration'], $row['total_views'], $row['title'], $staticvalue, $row['from_country'], $unitrate, $salescurrency, number_format(0.20 * $row['total_duration'], 2), $salescurrency); 
                    fputcsv($f, $lineData, $delimiter); 
                } 
                 
                // Move back to beginning of file 
                fseek($f, 0); 
                 
                // Set headers to download file rather than displayed 
                header('Content-Type: text/csv'); 
                header('Content-Disposition: attachment; filename="' . $filename . '";'); 
                 
                //output all remaining data on a file pointer 
                fpassthru($f); 
            } 
            exit;  
        } 

        public function exportUserDetails(Request $request){
          $query = User::orderBy('id','desc')->get()->toArray(); 
          
          if($query){ 
                $delimiter = ","; 
                $filename = "user-data_" . date('Y-m-d') . ".csv"; 
                 
                // Create a file pointer 
                $f = fopen('php://memory', 'w'); 
                 
                // Set column headers 
                $fields = array('ID', 'NAME', 'EMAIL', 'PHONE', 'CITY', 'STATE', 'COUNTRY', 'IP ADDRESS', 'CREATED AT', 'UPDATED AT'); 
                fputcsv($f, $fields, $delimiter); 
                 
                // Output each row of the data, format line as csv and write to file pointer 
               // while($row = $query){ 
                    foreach($query as $row){
                   // $status = ($row['status'] == 1)?'Active':'Inactive'; 
                      $details = $this->getIpDetails($row['ip_address']);
                      if(!empty($details->city)){ 
                      $city =  $details->city;
                      }else{
                        $city = '';
                      }
                      if(!empty($details->region)){
                      $state =  $details->region;
                       }else{
                        $state = '';
                      }
                      if(!empty($details->country)){
                      $country =  $details->country;
                      }else{
                        $country = '';
                      }
                    $lineData = array($row['id'], $row['name'], $row['email'], $row['phone_number'], $city, $state, $country, $row['ip_address'], $row['created_at'], $row['updated_at']); 
                    fputcsv($f, $lineData, $delimiter); 
                } 
                 
                // Move back to beginning of file 
                fseek($f, 0); 
                 
                // Set headers to download file rather than displayed 
                header('Content-Type: text/csv'); 
                header('Content-Disposition: attachment; filename="' . $filename . '";'); 
                 
                //output all remaining data on a file pointer 
                fpassthru($f); 
            } 
            exit;  
        }

         private function getIPDetails($ip){
            $details = json_decode(file_get_contents("http://ipinfo.io/{$ip}?token=07678cbf589bfb"));
            //print_r($details);die;
            return $details;
        }

        public function allVideo(Request $request){
           $videos = Video::orderBy('id','desc')->get();
          // print_r($allvideos);die;
           return view('allvideos', compact('videos'));
        } 

         public function userActivity(Request $request){
            if (session()->get('admin_id')){
            $details = UserVideoAnalytic::orderBy('id','desc')->get();
            //dd($details);die;
            return view('useractivity', compact('details'));
             }else{
            return redirect()->route('admin');
          }  
        } 
    
  
}
