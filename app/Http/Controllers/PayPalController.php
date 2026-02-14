<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Crypt;
use Validator;
use App\Models\Transaction as Transactiondetails;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Input;
// use App\Models\Transaction;
// use App\Providers\RouteServiceProvider;
// use Srmklive\PayPal\Services\ExpressCheckout;
// use Srmklive\PayPal\Services\AdaptivePayments;
// use Srmklive\PayPal\Services\PayPal as PayPalClient;
use PayPal;
use PayPal\Api\Amount;
use PayPal\Api\Details;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payee;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Rest\ApiContext;
use PayPal\Exception\PayPalConnectionException;


class PayPalController extends Controller
{
     private $apiContext;

    /**
     * Responds with a welcome message with instructions
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */

    public function payment(Request $request)
    {
       $apiContext = new ApiContext(
        new OAuthTokenCredential(
            'AT6CQxxnown0aclwylTu81exRriTp7cwzpPfFiqUnIzklEARS-YtJBZTj-uuKDlPWGVsaFzN1pZLTz57',     // ClientID
            'EC6shzg28An818IWWab8y2vmGJPDBvhVbu6nIX22lnmc3V7dRKG_wjTxpZ3e6ErgxbOjYgi66SQtizAi'      // ClientSecret
            )
         );

       $apiContext->setConfig(
              array(
                  'mode'                      => 'live',
                  'http.ConnectionTimeOut'    => 45,
                  'log.LogEnabled'            => false,
                 // 'log.LogLevel'              => 'ERROR'
              )
        );
         
         $payer = new Payer();
         $payer = $payer->setPaymentMethod("paypal");
         
         $item = new Item();
         $item = $item->setName('Mass TV')
            ->setCurrency('USD')
            ->setQuantity(1)
            ->setPrice($request->amount);
            
         $itemList = new ItemList();
         $itemList->setItems(array($item)); 
         
         $payee = new Payee();
         $payee = $payee->setEmail($request->email);
         
         $amount = new Amount();
         $amount = $amount->setCurrency("USD")
                          ->setTotal($request->amount);
                          //->setDetails($details);
         
         $transaction = new Transaction();
         $transaction = $transaction->setAmount($amount)
                            ->setItemList($itemList)
                            ->setDescription("Payment from Mass TV for your video: ".$request->video_id." with user id: ".$request->user_id)
                            ->setPayee($payee)
                            ->setInvoiceNumber(uniqid());
                            
        $baseUrl = "https://masstv.app";
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl("$baseUrl/success")
            ->setCancelUrl("$baseUrl/cancel"); 
            
        $payment = new Payment();
        $payment = $payment->setIntent('sale')
            ->setPayer($payer)
            ->setTransactions([$transaction])
            ->setRedirectUrls($redirectUrls); 
            
         $details = array(
              'user_id' => $request->user_id,
              'video_id' => $request->video_id,
              'amount' => $request->amount,
              'status' => 'Pending',
             );
           $res = Transactiondetails::create($details);     
        try {
           
            $payment->create($apiContext);
        } catch (Exception $ex) {
            // NOTE: PLEASE DO NOT USE RESULTPRINTER CLASS IN YOUR ORIGINAL CODE. FOR SAMPLE ONLY
           print_r("Created Payment Using PayPal. Please visit the URL to Approve.", "Payment", null, $request, $ex);
            exit(1);
        }    
       // header('location:' . $payment->getApprovalLink());  
        return redirect($payment->getApprovalLink().'&'.$request->user_id.'&'.$request->video_id );
       // print_r($payment);die;
        
    }
   
    /**
     * Responds with a welcome message with instructions
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function cancel()
    {
    	 echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "Mass TV",
                    text: "Payment transaction is cancelled!",
                    type: "error",
                    confirmButtonText: "Ok"
                }, function() {
                    window.location = "https://masstv.app/approvedvideoslist";
                }, 1000);
            });
            </script> ';     
    }
  
    /**
     * Responds with a welcome message with instructions
     * Vikash Rai
     * @return \Illuminate\Http\Response
     */
    public function success(Request $request)
    {
    	$url = $_SERVER["REQUEST_URI"];
        parse_str(parse_url($url)['query'], $params);
        
         $apiContext = new ApiContext(
            new OAuthTokenCredential(
                'AT6CQxxnown0aclwylTu81exRriTp7cwzpPfFiqUnIzklEARS-YtJBZTj-uuKDlPWGVsaFzN1pZLTz57',     // ClientID
                'EC6shzg28An818IWWab8y2vmGJPDBvhVbu6nIX22lnmc3V7dRKG_wjTxpZ3e6ErgxbOjYgi66SQtizAi'      // ClientSecret
                )
         );
        $payment = new Payment;
        $payment = Payment::get($params['paymentId'], $apiContext);
        $payment_description = $payment->transactions[0]->description;
        $details = explode(" ",$payment_description);
        $video_id = $details[7];
        $user_id = $details[11];
       // print_r($details);die;
        
        $data = [
              'status' => 'Success',
              'paypal_paymentId' => $params['paymentId'],
              'paypal_token' => $params['token'],
              'paypal_PayerID' => $params['PayerID']
            ];
       // print_r($data);die;
        $result =  Transactiondetails::where('user_id', $user_id)->where('video_id',$video_id)->update($data);
         echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
    
        echo '<script>
            setTimeout(function() {
                swal({
                    title: "Mass TV",
                    text: "Payment done successfully!",
                    type: "success",
                    confirmButtonText: "Ok"
                }, function() {
                    window.location = "https://masstv.app/approvedvideoslist";
                }, 1000);
            });
            </script> ';     
    }
}
