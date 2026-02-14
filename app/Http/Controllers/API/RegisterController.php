<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use App\Models\Video;
use App\Models\UserQuery;
use App\Models\BankDetail;
use App\Models\PromoCode;
use App\Models\Category;
use App\Models\Subscription;
use App\Models\AdVideo;
use App\Models\LiveVideo;
use App\Models\WatchList;
use App\Models\Notification;
use App\Models\Original;
use App\Models\VideoPauseDetail;
use App\Models\RateVideo;
use App\Models\UserSubscription;
use App\Models\UserVideoAnalytic;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailDemo;
use Symfony\Component\HttpFoundation\Response;
use Twilio\Rest\Client;
use Stripe;
use App\Models\PromotionBanner;
use App\Models\Device;

use Aws\S3\S3Client;
use Aws\Sts\StsClient;
use Aws\Exception\AwsException;
use Aws\Credentials\CredentialsInterface;
use Aws\Credentials\CredentialProvider;
use Aws\Credentials\Credentials;
use Aws\ElasticTranscoder\ElasticTranscoderClient;
use Aws\S3\Exception\S3Exception;
//use Illuminate\Support\Facades\Storage;
use Storage;
use Config;
use Aws\Common\Exception\MultipartUploadException;
use Aws\S3\Model\MultipartUpload\UploadBuilder;
use Aws\S3\ObjectUploader;

class RegisterController extends BaseController
{
    /**
     * Register api
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //'name' => 'required',
            'email' => 'required|email|unique:users',
            'ip_address' => 'required',
           // 'c_password' => 'required|same:password',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $promo = PromoCode::first();
        $promocode = $promo->promo_code_name;
       // print_r($promocode);die;
        $email = $request->email;
        $cust = $this->createCustomer($email);
        $customer_id = $cust->id;
       // print_r($cust);die;
        $input = $request->all();
      //  $input['password'] = bcrypt($input['password']);
        $input['customer_id'] = $customer_id;
        $user = User::create($input);
        $otp = $this->getRandomString(4);
        $id = $user->id;
        $res = \App\Models\User::saveOTP($id,$otp);
        /*---------code to send email -----*/
       // $email = $request->email;
   
        $mailData = [
            'title' => 'Verification Email',
            //'body' => 'Your OTP is :'.$otp.'And your promo code for subscription is :'.$promocode
            'body' => $otp
        ];
  
        Mail::to($email)->send(new \App\Mail\EmailDemo($mailData));
        /*---------code to send email -----*/
       // $success['token'] =  $user->createToken('MyApp')->accessToken;
        $success['id'] =  $user->id;
        $success['email'] =  $user->email;
        $success['otp'] =  $otp;
        $success['customer_id'] =  $user->customer_id;
   
        return $this->sendResponse($success, 'OTP has been sent to your email.');
    }
    
    /**
     * Function to generate OTP
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */ 
     private function getRandomString($length) {
       $characters = '0123456789';
       $string = '';

       for ($i = 0; $i < $length; $i++) {
         $string .= $characters[mt_rand(0, strlen($characters) - 1)];
     }

      return $string;
   }
   
    /**
     * Login api
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            
            'email' => 'required|email',
            'ip_address' => 'required'
           
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $user = User::where('email', $request->email)->first();
       // print_r($user);die;
         if(!empty($user->email)){
           // print_r($user->id);die;
        if(Auth::loginUsingId($user->id)){
            $user = Auth::user();
            $id = $user->id;
            $otp = $this->getRandomString(4);
            $table = "users_otp";
            $otpdata = \App\Models\User::fetchOtpData($id,$table);
           // print_r($otpdata);die;
            if(!empty($otpdata)){
                $res = \App\Models\User::updateOTP($id,$otp); 
            }else{
               $res = \App\Models\User::saveOTP($id,$otp);    
            }
            $data111 = ['login_status' => '1'];
            $res111 = User::where('id',$id)->update($data111);
             /*---------code to send email -----*/
                $email = $request->email;
           
                $mailData = [
                    'title' => 'Verification Email',
                    'body' => 'Your OTP is :'.$otp
                ];
          
              $res11 =  Mail::to($email)->send(new \App\Mail\EmailDemo($mailData));
             // print_r($res11);die;
             /*---------code to send email -----*/
           // $success['token'] =  $user->createToken('MyApp')-> accessToken; 
            $success['user_id'] =  $user->id;
            $success['email'] =  $user->email;
            $success['otp'] =  $otp;
            $success['customer_id'] =  $user->customer_id;
   
            return $this->sendResponse($success, 'User login successfully.');
        } 
        else{ 
            return $this->sendError('Unauthorised.', ['error'=>'Something wrong']);
        }
      }else{
            $email = $request->email;
            $cust = $this->createCustomer($email);
            $customer_id = $cust->id;
            $input = $request->all();
            $input['login_status'] = "1";
          //  $input['password'] = bcrypt($input['password']);
            $input['customer_id'] = $customer_id;
            $user = User::create($input);
            $otp = $this->getRandomString(4);
            $id = $user->id;
            $res = \App\Models\User::saveOTP($id,$otp);
            /*---------code to send email -----*/
            $email = $request->email;
       
            $mailData = [
                'title' => 'Verification Email',
                'body' => 'Your OTP is :'.$otp
            ];
      
            Mail::to($email)->send(new \App\Mail\EmailDemo($mailData));
            /*---------code to send email -----*/
           // $success['token'] =  $user->createToken('MyApp')->accessToken;
            $success['id'] =  $user->id;
            $success['email'] =  $user->email;
            $success['otp'] =  $otp;
            $success['customer_id'] =  $user->customer_id;
       
            return $this->sendResponse($success, 'OTP has been sent to your email.'); 
      }    
        
    }
    
    /**
     * Google Login
     * Sarlesh Tiwari
     * @return \Illuminate\Http\Response
     */
    
    public function googleLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'ip_address' => 'required',
            'google_id'  => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }

        if($request->google_id){
            $user = User::where('email', $request->email)->orWhere('google_id', $request->google_id)->first();
           
            if(!empty($user->email)){
                if(!Auth::loginUsingId($user->id)){
                    return $this->sendError('Unauthorised.', ['error'=>'Something wrong']);
                } 
            }else{
                $user = User::where('email', $request->email)->orWhere('google_id', $request->google_id)->first();
               // print_r($user);die;
                if(!empty($user)){
                    User::where('email', '=', $request->email)->update(['google_id'=>$request->google_id]);
                }else{
                    $email          = $request->email;
                    $cust           = $this->createCustomer($email);
                    $customer_id    = $cust->id;
                    $input          = $request->all();
                    $input['login_status'] = "1";

                    $input['customer_id'] = $customer_id;
                    $user = User::create($input);
                }
            }

            $user= User::where("email",$request->email)->first();

            $id         = $user->id;
            $email      = $user->email;
            $name       = $user->name;
            $phone_number       = $user->phone_number;
            $paypal_id          = $user->paypal_id;
            $profile_picture    = $user->profile_picture;
            
            $success['user_id']         =  $id;
            $success['email']           =  $email;
            $success['name']            =  $name;
            $success['country']         =  $user->country;
            $success['state']           =  $user->state;
            $success['city']            =  $user->city;
            $success['phone_number']    =  strval($phone_number);
            $success['paypal_id']       =  $paypal_id;
            $success['profile_picture'] =  $profile_picture ? url('images/profile_picture').'/'.$profile_picture : '';

            return $this->sendResponse($success, 'OTP has been sent to your email.'); 
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'Invalid creds']);
        }
    }
    
    
    public function googleLoginIOS(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'ip_address' => 'required',
            'google_id'  => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $details = User::where('google_id', $request->google_id)->first();
        //print_r($request->all());die;
        if(empty($details)){
                $email          = $request->email;
                $cust           = $this->createCustomer($email);
                $customer_id    = $cust->id;
                $input          = $request->all();
                $input['login_status'] = "1";
                $input['customer_id'] = $customer_id;
                
                $user = User::create($input);
                //print_r($user);die;
                $profile_picture    = $user->profile_picture;
                $success['user_id']         =  $user->id;
                $success['google_id']       =  $user->google_id;
                $success['email']           =  $user->email;
                $success['name']            =  $user->name;
                $success['country']         =  $user->country;
                $success['state']           =  $user->state;
                $success['city']            =  $user->city;
                $success['phone_number']    =  strval($user->phone_number);
                $success['paypal_id']       =  $user->paypal_id;
                $success['profile_picture'] =  $profile_picture ? url('images/profile_picture').'/'.$profile_picture : '';
                //$success = $user;
                // $success['user_id'] = $user->id;
               // $success['profile_picture'] =  $profile_picture ? url('images/profile_picture').'/'.$profile_picture : '';
            return $this->sendResponse($success, 'Login Successfull.');
        }else{
            $profile_picture    = $details->profile_picture;
                $success['user_id']         =  $details->id;
                $success['google_id']       =  $details ->google_id;
                $success['email']           =  $details->email;
                $success['name']            =  $details->name;
                $success['country']         =  $details->country;
                $success['state']           =  $details->state;
                $success['city']            =  $details->city;
                $success['phone_number']    =  strval($details->phone_number);
                $success['paypal_id']       =  $details->paypal_id;
                $success['profile_picture'] =  $profile_picture ? url('images/profile_picture').'/'.$profile_picture : '';
            // $success = $details;
            // $success['user_id'] = $details->id;
           // $success['profile_picture'] =  $profile_picture ? url('images/profile_picture').'/'.$profile_picture : '';
           
            return $this->sendResponse($success, 'Login Successfull.'); 
        }
    }
    
    
    /**
     * OTP Verification
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function verifyOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'otp' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $user= User::where("email",$request->email)->first();
       // print_r($user->email);die;
        if(!empty($user)){
            $id = $user->id;
            $email = $user->email;
            $name = $user->name;
            $phone_number = $user->phone_number;
            $paypal_id = $user->paypal_id;
            $profile_picture = $user->profile_picture;
            $table = "users_otp";
            $otpdata = \App\Models\User::fetchOtpData($id,$table);
            if($otpdata[0]->otp == $request->otp){
                 $success['user_id'] =  $id;
                 $success['email'] =  $email;
                 $success['name'] =  $name;
                 $success['country'] =  $user->country;
                 $success['state'] =  $user->state;
                 $success['city'] =  $user->city;
                 $success['phone_number'] =  $phone_number;
                 $success['paypal_id'] =  $paypal_id;
                 $success['profile_picture'] =  url('images/profile_picture').'/'.$profile_picture;
                return $this->sendResponse($success, 'Otp matched successfully.'); 
            }else{
              return $this->sendError('Unauthorised.', ['error'=>'Otp does not match.']);     
            }
        }else{
          return $this->sendError('Unauthorised.', ['error'=>'Email does not exist.']);  
        }    
    }
    
    
    /**
     * Function for sending sms to user phone using twilio
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */ 
    protected function sendSMS($data123) {
          // Your Account SID and Auth Token from twilio.com/console
            $sid = 'ACb55cae06e6b441d14ddf945bed634edc';
            $token = '962ca795a23dea7c0ba14f2358f3c730';
           // print_r($data123);die;
            $client = new \Twilio\Rest\Client($sid, $token);
             $message = $client->messages
                  ->create($data123['phone'], // to
                       [
                           "from" => "+17634029997",
                           "body" => $data123['text']
                       ]
                  );    

    }
    
     /**
     * function to add user phone number
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function addPhone(Request $request){
          $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            //'phone_number' => 'required|unique:users',
            'phone_number' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $details = User::where('id',$request->user_id)->first();
        if(!empty($details)){
           // print_r($details->phone_verified);die;
            if($details->phone_verified == "0"){
                $data = ['phone_number' => $request->phone_number];
               // print_r($data);die;
                $id = $request->user_id;
                $res = User::saveUserPhone($id,$data);
                $otp = $this->getRandomString(4);
               // print_r($otp);die;
                $data123 = ['phone' => '+'.$request->phone_number, 'text' => 'Your otp is :'.$otp];
                $message_sent = $this->sendSMS($data123);
                $table = "user_phone_otp";
                $otpdata = \App\Models\User::fetchOtpData($id,$table);
                  // print_r($otpdata);die;
                    if(!empty($otpdata[0])){
                        $res1 = \App\Models\User::updatePhoneOTP($id,$otp); 
                    }else{
                       $res1 = \App\Models\User::savePhoneOTP($id,$otp);    
                    }
                 $success['user_id'] =  $id;
                 $success['otp'] =  $otp;
                 return $this->sendResponse($success, 'OTP has been sent to your phone.'); 
            }else{
                 return $this->sendError('Unauthorised.', ['error'=>'Phone number already exist.']); 
            }
        }else{
             return $this->sendError('Unauthorised.', ['error'=>'User id does not exist.']); 
        }
        
     }
     
     /**
     * function to verify user phone number
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     
     public function verifyPhone(Request $request){
           $validator = Validator::make($request->all(), [
            'phone_number' => 'required',
            'otp' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
         $user= User::where("phone_number",$request->phone_number)->first();
        if(!empty($user)){
            $id = $user->id;
            $phone_number = $user->phone_number;
            $email = $user->email;
            $name = $user->name;
            $profile_picture = $user->profile_picture;
            $table = "user_phone_otp";
            $otpdata = \App\Models\User::fetchOtpData($id,$table);
            if($otpdata[0]->otp == $request->otp){
                $verifyphone = \App\Models\User::verifyphone($id);
                 $success['user_id'] =  $id;
                 $success['phone_number'] =  $phone_number;
                 $success['email'] =  $email;
                 $success['name'] =  $name;
                 $success['profile_picture'] =  url('images/profile_picture').'/'.$profile_picture;
                return $this->sendResponse($success, 'Phone number verified successfully.'); 
            }else{
              return $this->sendError('Unauthorised.', ['error'=>'Otp does not match.']);     
            }
        }else{
          return $this->sendError('Unauthorised.', ['error'=>'Phone number does not exist.']);  
        } 
     }
     
     /**
     * function to upload video
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function uploadVideos(Request $request){
          $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            //'title' => 'required',
           // 'source' => 'mimetypes:video/avi,video/mpeg,video/mp4|required',
            'source' => 'required',
            'duration' => 'required',
           // 'thumb' => 'required',
           // 'category' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
          $disk = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
             $bucket = Config::get('filesystems.disks.s3.bucket');
             
           $provider = new Credentials('AKIA6RFI7KTAKRCSKK6Q', 'isS9uPoamEetVNaQiMviUUjqgXCiN2GJeyKxCDfm');
           $credentials = array (
             'version' => 'latest',
             'region' => 'us-west-2',
             'credentials' =>$provider
             );
           $client = new S3Client($credentials);
          // print_r($client);die;
          
        if ($request->source) {
       
            $file = $request->source;
            $name = time() . $file->getClientOriginalName();
            $key =  $name;
            $mime = $file->getMimeType();
           // print_r($mimes);die;
            $path = realpath($_FILES["source"]["tmp_name"]);
            $fullpath = $path;
           // print_r($key);die;
           
            //$result = $client->upload($bucket, $key, 'public-read');
            //  $uploader = new ObjectUploader(
            //     $client,
            //     $bucket,
            //     $key,
            //     $fullpath,
            //     $acl = 'public-read',
            //     array('params' => array('ContentType' => 'video/mp4'))
            // );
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
        if(!empty($request->thumb)){
         $destinationPath1 = base_path('images');
        $thumb = time().'.'.$request->thumb->getClientOriginalExtension();
       $request->thumb->move($destinationPath1, $thumb); 
        }else{
            $thumb = '';
        }

        // print_r($fileNameToStore);die;
        $data = array(
            'user_id' => $request->user_id,
            'title' => $request->title,
           // 'source_key' => $key,
            'source' => $key,
            'subtitle' => $request->subtitle,
            'thumb' => $thumb,
            'category' => $request->category,
            'duration' => $request->duration,
            'tags' => $request->tags,
            );
            
         $success = Video::create($data); 
        // $success['video_id'] = $res;
          return $this->sendResponse($success, 'Video uploaded successfully.'); 
     }
     
     /**
     * function to fetch subscription details by user id
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     
     public function mySubscription(Request $request){
            $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
         $id = $request->user_id;
        // $user= User::fetchUsersSubscription($id);
         $user= UserSubscription::where('user_id',$id)->orderBy('id','desc')->limit(1)->get();
        // print_r($user);die;
         if(!empty($user[0])){
             $now = time(); // or your date as well
            $your_date = strtotime($user[0]->subscription_date);
            $datediff = $now - $your_date;
            $totaldays = round($datediff / (60 * 60 * 24));
            $month = date('m');
            $year = date('Y');
            $daysinmonth = cal_days_in_month(CAL_GREGORIAN,$month,$year);
            $remaining_days = (int)$daysinmonth - (int)$totaldays;
        // print_r($remaining_days);die;     
        $success ['id'] = $user[0]->id;
        $success['user_id'] = $user[0]->user_id;
        $success['subscription_time'] = $user[0]->subscription_time;
        $success['subscription_date'] = $user[0]->subscription_date;
        $success['subscription_status'] = $user[0]->subscription_status;
        $success['subsctiption_amount'] = $user[0]->subscription_amount;
        $success['remaining_days'] = $remaining_days;
        $success ['subscription_type'] = $user[0]->subscription_type;
      
          return $this->sendResponse($success, 'User subscription data found.'); 
         }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);   
         }      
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
                 // print_r($date);echo('<br>');print_r($val->schedule_date);die;
                 if($val->schedule_date = $date and $val->schedule_time <= $time and $val->duration > $time){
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
                'source' => url('videos').'/'.$val->source,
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
              //$res = $data;
             } 
            
             if(!empty($data)){
               $success = $data;
               return $this->sendResponse($success, 'Live video data found.'); 
             }else{
                // return $this->sendError('Unauthorised.', ['error'=>'No live video found.']); 
              $offset = "1"; 
              $limit = "1";
            //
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
                        'source' => url('videos').'/'.$val->source,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category,
                        // 'schedule_time' => $val->schedule_time,
                        // 'schedule_date' => $val->schedule_date,
                        // 'duration' => $val->duration,
                        'video_type' => 'ad_video',
                        'srt' => $srt
                        );
                 $date = date('Y-m-d');
                // $time = date('H:i:s');
                 $live = LiveVideo::where('schedule_date', $date)->where('schedule_time','>=', $time)->get(); 
                // $new_array = array_merge($data, ['livevideo_details' => $live]);
                  $advideos_details = Video::where('category','Songs')->where('status','1')->where('admin_approved','1')->orderBy('id','desc')->limit(30)->get()->toArray(); 
                 //  foreach($advideos_details as $adss){
                     
                 //     $adss_data[] = [
                 //            'id' => $adss['id'],
                 //            'user_id' => $adss['user_id'],
                 //            'title' => $adss['title'],
                 //            'season' => $adss['season'],
                 //            'season_name' => $adss['season_name'],
                 //            'episode' => $adss['episode'],
                 //            'episode_name' => $adss['episode_name'],
                 //            'season_description' => $adss['season_description'],
                 //            'season_banner' => $adss['season_banner'],
                 //            'episode_description' => $adss['episode_description'],
                 //            'source' => url('videos').'/'.$adss['source'],
                 //            'trailer_video' => url('videos').'/'.$adss['trailer_video'],
                 //            'subtitle' => $adss['subtitle'],
                 //            'srt' => url('srt').'/'.$adss['srt'],
                 //            'thumb' => url('images').'/'.$adss['thumb'],
                 //            'category' => $adss['category'],
                 //            'duration' => $adss['duration'],
                 //            'uploaded_by' => $adss['uploaded_by'],
                 //            'admin_approved' => $adss['admin_approved'],
                 //            'status' => $adss['status'],
                 //            'seen' => $adss['seen'],
                 //            'tags' => $adss['tags'],
                 //            'video_type' => $adss['video_type'],
                 //            'release_date' => $adss['release_date'],
                 //            'created_at' => $adss['created_at'],
                 //            'updated_at' => $adss['updated_at']
                 //         ];
                 // }
                 $new_array = array_merge($data, ['livevideo_details' => $live, 'advideos_list' => $advideos_details]);
                 
               }
              if(!empty($new_array)){
                $success = $new_array;
               return $this->sendResponse($success, 'Live video data found.'); 
             // print_r($new_array);die; 
              }else{
                 return $this->sendError('Unauthorised.', ['error'=>'No data found.']);   
              }
             }
         }else{
           // return $this->sendError('Unauthorised.', ['error'=>'No data found.']); 
               $time = date("H:i:s");
            $timestamp = strtotime($time) + 60*60;
            $time_after = date('H:i:s', $timestamp);
           // print_r($time); echo'<br>'; print_r($time_after);die;
            $date = date('Y-m-d');
            //return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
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
                        'source' => url('videos').'/'.$val->source,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category,
                        // 'schedule_time' => $val->schedule_time,
                        // 'schedule_date' => $val->schedule_date,
                        // 'duration' => $val->duration,
                        'video_type' => 'ad_video',
                        'srt' => $srt
                        );
                 $date = date('Y-m-d');
                // $time = date('H:i:s');
                 $live = LiveVideo::where('schedule_date', $date)->where('schedule_time','>=', $time)->get(); 
                // $new_array = array_merge($data, ['livevideo_details' => $live]);
                 $advideos_details = Video::where('category','Songs')->where('status','1')->where('admin_approved','1')->orderBy('id','desc')->limit(30)->get()->toArray();
                 // foreach($advideos_details as $adss){
                     
                 //     $adss_data[] = [
                 //            'id' => $adss['id'],
                 //            'user_id' => $adss['user_id'],
                 //            'title' => $adss['title'],
                 //            'season' => $adss['season'],
                 //            'season_name' => $adss['season_name'],
                 //            'episode' => $adss['episode'],
                 //            'episode_name' => $adss['episode_name'],
                 //            'season_description' => $adss['season_description'],
                 //            'season_banner' => $adss['season_banner'],
                 //            'episode_description' => $adss['episode_description'],
                 //            'source' => url('videos').'/'.$adss['source'],
                 //            'trailer_video' => url('videos').'/'.$adss['trailer_video'],
                 //            'subtitle' => $adss['subtitle'],
                 //            'srt' => url('srt').'/'.$adss['srt'],
                 //            'thumb' => url('images').'/'.$adss['thumb'],
                 //            'category' => $adss['category'],
                 //            'duration' => $adss['duration'],
                 //            'uploaded_by' => $adss['uploaded_by'],
                 //            'admin_approved' => $adss['admin_approved'],
                 //            'status' => $adss['status'],
                 //            'seen' => $adss['seen'],
                 //            'tags' => $adss['tags'],
                 //            'video_type' => $adss['video_type'],
                 //            'release_date' => $adss['release_date'],
                 //            'created_at' => $adss['created_at'],
                 //            'updated_at' => $adss['updated_at']
                 //         ];
                 // } 
                 $new_array = array_merge($data, ['livevideo_details' => $live, 'advideos_list' => $advideos_details]);
                 
               }
              if(!empty($new_array)){
                $success = $new_array;
               return $this->sendResponse($success, 'Live video data found.'); 
             // print_r($new_array);die; 
              }else{
                 return $this->sendError('Unauthorised.', ['error'=>'No data found.']);   
              } 
         }
     }


     public function checkLiveVideo(){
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
                 // print_r($date);echo('<br>');print_r($val->schedule_date);die;
                 if($val->schedule_date = $date and $val->schedule_time <= $time and $val->duration > $time){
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
                'source' => url('videos').'/'.$val->source,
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
              //$res = $data;
             } 
            
             if(!empty($data)){
               $success = $data;
               return $this->sendResponse($success, 'Live video data found.'); 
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
                        'source' => url('videos').'/'.$val->source,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category,
                        // 'schedule_time' => $val->schedule_time,
                        // 'schedule_date' => $val->schedule_date,
                        // 'duration' => $val->duration,
                        'video_type' => 'ad_video',
                        'srt' => $srt
                        );
                 $date = date('Y-m-d');
                // $time = date('H:i:s');
                 $live = LiveVideo::where('schedule_date', $date)->where('schedule_time','>=', $time)->get(); 
                // $advideos_details = Video::where('category','Songs')->where('status','1')->where('admin_approved','1')->get()->toArray(); 
                // $new_array = array_merge($data, ['livevideo_details' => $live, 'advideos_list' => $advideos_details]);
                 $new_array = array_merge($data, ['livevideo_details' => $live]);
                 
               }
              if(!empty($new_array)){
                $success = $new_array;
               return $this->sendResponse($success, 'Live video data found.'); 
             // print_r($new_array);die; 
              }else{
                 return $this->sendError('Unauthorised.', ['error'=>'No data found.']);   
              }
             }
         }else{
              $time = date("H:i:s");
            $timestamp = strtotime($time) + 60*60;
            $time_after = date('H:i:s', $timestamp);
           // print_r($time); echo'<br>'; print_r($time_after);die;
            $date = date('Y-m-d');
            //return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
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
                        'source' => url('videos').'/'.$val->source,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category,
                        // 'schedule_time' => $val->schedule_time,
                        // 'schedule_date' => $val->schedule_date,
                        // 'duration' => $val->duration,
                        'video_type' => 'ad_video',
                        'srt' => $srt
                        );
                 $date = date('Y-m-d');
                // $time = date('H:i:s');
                 $live = LiveVideo::where('schedule_date', $date)->where('schedule_time','>=', $time)->get(); 
                // $advideos_details = Video::where('category','Songs')->where('status','1')->where('admin_approved','1')->get()->toArray(); 
                // $new_array = array_merge($data, ['livevideo_details' => $live, 'advideos_list' => $advideos_details]);
                 $new_array = array_merge($data, ['livevideo_details' => $live]);
                 
               }
              if(!empty($new_array)){
                $success = $new_array;
               return $this->sendResponse($success, 'Live video data found.'); 
             // print_r($new_array);die; 
              }else{
                 return $this->sendError('Unauthorised.', ['error'=>'No data found.']);   
              }
         }
     }
     
     /**
     * function to fetch video list
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function videoList(Request $request){
          $validator = Validator::make($request->all(), [
            'category' => 'required',
            'index' => 'required',
            'offset' => 'required',
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $cat = $request->category;
        $index = $request->index;   //this is offset being passed from front end
        $offset = $request->offset; //this is limit being passed from front end
       
        $query = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')->where('category', $cat)->where('admin_approved', "1")->where('videos.status', "1")->orderBy('videos.created_at','desc');
        if($cat == 'Web Series'){
            $query = $query->groupBy('videos.title');
        }
        $list = $query->offset($index)->limit($offset)->get();
        
        $count = $query->count();
       
         if(!empty($list[0])){
             foreach($list as $live){
                 $playback = VideoPauseDetail::where('user_id', $request->user_id)->where('video_id', $live->id)->orderBy('id','desc')->first();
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

                  if(!empty($live->trailer_video)){
                     $trailer_video = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$live->trailer_video;
                 }else{
                     $trailer_video = '';
                 }
                  if(!empty($live->source)){
                         $source = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$live->source;
                     }else{
                         $source = '';
                     }

                 $new = array(
                'id' => $live->id,
                'user_id' => $live->user_id,
                'title' => $live->title,
                'source_ad' => url('videos').'/6.1.mp4',
               // 'source' => url('videos').'/'.$live->source,
                'source' => $source,
                'trailer_video' => $trailer_video,
                'srt' => $srt,
                'subtitle' => $live->subtitle,
                'thumb' => url('images').'/'.$live->thumb,
                'category' => $live->category,
                'total_video_count' => $count,
                'playback_time' => $playback_time,
                'banner_image' => isset($live->banner_image)?url('images').'/'.$live->banner_image:'',
             );
             
            $watchlistdetails = WatchList::where('video_id',$live->id)->where('user_id',$request->user_id)->first();
            if(!empty($watchlistdetails)){
                $is_watch_later = true;
            }else{
                 $is_watch_later = false;
            }
            $ratingdetails = RateVideo::where('video_id',$live->id)->where('user_id',$request->user_id)->first();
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
                $userlastrating = RateVideo::where('video_id',$live->id)->where('user_id',$request->user_id)->orderBy('id','desc')->first();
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
               return $this->sendResponse($success, 'Video list data found.'); 
         }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
         }
     }
     
     /**
     * function to fetch category list
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function fetchMasterCategories(){
        $list = Category::withoutGlobalScope('ignore_web_series_category')->where('name','!=' , 'Advertisement')
            ->join('videos', 'videos.category', '=', 'categories.name')
            ->select('categories.id','categories.name', 'categories.banner_image')
            ->where('videos.admin_approved', '1')
            ->where('categories.status', '1')
            ->get();
       // print_r($list[0]);die;
        if(!empty($list[0])){
            foreach($list as $live){
               // $videos[] = Video::where('category',$live->name)->where('admin_approved', '1')->get()->toArray(); 
                    
                $success[] = array(
                'id' => $live->id,
                'name' => $live->name,
                'banner_image' => url('images').'/'.$list[0]->banner_image,
                
             );
              
            }
            //print_r($success);die;
            $unique_arr = array_unique(array_column($success , 'id'));
            $newarray[] = array_intersect_key($success , $unique_arr);
            $arraySingle = call_user_func_array('array_merge', $newarray);
            //print_r($arraySingle);die;
            $promotion_banner  = array();
           // $promotion_banner = PromotionBanner::getPromotionBanner();
            $promotion_banner = PromotionBanner::where('deleted_at',null)->where('status',1)->get()->toArray();
           // print_r($promotion_banner);die;
            foreach ($promotion_banner as $key => &$value) {
                if(!empty($value['banner_image']) && file_exists(base_path('images/').$value['banner_image'])){
                    $value['banner_image'] = url('images').'/'.$value['banner_image'];
                }else{
                     unset($promotion_banner[$key]);
                     $value['banner_image'] = '';
                 }

            }
           
            $success = ['category_list' => $arraySingle,'promotion_banners' => $promotion_banner];
            return $this->sendResponse($success, 'Category list data found.'); 
            
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
        }
    }
     
     
     public function fetchCategories(){
        $list = Category::withoutGlobalScope('ignore_web_series_category')->where('name','!=' , 'Advertisement')->where('status',1)->get();
       // print_r($list);die;
         if(!empty($list[0])){
             foreach($list as $live){
                 $success[] = array(
                'id' => $live->id,
                'name' => $live->name,
                'banner_image' => url('images').'/'.$live->banner_image,
             );
             }
             
             return $this->sendResponse($success, 'Category list data found.'); 
         }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
         } 
     }
     
     /**
     * function to edit user profile
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function editProfile(Request $request){
          $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'name' => 'required',
            'phone_number' => 'required',
           // 'country' => 'required',
           // 'state' => 'required',
           // 'city' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        if(!empty($request->profile_picture)){
         $destinationPath = base_path('images/profile_picture');
          $profile_picture = time().'.'.$request->profile_picture->getClientOriginalExtension();
         // print_r($profile_picture);die;
          $request->profile_picture->move($destinationPath, $profile_picture); 
        }else{
            $profile_picture = '';
        }
        
         $data = ['name' => $request->name, 'phone_number' => $request->phone_number, 'profile_picture' => $profile_picture, 'country' => $request->country, 'state' => $request->state, 'city' => $request->city, 'paypal_id' => $request->paypal_id];
         $id = $request->user_id;
         $res = User::saveUserPhone($id,$data);
         $success['user_id'] =  $id;
         return $this->sendResponse($success, 'Profile updated successfully.'); 
        
     }
     
     
     /**
     * function for processing payments
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function paymentProcess(Request $request){
        
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'subscription_id' => 'required',
            'currency' => 'required',
            //'amount' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $subscription_details = Subscription::where('id',$request->subscription_id)->first();
        $price = $subscription_details->price;
       // print_r($amount->price);die;
        $user = User::where('id', $request->user_id)->first();
        if(!empty($user->customer_id)){
            $customer_id = $user->customer_id;
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'Customer id not available for user.']);
        }
       // print_r(base_path());die; 
        require_once(base_path('/vendor/stripe/stripe-php/init.php'));
        Stripe\Stripe::setApiKey('sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3');
       
        $amount = $price;
        $amount *= 100;
        $amount = (int) $amount;
        $currency = $request->currency;
        $payment_intent = \Stripe\PaymentIntent::create([
            'customer' => $customer_id,
            'description' => 'Stripe Test Payment',
            'amount' => $amount,
            'currency' => $currency,
            'description' => 'Payment From User',
            'payment_method_types' => ['card'],
            'setup_future_usage' => 'off_session',
        ]);
        $intent = $payment_intent->client_secret;
        
        $success['client_secret'] =  $intent;
   
        return $this->sendResponse($success, 'Payment done successfully.');
    
    }
    
     /**
     * function for creating users on stripe payment gateway while registration
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     private function createCustomer($email){
        //   $validator = Validator::make($request->all(), [
        //     'description' => 'required',
        //     'email' => 'required',
        //   // 'payment_method' => 'required',
        // ]);
   
        // if($validator->fails()){
        //     return $this->sendError('Validation Error.', $validator->errors());       
        // }
       // print_r(base_path());die; 
        require_once(base_path('/vendor/stripe/stripe-php/init.php'));
        Stripe\Stripe::setApiKey('sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3');
        
        $stripe = new \Stripe\StripeClient('sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3');
        $customer = $stripe->customers->create([
            //'description' => $request->description,
            'email' => $email,
            //'payment_method' => $request->payment_method ,
        ]);
        //echo $customer;
        
        $success['customer'] =  $customer;
   
       // return $this->sendResponse($success, 'Customer created successfully.');
        return $customer;
     }
     
     /**
     * function for fetching customer id as per user id 
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function getCustomerID(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $res = User::where('id', $request->user_id)->first();
        if(!empty($res->customer_id)){
           $success['customer_id'] =  $res->customer_id;
   
          return $this->sendResponse($success, 'Customer id fetched successfully.'); 
        }else{
           return $this->sendError('Unauthorised.', ['error'=>'Customer id not found.']);   
        }
     }
     
     
     /**
     * function for fetching customer all payment method
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function paymentMethod(Request $request){
          $validator = Validator::make($request->all(), [
            'customer_id' => 'required',
            //'type' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        
        $input = $request->all();
       // print_r($input);die;
       require_once(base_path('/vendor/stripe/stripe-php/init.php'));
       $stripe = new \Stripe\StripeClient('sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3');
            $stripe->paymentMethods->all([
              'customer' => $request->customer_id,
              'type' => 'card',
            ]);
       // print_r($stripe);die;  
       $success = $stripe;
       return $this->sendResponse($success, 'Payment method fetched successfully.'); 
     }
     
      /**
     * function for fetching client secret key by customer id from stripe
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchClientSecret(Request $request){
           $validator = Validator::make($request->all(), [
            'source_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        require_once(base_path('/vendor/stripe/stripe-php/init.php'));
       $stripe = new \Stripe\StripeClient('sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3');
       $stripe->sources->retrieve(
              $request->source_id,
              []
            );
       $success = $stripe;
       return $this->sendResponse($success, 'Client secret key fetched successfully.');
     }
     
     
     public function getPaymentMethods(Request $request){
         $validator = Validator::make($request->all(), [
            'customer_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        
        $key = 'sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3';
        $customer = $request->customer_id;
        $type = 'card';
        $data = array(
              'customer' => $customer,
              'type' => $type
            );
        $postdata = http_build_query($data);    
        
        $curl = curl_init();
        $url = 'https://api.stripe.com/v1/payment_methods';
        $getUrl = $url."?".$postdata;
          curl_setopt_array($curl, array(
            CURLOPT_URL => $getUrl,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            // CURLOPT_POST => 1,
            // CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
              "Authorization: Bearer sk_test_51Hr4iOGRw0lHExl04VenL02NpmctQpxid9fcJ6LJzQpgdSo0ZNZk4VE0DwFndbaed8BYWPyguvmd8XCw0CCKnefH00aNCs2Nd3",
              "Cache-Control: no-cache",
            ),
          ));
          
          $response = curl_exec($curl);
          $err = curl_error($curl);
          curl_close($curl);
          
          if ($err) {
           // echo "cURL Error #:" . $err;
            return $this->sendError('Unauthorised.', ['error' => 'Payment method not found!!']);
          } else {
             // echo $response; 
            $success = json_decode($response);
            return $this->sendResponse($success, 'Payment method fetched successfully.');
          }
     }
     
     
    /**
     * function for fetching data for home screen
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchHomeScreenData(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
       
        $user_id = $request->user_id;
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
                     $playback = VideoPauseDetail::where('user_id', $request->user_id)->where('video_id', $live->id)->orderBy('id','desc')->first();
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

                    if(!empty($live->trailer_video)){
                         $trailer_video = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$live->trailer_video;
                     }else{
                         $trailer_video = '';
                     }
                      if(!empty($live->source)){
                         $source = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$live->source;
                     }else{
                         $source = '';
                     }
                    $new = array(
                        'id' => $live->id,
                        'user_id' => $live->user_id,
                        'title' => $live->title,
                        'source_ad' => url('videos').'/6.1.mp4',
                        'source' => $source,
                      //  'source_key' => $source_key,
                        'trailer_video' => $trailer_video,
                        'srt' => $srt,
                        'subtitle' => $live->subtitle,
                        'thumb' => url('images').'/'.$live->thumb,
                        'category' => $live->category,
                        'total_video_count' => $count,
                        'playback_time' => $playback_time,
                        'banner_image' => isset($live->banner_image)?url('images').'/'.$live->banner_image:'',
                    );
                 
                    $watchlistdetails = WatchList::where('video_id',$live->id)->where('user_id',$request->user_id)->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    $ratingdetails = RateVideo::where('video_id',$live->id)->where('user_id',$request->user_id)->first();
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
                        $userlastrating = RateVideo::where('video_id',$live->id)->where('user_id',$request->user_id)->orderBy('id','desc')->first();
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
             
            // if(!empty($new)){
            //     $newvideos = $new;
            // }else{
            //     $newvideos = [];
            // }
           
        }
        

          $original = Original::where('status','1')->orderBy('id','desc')->limit(10)->get()->toArray();
        foreach($original as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',$request->user_id)->where('type','original')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
            
             $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$request->user_id)->first();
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
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$request->user_id)->orderBy('id','desc')->first();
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

         $webseriesss = Video::where('category','Web Series')->orderBy('id','desc')->limit(10)->get()->toArray();
         foreach($webseriesss as $val){
            $data = $val;
             $watchlistdetails = WatchList::where('video_id',$val['id'])->where('user_id',"72")->where('type','webseries')->first();
                    if(!empty($watchlistdetails)){
                        $is_watch_later = true;
                    }else{
                         $is_watch_later = false;
                    }
                    
              $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',"72")->first();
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
                        $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',"72")->orderBy('id','desc')->first();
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

       // $promotion_banner = PromotionBanner::getPromotionBanner();
        $promotion_banner = PromotionBanner::where('deleted_at',null)->where('status',1)->get()->toArray();
        foreach ($promotion_banner as $key => &$value) {
            if(!empty($value['banner_image']) && file_exists(base_path('images/').$value['banner_image'])){
                $value['banner_image'] = url('images').'/'.$value['banner_image'];
            }else{
                unset($promotion_banner[$key]);
                $value['banner_image'] = '';
            }
        }
        $latest_videos = $this->trendingCategories($request->user_id);


        $success = ['new_release' => $latest_videos,'category_list' => $new_array, 'originals' => $originals, 'web_series' => $webseries, 'promotion_banners' => $promotion_banner];
        return $this->sendResponse($success, 'Home Screen data fetched successfully.');
   
    }

    public function trendingCategories($user_id){
         $latestvideos = Video::orderBy('created_at','desc')->limit(1)->first();
         $latestoriginalvideos = Original::orderBy('created_at','desc')->limit(1)->first();
         if(strtotime($latestvideos->created_at) > strtotime($latestoriginalvideos->created_at)){
             $latest = $latestvideos;
         }else{
             $latest = $latestoriginalvideos;
         }
         $latest_category = $latest->category;
         $categories = Category::where('name',$latest->category)->first();
        //   foreach($categories as $val){
            if(!empty($categories->banner_image)){
                $banner_image = url('images').'/'.$categories->banner_image;
            }else{
                $banner_image = null;
            }
            $data = array(
                'id' => $categories->id,
                'name' => $categories->name,
                'banner_image' => url('images').'/'.$categories->banner_image,
                'source_ad' => url('videos').'/6.1.mp4',
            );
            
            $query = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')->where('videos.category', $categories->name)->where('videos.admin_approved', "1")->orderBy('videos.created_at','desc');
            if($categories->name == 'Web Series'){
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
                     
                     if(!empty($live->trailer_video)){
                         $trailer_video = url('videos').'/'.$live->trailer_video;
                     }else{
                         $trailer_video = '';
                     }
                      if(!empty($live->source_key)){
                         $source_key = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$live->source_key;
                     }else{
                         $source_key = '';
                     }
                    $new = array(
                        'id' => $live->id,
                        'user_id' => $live->user_id,
                        'title' => $live->title,
                        'source_ad' => url('videos').'/6.1.mp4',
                        'source' => $source_key,
                        //'source_key' => $source_key,
                        'trailer_video' => $trailer_video,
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
                $new_array = array_merge($data, ['video_list' => $success]);
                
            }
              
        return $new_array;
    }
     
     private function demodemo($videos,$user_id){
         foreach($videos as $key => &$val){
            // print_r($watch);die;
            $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->first();
              if(!empty($ratingdetails)){
                 $is_rated = true;
             }else{
                  $is_rated = false;
             }
               
               $watchlist = WatchList::where('video_id',$val['id'])->where('user_id',$user_id)->first();
              // print_r($watchlist->id);die;
               if(!empty($watchlist->id)){
                      $watch = 1;
               }else{
                   $watch = 2;
               }
               
                 $totalrating = RateVideo::where('video_id',$val['id'])->sum('rating');
                $userratingdetails = RateVideo::where('video_id',$val['id'])->get();
                $totalusersrated = count($userratingdetails);
                if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                $avgrate = $totalrating/$totalusersrated;
                }
                $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$user_id)->orderBy('id','desc')->first();
                if(!empty($userlastrating)){
                $userlastratingss = $userlastrating->rating;
                }else{
                    $userlastratingss = 0;
                }
                
                $playback = VideoPauseDetail::where('user_id', $user_id)->where('video_id', $val['id'])->orderBy('id','desc')->first();
                 if(empty($playback)){
                     $playback_time = "00:00:00";
                 }else{
                     $playback_time = $playback->playback_time;
                 }
               
             $newvideos[] = array(
                    'id'=> $val['id'],
                    'user_id'=> $val['user_id'],
                    'title'=> $val['title'],
                    'source'=> $val['source'],
                    'srt'=> $val['srt'],
                    'subtitle'=> $val['subtitle'],
                    'thumb'=> $val['thumb'],
                    'category'=> $val['category'],
                    'duration'=> $val['duration'],
                    'uploaded_by'=> $val['uploaded_by'],
                    'admin_approved'=> $val['admin_approved'],
                    'status'=> $val['status'],
                    'tags'=> $val['tags'],
                    'watch_list' => $watch,
                    'is_rated' => $is_rated,
                    'avg_rate' => $avgrate,
                    'user_rating' => $userlastratingss,
                    'playback_time' => $playback_time,
                    'total_user_rated' => $totalusersrated,
                );
               
        }
       // print_r($newvideos);die;
         if(!empty($newvideos)){
                $newvideos = $newvideos;
            }else{
                $newvideos = [];
            }
        return $newvideos;   
     }
     
      /**
     * function for saving user query
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function captureUserQuery(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'query' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $input = $request->all();
        $res = UserQuery::create($input);
        $success['query_id'] = $res->id;
         return $this->sendResponse($success, 'User query captured successfully.');
     }
     
     /**
     * function for getting query details by user id
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function getUserQueryDetails(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $res = UserQuery::where('user_id',$request->user_id)->get()->toArray();
        if(!empty($res)){
            foreach($res as $val){
            $data[] = array(
                  'query' => $val['query'],
                  'response' => $val['response']
                );
            }
         $success = $data;
         return $this->sendResponse($success, 'User query found successfully.');  
        }else{
           return $this->sendError('Unauthorised.', ['error' => 'No query found!!']);  
        }
     }
     
     /**
     * function for getting master subscription plan details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchSubscriptionDetails(){
         $res = User::fetchSubscriptionDetails();
         $success = $res;
          return $this->sendResponse($success, 'Subscription plans found successfully.');
         
     }
     
     /**
     * function for verification of payment status from stripe payment gateway and update database
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function verifySubscription(Request $request){
          $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'subscription_id' => 'required',
            'payment_method_id' => 'required',
            'secret_client_id' => 'required',
            'status' => 'required',
            'payment_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        if($request->status == "Succeeded"){
        $subscription = Subscription::where('id',$request->subscription_id)->first();
        if(empty($subscription)){
            return $this->sendError('Unauthorised.', ['error' => 'Subscription id not valid!!']); 
        }else{
            date_default_timezone_set('America/Los_Angeles');
            $data = array(
                  'user_id' => $request->user_id,
                  'subscription_time' => date("H:i:s"),
                  'subscription_date' => date('Y-m-d'),
                  'subscription_status' => $request->status,
                  'subscription_amount' => $subscription->price,
                  'subscription_type' => $subscription->plan,
                  'subscription_id' => $request->subscription_id,
                  'payment_method_id' => $request->payment_method_id,
                  'secret_client_id' => $request->secret_client_id,
                  'payment_id' => $request->payment_id,
                );
                
           // $subdetails = UserSubscription::where('user_id',$request->user_id)->first();    
            $res = UserSubscription::create($data);
            $success['id'] = $res->id;
            $success['user_id'] = $res->user_id;
            $success['subscription_time'] = $res->subscription_time;
            $success['subscription_date'] = $res->subscription_date;
            $success['subscription_status'] = $res->subscription_status;
            $success['subsctiption_amount'] = $res->subscription_amount;
            $success ['subscription_type'] = $res->subscription_type;
             return $this->sendResponse($success, 'Subscription plans alloted to user successfully.');
        }
       
     }else{
          date_default_timezone_set('America/Los_Angeles');
            $data = array(
                  'user_id' => $request->user_id,
                  'subscription_time' => date("H:i:s"),
                  'subscription_date' => date('Y-m-d'),
                  'subscription_status' => $request->status,
                  'subscription_amount' => $subscription->price,
                  'subscription_type' => $subscription->plan,
                  'subscription_id' => $request->subscription_id,
                  'payment_method_id' => $request->payment_method_id,
                  'secret_client_id' => $request->secret_client_id,
                  'payment_id' => $request->payment_id,
                );
                
           // $subdetails = UserSubscription::where('user_id',$request->user_id)->first();    
            $res = UserSubscription::create($data);
            $success['id'] = $res->id;
            $success['user_id'] = $res->user_id;
            $success['subscription_time'] = $res->subscription_time;
            $success['subscription_date'] = $res->subscription_date;
            $success['subscription_status'] = $res->subscription_status;
            $success['subsctiption_amount'] = $res->subscription_amount;
            $success ['subscription_type'] = $res->subscription_type;
        return $this->sendError('Unauthorised.', ['error' => 'Transaction not successfull!!']);  
     }
  }
  
  
      /**
     * function for search hint api
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     
     public function searchHint(Request $request){
         $validator = Validator::make($request->all(), [
            'search' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $search = $request->search;
        $where = array(
            'admin_approved' => 1,
            'status' => '1'
        );
        $list = Video::where($where)->whereRaw('(subtitle LIKE "%' . $search . '%" OR title LIKE "%' . $search . '%")')->groupBy('title')->orderBy('id','desc')->limit(15)->get();
         if(!empty($list[0])){
             foreach($list as $live){
                 $data[] = array(
                'title' => $live->title,
                'subtitle' => $live->subtitle,
             );
             }  
               $titles = array_unique($data, SORT_REGULAR);
               $success = $titles;
               return $this->sendResponse($success, 'Video list data found.'); 
         }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
         }
        
     }        
  
  
     /**
     * function for search result api
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     
     public function searchResult(Request $request){
         $validator = Validator::make($request->all(), [
            'search' => 'required',
            'index' => 'required',
            'offset' => 'required',
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
         $search = $request->search;
         $index = $request->index;   //this is offset being passed from front end
         $offset = $request->offset; //this is limit being passed from front end
       // print_r($cat);die;
        $where = array(
             'admin_approved' => 1,
             'videos.status' => 1,
            'categories.status' => 1
        );
         
        //  $list = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')->where($where)->where('subtitle', 'like', '%' . $search . '%')->orWhere('title', 'like', '%' . $search . '%')->offset($index)->limit($offset)->get();
            $list = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')
            ->where($where)
            ->whereRaw('(subtitle LIKE "%' . $search . '%" OR title LIKE "%' . $search . '%")')->groupBy('title','season')->orderBy('created_at','desc')
            ->offset($index)->limit($offset)->get();
           if(!empty($list[0])){
             foreach($list as $live){
             $playback = VideoPauseDetail::where('user_id', $request->user_id)->where('video_id', $live->id)->orderBy('id','desc')->first();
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

                  if(!empty($live->trailer_video)){
                         $trailer_video = url('videos').'/'.$live->trailer_video;
                     }else{
                         $trailer_video = '';
                     }

                 $new = array(
                'id' => $live->id,
                'user_id' => $live->user_id,
                'title' => $live->title,
                'season' => $live->season,
                'source_ad' => url('videos').'/6.1.mp4',
                'source' => url('videos').'/'.$live->source,
                'trailer_video' => $trailer_video,
                'srt' => $srt,
                'subtitle' => $live->subtitle,
                'thumb' => url('images').'/'.$live->thumb,
                'category' => $live->category,
                'playback_time' => $playback_time,
                'banner_image' => isset($live->banner_image)?url('images').'/'.$live->banner_image:'',
             );
              $watchlistdetails = WatchList::where('video_id',$live->id)->where('user_id',$request->user_id)->first();
            if(!empty($watchlistdetails)){
                $is_watch_later = true;
            }else{
                 $is_watch_later = false;
            }
            
             $ratingdetails = RateVideo::where('video_id',$live->id)->where('user_id',$request->user_id)->first();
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
                $userlastrating = RateVideo::where('video_id',$live->id)->where('user_id',$request->user_id)->orderBy('id','desc')->first();
                $success[] = array_merge($new, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating->rating, 'total_user_rated' => $totalusersrated));
            }else{
                // $is_rated = false;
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
            
           // $success[] = array_merge($new, array('is_watch_later' => $is_watch_later, 'is_rated' => $is_rated));
             }  
               return $this->sendResponse($success, 'Video list data found.'); 
         }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
         }
        
        
         
     }
     
     
     /**
     * function for save and edit/update user bank details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function userBankDetails(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'account_number' => 'required',
            'account_holder_name' => 'required',
            'ifsc_code' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $res = BankDetail::where('user_id',$request->user_id)->first();
        if(empty($res)){
           // print_r('empty');die;
           $input = $request->all();
           $datas = BankDetail::create($input);
           
           $success['user_id'] = $datas->user_id;
               return $this->sendResponse($success, 'User bank details captured successfully.'); 
        }else{
        //print_r($res);die;
          $id = $request->user_id;
          $data = array(
                'account_number' => $request->account_number,
                'account_holder_name' => $request->account_holder_name,
                'ifsc_code' => $request->ifsc_code
              );
              
           $details = BankDetail::where('user_id', '=', $id)->update($data); 
            $success['user_id']  = $id;
               return $this->sendResponse($success, 'User bank details updated successfully.'); 
        }
     }
     
      /**
     * function for fetching user bank details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchUserAccount(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $details = BankDetail::where('user_id',$request->user_id)->first();
        if(empty($details)){
             return $this->sendError('Unauthorised.', ['error'=>'No data found.']);  
        }else{
          $success['user_id'] = $details->user_id;    
          $success['account_number'] = $details->account_number;    
          $success['account_holder_name'] = $details->account_holder_name;    
          $success['ifsc_code'] = $details->ifsc_code;  
           return $this->sendResponse($success, 'User bank details found successfully.'); 
            
        }
     }
     
     /**
     * function for fetching user bank details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function userFcmToken(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'fcm_token' => 'required',
            'device_type' => 'in:android,ios'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        
        // $data = ['fcm_token' => $request->fcm_token, 'device_type' => $request->device_type];
        $data = [
            'user_id'      => $request->user_id,
            'device_token' => $request->fcm_token,
            'device_type'  => $request->device_type,
            'created_at'   => date('Y-m-d H:i:s')
        ];
        Device::insert($data);
        // $details = User::where('id', '=', $id)->update($data); 
        $success['user_id']  = $request->user_id;
        return $this->sendResponse($success, 'User fcm token details updated successfully.');  
     }
     
     /**
     * function for applying promo code discount while taking subscription
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function applyPromoCode(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'promo_code' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
       $promocode = $request->promo_code;
       $promodetails = PromoCode::where('promo_code_name',$promocode)->first();
       if(empty($promodetails)){
          // print_r("empty");die;
           return $this->sendError('Unauthorised.', ['error'=>'Promo code does not exist.']);  
       }else{
          // print_r($promodetails->discount);die; 
           $discount = $promodetails->discount;
           $subdetails = Subscription::all();
          // print_r($subdetails);die;
          foreach($subdetails as $val){
              $discounted_total = $val->price - ($val->price * ($discount/100)); 
              $data[] = array(
                   'id' => $val->id,
                   'name' => $val->name,
                   'plan' => $val->plan,
                   'price' => $discounted_total,
                   'currency' => $val->currency
                  );
          }
          
          $success  = $data;
        return $this->sendResponse($success, 'Subscription details after discount fetched successfully.'); 
       }
      
     }
     
     /**
     * function for sending push notification
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function pushNotification(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'title' => 'required',
            'message' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        
          $url = 'https://fcm.googleapis.com/fcm/send';
        
         $api_key = 'AAAA0btHNQU:APA91bEWnWrZ9FfoqbfDzpipLjhqDvKtv0Nx3PTUc203-fPdJ42eKjy4W8h5lXDGtsi9E6OuSS7s2k3ejoJiuo7Gctd2rpqH1QlDsuwKpWvem9-YJlOJv_1AV79XYS7VYzuCNxpIvJ4F';
                        
           $tokendetails = User::where('id',$request->user_id)->first();
           if(empty($tokendetails)){
                return $this->sendError('Unauthorised.', ['error'=>'No fcm token found for this user id.']); 
           }else{
         
         $userfcm = $tokendetails->fcm_token;
        // print_r($userfcm);die;
            $fields = array(
                 'to' => $userfcm,
                 'data' => array(
                     "body" => $request->message,
                     "title"=> $request->title,
                     "content_available" => 1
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
            return $result; 
     }
     } 
     
     
      /**
     * function for sending push notification for ios
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function pushNotificationIOS(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'title' => 'required',
            'message' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
         $url = 'https://fcm.googleapis.com/fcm/send';
        
         $api_key = 'AAAA0btHNQU:APA91bEWnWrZ9FfoqbfDzpipLjhqDvKtv0Nx3PTUc203-fPdJ42eKjy4W8h5lXDGtsi9E6OuSS7s2k3ejoJiuo7Gctd2rpqH1QlDsuwKpWvem9-YJlOJv_1AV79XYS7VYzuCNxpIvJ4F';
                        
            // $tokendetails = User::where('id',$request->user_id)->first();
            $tokendetails = Device::getDevicesByUserId($request->user_id);

           if(empty($tokendetails)){
                return $this->sendError('Unauthorised.', ['error'=>'No fcm token found for this user id.']); 
           }else{
         
            $userfcm = [];
            foreach ($tokendetails as $key => $value) {
                $userfcm[] = $value['device_token'];
            }
            // $userfcm = implode(',',$userfcm);
            
            $title = $request->title;
            $body = $request->message;
           // $notification = array('title' =>$title , 'text' => $body, 'sound' => 'default', 'badge' => '1');
           // $arrayToSend = array('to' => $userfcm, 'notification' => $notification,'priority'=>'high');
            
           $notification = [
            'title' => $title,
            'body'  => $body,
            'image' => 'https://www.penang-traveltips.com/0-pics/2018/matta-fair-balkans-1.jpg',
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
            }
            curl_close($ch);
            return $response;
         
           }
        
        
     }    
     
      
      /**
     * function for sending video to user watch later list
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function watchList(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'video_id' => 'required',
            'value' => 'required',
            'type' => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        
        if($request->value == "add"){
            $check = WatchList::where('user_id',$request->user_id)->where('video_id',$request->video_id)->first();
            if(!empty($check)){
                return $this->sendError('Unauthorised.', ['error'=>'Video already in user watch list.']);  
            }else{
                $input = $request->all();
                $res = WatchList::create($input);
                $success['data'] =  $res;
                return $this->sendResponse($success, 'Video added to watch list successfully.'); 
                
            }
        
     }else{
        $res = WatchList::where('user_id', '=', $request->user_id)->where('video_id','=', $request->video_id)->where('type','=', $request->type)->delete();  
         $success['data'] =  $res;
         return $this->sendResponse($success, 'Video deleted from watch list successfully.'); 
     }
     
     } 
     
     
      
      /**
     * function for fetching user watch later video list
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchWatchList(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $watchlater = WatchList::where('user_id',$request->user_id)->get()->toArray();
       // print_r($watchlater);die;
        if(!empty($watchlater)){
            foreach($watchlater as $val){
                $videoid = $val['video_id'];
                $videodata[] = Video::where('id',$videoid)->get()->toArray();
            }
           // print_r($videodata);die;
           
            $arraySingle = call_user_func_array('array_merge', $videodata);
             foreach($arraySingle as $value){
                $totalrating = RateVideo::where('video_id',$value['id'])->sum('rating');
                $userratingdetails = RateVideo::where('video_id',$value['id'])->get();
                $totalusersrated = count($userratingdetails);
                //print_r($totalusersrated);die;
                if($totalusersrated == 0){
                    $is_rated = false;
                    if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                $avgrate = $totalrating/$totalusersrated;
                }
                }else{
                    $is_rated = true;
                if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                $avgrate = $totalrating/$totalusersrated;
                }
                }
                $userlastrating = RateVideo::where('video_id',$value['id'])->where('user_id',$request->user_id)->orderBy('id','desc')->first();
               // print_r($userlastrating);die;
                if(empty($userlastrating)){
                   $userlastratingss = 0;
                }else{
                $userlastratingss = $userlastrating->rating;
                }
                
                if(!empty($value['srt'])){
                    $srt = url('subtitle').'/'.$value['srt'];
                }else{
                    $srt = '';
                }
                
                $playback = VideoPauseDetail::where('user_id', $request->user_id)->where('video_id', $value['id'])->orderBy('id','desc')->first();
                 if(empty($playback)){
                     $playback_time = "00:00:00";
                 }else{
                     $playback_time = $playback->playback_time;
                 }
                  if(!empty($value['source'])){
                         $source = 'https://d3ogz6xbro5l3w.cloudfront.net/'.$value['source'];
                     }else{
                         $source = '';
                     }
                 $data[] = array(
                        'id' => $value['id'],
                        'user_id' => $value['user_id'],
                        'title' => $value['title'],
                       // 'source' => url('videos').'/'.$value['source'],
                        'source' => $source,
                        'srt' => $srt,
                        'subtitle' => $value['subtitle'],
                        'thumb' => url('images').'/'.$value['thumb'],
                        'category' => $value['category'],
                        'is_rated' => $is_rated,
                        'avg_rate' => $avgrate,
                        'user_rating' => $userlastratingss,
                        'playback_time' => $playback_time,
                        'total_user_rated' => $totalusersrated
                     );
             }
            //print_r($data);die;
            $success =  $data;
   
          return $this->sendResponse($success, 'Watch list video fetched successfully.'); 
         
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']);    
        }
        
        
     }   
     
     
      /**
     * function for fetching user uploaded video details
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchUserUploadedVideoDetails(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $videos = Video::where('user_id',$request->user_id)->get()->toArray();
        $totalvideos = count($videos);
        $approvedvideos = Video::where('user_id',$request->user_id)->where('admin_approved','1')->get()->toArray();
        $totalapprovedvideos = count($approvedvideos);
        if(!empty($videos)){
        $success['totalvideos'] = $totalvideos;
        $success['totalapprovedvideos'] = $totalapprovedvideos;
        $success['earning'] = '0';
        
        return $this->sendResponse($success, 'User video details fetched successfully.'); 
        }else{
          return $this->sendError('Unauthorised.', ['error'=>'No data found for this user.']);     
        }
        
     }   
     
     
     
       /**
     * function for fetching user uploaded video list
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function fetchUserVideoDetails(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
         $videos = Video::where('user_id',$request->user_id)->orderBy('created_at','desc')->get()->toArray();
        // print_r($videos);die;
          if(!empty($videos)){
              foreach($videos as $val){
            $ratingdetails = RateVideo::where('video_id',$val['id'])->where('user_id',$request->user_id)->first();
           // print_r($ratingdetails);die;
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
                $userlastrating = RateVideo::where('video_id',$val['id'])->where('user_id',$request->user_id)->orderBy('id','desc')->first();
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
                        'source'=> url('videos').'/'.$val['source'],
                        'subtitle'=> $val['subtitle'],
                        'thumb'=> url('images').'/'.$val['thumb'],
                        'category'=> $val['category'],
                        'admin_approved'=> $val['admin_approved'],
                        'status'=> $val['status'],
                      );
                     
                $new[] = array_merge($data, array('earning' => '0', 'is_rated' => $is_rated, 'avg_rate' => $avgrate, 'user_rating' => $userlastrating, 'total_user_rated' => $totalusersrated));      
              }
            $success = $new;
           
            
            return $this->sendResponse($success, 'User video details fetched successfully.'); 
            }else{
              return $this->sendError('Unauthorised.', ['error'=>'No data found for this user.']);     
            }
        
     } 
     
     
     /**
     * function to rate and review on demand videos by user
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function rateVideos(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'video_id' => 'required',
            'rating' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $check_rating = RateVideo::where('user_id', $request->user_id)->where('video_id', $request->video_id)->first();
       // print_r($check_rating);die;
        if(empty($check_rating)){
            $input = $request->all();
            $res = RateVideo::create($input);
            if($res){
                $success = $res;
                 return $this->sendResponse($success, 'User video rating submitted successfully.'); 
            }else{
                return $this->sendError('Unauthorised.', ['error'=>'Something wrong.']); 
            }
        }else{
           $data = ['rating' => $request->rating];
            $details = RateVideo::where('user_id', $request->user_id)->where('video_id', $request->video_id)->update($data); 
           if($details){
                $check_rating1 = RateVideo::where('user_id', $request->user_id)->where('video_id', $request->video_id)->first();
                $success = $check_rating1;
                 return $this->sendResponse($success, 'User video rating updated successfully.'); 
            }else{
                return $this->sendError('Unauthorised.', ['error'=>'Something wrong.']); 
            }
        }
       
     }
     
    /**
     * function updating logout status of user
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function logout(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }  
        $id = $request->user_id;
        $data = ['login_status' => '0'];
        $res = User::where('id',$id)->update($data);
        if($res){
            $success = $res;
             return $this->sendResponse($success, 'User logout successfully.'); 
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'Something wrong.']); 
        }
        
     }
     
     /**
     * function for capturing playback time of videos
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
     public function capturePlaybackTime(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'video_id' => 'required',
            'playback_time' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $insert = $request->all();
        //print_r($insert);die;
        $res = VideoPauseDetail::create($insert);
        if($res){
            $success = $res;
             return $this->sendResponse($success, 'Video playback time captured successfully.'); 
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'Something wrong.']); 
        } 
     }
     
     /**
     * function for fetching user notification
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function notification(Request $request){
          $validator = Validator::make($request->all(), [
            'user_id' => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $res = Notification::where('user_id', $request->user_id)->orderBy('created_at','desc')->get()->toArray();
        foreach ($res as $key => &$value) {
            if($value['reference_module'] == 'videos'){
                $video_data = Video::select('title as video_title','source','thumb')->where('id',$value['reference_id'])->first()->toArray();
                if(!empty($video_data)){
                    $video_data['thumb'] = url('images').'/'.$video_data['thumb'];
                    $video_data['source'] = url('videos').'/'.$video_data['source'];
                }else{
                    $video_data['thumb']  = '';
                    $video_data['source'] = '';
                }
                $value = array_merge($value,$video_data);
            }
            
        }
        if($res){
            $success = $res;
             return $this->sendResponse($success, 'Notification fetched successfully.'); 
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']); 
        } 
    }
    
    public function contentDetail(Request $request){
        $validator = Validator::make($request->all(), [
            'user_id'  => 'required',
            'video_id' => 'required|integer'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }

        $success = [];
        
        $video_detail = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')->where('videos.id', $request->video_id)->where('admin_approved', "1")->where('videos.status', "1")->orderBy('created_at')->first();

        if(!empty($video_detail)){
            $success['content_detail'] = [];
            $video_detail->thumb    = isset($video_detail->thumb) ? url('images').'/'.$video_detail->thumb : '';
            $video_detail->source   = isset($video_detail->source) ? url('videos').'/'.$video_detail->source : '';
            $video_detail->srt      = isset($video_detail->srt) ? url('subtitle').'/'.$video_detail->srt : '';
            $video_detail->banner_image = isset($video_detail->banner_image) ? url('images').'/'.$video_detail->banner_image:'';
            
            $watchlistdetails = WatchList::where('video_id',$video_detail->id)->where('user_id',$request->user_id)->first();

            if(!empty($watchlistdetails)){
                $video_detail->is_watch_later = true;
            }else{
                 $video_detail->is_watch_later = false;
            }

            $ratingdetails = RateVideo::where('video_id',$video_detail->id)->where('user_id',$request->user_id)->first();
            if(!empty($ratingdetails)){
                $is_rated = true;
                $totalrating = RateVideo::where('video_id',$video_detail->id)->sum('rating');
                $userratingdetails = RateVideo::where('video_id',$video_detail->id)->get();
                $totalusersrated = count($userratingdetails);
                if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                    $avgrate = $totalrating/$totalusersrated;
                }
                $userlastrating = RateVideo::where('video_id',$video_detail->id)->where('user_id',$request->user_id)->orderBy('id','desc')->first();

                $video_detail->is_rated    = $is_rated;
                $video_detail->avg_rate    = $avgrate;
                $video_detail->user_rating = isset($userlastrating->rating)?$userlastrating->rating:0;
                $video_detail->total_user_rated = $totalusersrated;
                
            }else{
                $is_rated = false;
                $totalrating = RateVideo::where('video_id',$video_detail->id)->sum('rating');
                $userratingdetails = RateVideo::where('video_id',$video_detail->id)->get();
                $totalusersrated = count($userratingdetails);
                if($totalusersrated == 0){
                    $avgrate = 0;
                }else{
                    $avgrate = $totalrating/$totalusersrated;
                }
                $userlastrating = 0;

                $video_detail->is_rated    = $is_rated;
                $video_detail->avg_rate    = $avgrate;
                $video_detail->user_rating = $userlastrating;
                $video_detail->total_user_rated = $totalusersrated;
            }

            $success['content_detail']['content_info'] = $video_detail;

            if($video_detail->category == 'Web Series'){

                $seasons = Video::select('videos.*','categories.banner_image')->join('categories','videos.category','=','categories.name')->where('videos.title', $video_detail->title)->where('admin_approved', "1")->where('videos.status', "1")->groupBy('season')->orderBy('created_at')->get();

                foreach ($seasons as $key => &$value) {

                    $episodes = Video::select('id','title','season','episode','episode_name','episode_description','source','subtitle','srt','thumb','category','duration','release_date')->where('videos.title', $value->title)->where('videos.season', $value->season)->where('admin_approved', "1")->where('videos.status', "1")->orderBy('created_at')->get();

                    if(!empty($episodes)){
                        $watchlistdetails = WatchList::where('video_id',$value->id)->where('user_id',$request->user_id)->first();

                        if(!empty($watchlistdetails)){
                            $value->is_watch_later = true;
                        }else{
                             $value->is_watch_later = false;
                        }
                        
                        if(!empty($value)){
                            $value->thumb = url('images').'/'.$value->thumb;
                            $value->banner_image = isset($value->banner_image)?url('images').'/'.$value->banner_image:'';
                        }
                        
                        $ratingdetails = RateVideo::where('video_id',$value->id)->where('user_id',$request->user_id)->first();
                        if(!empty($ratingdetails)){
                            $is_rated = true;
                            $totalrating = RateVideo::where('video_id',$value->id)->sum('rating');
                            $userratingdetails = RateVideo::where('video_id',$value->id)->get();
                            $totalusersrated = count($userratingdetails);
                            if($totalusersrated == 0){
                                $avgrate = 0;
                            }else{
                                $avgrate = $totalrating/$totalusersrated;
                            }
                            $userlastrating = RateVideo::where('video_id',$value->id)->where('user_id',$request->user_id)->orderBy('id','desc')->first();

                            $value->is_rated    = $is_rated;
                            $value->avg_rate    = $avgrate;
                            $value->user_rating = isset($userlastrating->rating)?$userlastrating->rating:0;
                            $value->total_user_rated = $totalusersrated;
                            
                        }else{
                            $is_rated = false;
                            $totalrating = RateVideo::where('video_id',$value->id)->sum('rating');
                            $userratingdetails = RateVideo::where('video_id',$value->id)->get();
                            $totalusersrated = count($userratingdetails);
                            if($totalusersrated == 0){
                                $avgrate = 0;
                            }else{
                                $avgrate = $totalrating/$totalusersrated;
                            }
                            $userlastrating = 0;

                            $value->is_rated    = $is_rated;
                            $value->avg_rate    = $avgrate;
                            $value->user_rating = $userlastrating;
                            $value->total_user_rated = $totalusersrated;
                        }

                        foreach ($episodes as $k => &$episode) {

                            $playback = VideoPauseDetail::where('user_id', $request->user_id)->where('video_id', $episode->id)->orderBy('id','desc')->first();

                            if(empty($playback)){
                                $episode->playback_time = "00:00:00";
                            }else{
                                $episode->playback_time = $playback->playback_time;
                            }

                            $episode->srt    = isset($episode->srt)?url('subtitle').'/'.$episode->srt:'';
                            $episode->source = isset($episode->source)?url('videos').'/'.$episode->source:'';
                            $episode->thumb  = isset($episode->thumb)? url('images').'/'.$episode->thumb:'';

                        }

                        $value->episodes = $episodes;

                    }
                }
            }
            else{
                $seasons = [];
            }
            $success['content_detail']['webseries_detail']['seasons'] = $seasons;
        }

        if($success){
             return $this->sendResponse($success, 'Content detail fetched successfully.'); 
        }else{
            return $this->sendError('Unauthorised.', ['error'=>'No data found.']); 
        } 
    }

    public function pushNotificationDemo(Request $request){
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'message' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $url = 'https://fcm.googleapis.com/fcm/send';
        
         $api_key = 'AAAA0btHNQU:APA91bEWnWrZ9FfoqbfDzpipLjhqDvKtv0Nx3PTUc203-fPdJ42eKjy4W8h5lXDGtsi9E6OuSS7s2k3ejoJiuo7Gctd2rpqH1QlDsuwKpWvem9-YJlOJv_1AV79XYS7VYzuCNxpIvJ4F';
                        
            $tokendetails = Device::all();
           // print_r($tokendetails);die;

           if(empty($tokendetails)){
                return $this->sendError('Unauthorised.', ['error'=>'No fcm token found.']); 
           }else{
         
            $userfcm = [];
            foreach ($tokendetails as $key => $value) {
                $userfcm[] = $value['device_token'];
            }
           // print_r($userfcm);die;
            $title = $request->title;
            $body = $request->message;
           
           $notification = [
            'title' => $title,
            'body'  => $body,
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
            }
            curl_close($ch);
            print_r($response);die;
         
           }
    }


     public function trailerVideos(Request $request){
        $where = ['seen' => '0'];
        $details = Video::where($where)->whereNotNull('trailer_video')->inRandomOrder()->limit(1)->get();
       // print_r($details);die;
        if($details){
            foreach($details as $val){
                 if(!empty($val->srt)){
                         $srt = url('subtitle').'/'.$val->srt;
                     }else{
                         $srt = '';
                     }
                $data[] = array(
                        'id' => $val->id,
                        'user_id' => $val->user_id,
                        'title' => $val->title,
                        'trailer_video' => url('videos').'/'.$val->trailer_video,
                        'source' => url('videos').'/'.$val->source,
                        'srt' => $srt,
                        'subtitle' => $val->subtitle,
                        'thumb' => url('images').'/'.$val->thumb,
                        'category' => $val->category
                    );
            }
            $success = $data;
             return $this->sendResponse($success, 'Trailer video details fetched successfully.');
        }else{
             return $this->sendError('Unauthorised.', ['error'=>'No trailer video data found.']); 
        }
        
    }
    
    
    public function trailerVideosSeen(Request $request){
        $validator = Validator::make($request->all(), [
            'video_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $data = ['seen' => '1'];
        $res = Video::where('id', $request->video_id)->update($data);
        $success = $res;
        return $this->sendResponse($success, 'Trailer video seen successfully.');
    }

    public function deleteNotification(Request $request){
        $validator = Validator::make($request->all(), [
            'notification_id' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        $res = Notification::where('id', $request->notification_id)->delete();
         $success = $res;
        return $this->sendResponse($success, 'Notification deleted successfully.');
    }


     public function doAwsUpload(Request $request){
         
         $validator = Validator::make($request->all(), [
            'source' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
          $provider = CredentialProvider::env();
          $credentials = array (
                             'version' => 'latest',
                             'region' => 'us-west-2',
                             'credentials' =>$provider
                             );

         $s3 = new S3Client($credentials);
       //  print_r($s3);die;
       
            $file = $request->file('source');
            $name = time() . $file->getClientOriginalName();
            $filePath =  $name;
            $disk = Storage::disk('s3');
            $disk->put($filePath, fopen($file, 'r+'));
            $disk->setVisibility($filePath, 'public');

            $url = $disk->url($filePath);
            $success = $url;
            return $this->sendResponse($success, 'Video upload successfully on cloud.');
             
     }  
     
     
     public function userAnalyticsData(Request $request){
         $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'video_id' => 'required',
            'video_category' => 'required',
            'video_start_date' => 'required',
            'video_start_time' => 'required',
            'video_end_time' => 'required',
            'total_watched_duration' => 'required',
            'from_country' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $input = $request->all();
        $res = UserVideoAnalytic::create($input);
        $success = $res;
        return $this->sendResponse($success, 'User analytics data captured successfully.');
     }
     
     public function videoById(Request $request){
         $validator = Validator::make($request->all(), [
            'video_id' => 'required',
            'video_category' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        } 
        
        if($request->video_category == "OnDemand"){
            $details = LiveVideo::where('id',$request->video_id)->first();
            if(!empty($details->srt)){
                 $srt = url('subtitle').'/'.$details->srt;
             }else{
                 $srt = '';
             }
            $success = $details;
            $success['thumbnail'] = url('images').'/'.$details->thumb;
            $success['source_url'] = url('videos').'/'.$details->source;
            $success['srt_url'] = $srt;
           return $this->sendResponse($success, 'Video fetched successfully.');
            
        }elseif($request->video_category == "Original"){
            $details = Original::where('id',$request->video_id)->first();
            if(!empty($details->srt)){
                 $srt = url('subtitle').'/'.$details->srt;
             }else{
                 $srt = '';
             }
            $success = $details;
             $success['thumbnail'] = url('images').'/'.$details->thumb;
            $success['source_url'] = url('videos').'/'.$details->source;
             $success['srt_url'] = $srt;
           return $this->sendResponse($success, 'Video fetched successfully.');
        }else{
           $details = Video::where('id',$request->video_id)->first();
           if(!empty($details->srt)){
                 $srt = url('subtitle').'/'.$details->srt;
             }else{
                 $srt = '';
             }
             
             $key = $details->source_key;
             $url = $request->source;
             $transcoded = $this->awsTranscodeingTest($key,$url);
            // print_r($transcoded["Output"]["Key"]);die;
            $success = $details;
             $success['thumbnail'] = url('images').'/'.$details->thumb;
            $success['source_url'] = url('videos').'/'.$details->source;
            $success['transcoded_source_url'] = 'https://input-for-transcoder.s3.us-west-2.amazonaws.com/'.$transcoded["Output"]["Key"];
             $success['srt_url'] = $srt;
           return $this->sendResponse($success, 'Video fetched successfully.'); 
        }
     }
     
     
      private function awsTranscodeingTest($key,$url){
           
           $region = 'us-west-2';
           $etc_provider = new Credentials(env('AWS_ACCESS_KEY_ID'), env('AWS_SECRET_ACCESS_KEY'));
            
            $transcoder_client = ElasticTranscoderClient::factory(array(
                 // 'profile' => 'technodroids',
                  'region'  => 'us-west-2',
                  'version' => 'latest',
                 // 'default_caching_config' => $tmp_path,
                  'credentials' => $etc_provider
              ));
           // print_r($transcoder_client);die;
            $preset_id = '1627928361486-ugtj7w';
            $pipeline_id = '1621287350001-a3nztt';

           // $S3_file = 'https://input-for-transcoder.s3.us-west-2.amazonaws.com/16391596331639159610523.mp4';
            
           $s3_file = $key;
           $keyvalue = explode('.', $s3_file);
           $name = $keyvalue[0].'.'.$keyvalue[1];
          // print_r($name);die;
           $output_key_prefix = 'masstvtranscoded/';
           $outputs = [
                    [
                    'Key' => $name.'.m3u8',
                    'PresetId' => $preset_id
                    ]
           ];

           
             //  print_r($playlist);die;
              
              try {
                    $create_job_result = $transcoder_client->createJob([
                        'PipelineId' => $pipeline_id,
                        'Input' => ['Key' => $s3_file],
                        'Outputs' => $outputs,
                        'OutputKeyPrefix' => $output_key_prefix,
                    ]);
                    return $create_job_result["Job"];
             } catch (AwsException $e) {
                    // output error message if fails
                    echo $e->getMessage() . "\n";
             }
            
       }
       
        public function streaming(Request $request){
         $res = LiveStreaming::all();
         foreach($res as $val){
             $success[] = [
                   'id' => $val->id,
                   'url' => $val->url,
                   'status' => $val->status,
                   'title' => "Mass TV",
                   'subtitle' => "True Live Streaming",
                   'thumbnail' => "https://masstv.app/public/assets/frontend/images/logo_new.png"
                  ];
         }
        // print_r($success);die;
        // $success = 'https://d2nfrvttd6pt2.cloudfront.net/stream/index.m3u8';
         return $this->sendResponse($success, 'Streaming video fetched successfully.');
     }
    
}