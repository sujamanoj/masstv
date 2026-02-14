@extends('layouts.masterweb')

@section('title', 'MassTV')

@section('content')


        <div class="iq-breadcrumb-one  iq-bg-over iq-over-dark-50" style="background-image: url({!!asset('public/assets/frontend/images/about-us/01.jpg')!!};">  
            <div class="container-fluid"> 
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <nav aria-label="breadcrumb" class="text-center iq-breadcrumb-two">
                            <h2 class="title">Privacy Policy</h2>
                            <ol class="breadcrumb main-bg">
                                <li class="breadcrumb-item"><a href="{{url('/index')}}">Home</a></li> 
                                <li class="breadcrumb-item active">Privacy Policy</li>
                            </ol>
                        </nav>
                    </div>
                </div> 
            </div>
        </div>

        <!-- Main container -->  
        <main id="main" class="site-main">
        <div class="container">
           <div class="row">
            <div class="col-lg-12 col-sm-12">

               <div class="iq-privacy-policy">
                  <div class="mb-3">
                  <!--<h4 class="mb-3">1. What Personal Information About Users Does MassTV Collect?</h4>-->
                  <p class="my-3">This Privacy Policy (“Privacy Policy”) applies to MassTv Site/ App platforms including without limitation www.masstv.app (https://www.masstv.app) and other related Site/s or App/s, mobile applications and other online features each a “Site/s or App/s”).</p><br>
                  <p class="my-2">This Privacy Policy should be read in conjunction with the Terms of Use available on the “Site/s or App/s”. Personal Information/Data defined below of a user/s is collected if the user/s registers with the Site/s or App/s, accesses the Site/s or App/s or takes any action on the Site/s or App/s or uses or accesses the Services as defined in the Terms of Use.</p><br>
                  
                  </div>
                  <div class="mb-3">
                  <h4 class="mb-3">1. WHAT DO WE DO WITH YOUR INFORMATION?</h4>
                  <p class="mb-2">When you subscribe to something from our packages as part of the buying and selling process, we collect the personal information you give us such as your name, address and email address.
Email marketing (if applicable): With your permission, we may send you emails about our store, new products and other updates.</p>
                  
                  </div>
                  <div class="mb-3">
                  <h4 class="mb-3">2. CONSENT</h4>
                  <p class="">When you provide us with personal information to complete a transaction, verify your credit card, we imply that you consent to our collecting it and using it for that specific reason only.
If we ask for your personal information for a secondary reason, like marketing, we will either ask you directly for your expressed consent, or provide you with an opportunity to say no.</p><br>
                  
                  </div>
                  <div class="mb-3">
                  <h4 class="mb-3">3. HOW DO I WITHDRAW MY CONSENT?</h4>
                  <p class="">If after you opt-in, you change your mind, you may withdraw your consent for us to contact you, for the continued collection, use or disclosure of your information, at anytime, by emailing us at admin@masstv.app or contacting us at the address provided on the website.</p><br>
                  
                  </div>
                  <div class="mb-3">
                  <h4 class="mb-3">4. DISCLOSURE</h4>
                  <p class=""> We may disclose your personal information if we are required by law to do so or if you violate our Terms of Service.</p></br>
                  
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">5. PAYMENT</h4>
                  <p class="">We use stripe for processing payments. We/stripe do not store your card data on their servers. The data is encrypted through the Payment Card Industry Data Security Standard (PCI-DSS) when processing payment. Your purchase transaction data is only used as long as is necessary to complete your purchase transaction.
After that is complete, your purchase transaction information is not saved. Our payment gateway adheres to the standards set by PCI-DSS as managed by the PCI Security Standards Council, which is a joint effort of brands like Visa, MasterCard, American Express and Discover. PCI-DSS requirements help ensure the secure handling of credit card information by our store and its service providers. For more insight, you may also want to read terms and conditions of Razor Pay on https://stripe.com</p></br>
    
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">6. THIRD-PARTY SERVICES</h4>
                  <p class=""> In general, the third-party providers used by us will only collect, use and disclose your information to the extent necessary to allow them to perform the services they provide to us.
However, certain third-party service providers, such as payment gateways and other payment transaction processors, have their own privacy policies in respect to the information we are required to provide to them for your purchase-related transactions.
For these providers, we recommend that you read their privacy policies so you can understand the manner in which your personal information will be handled by these providers.</p></br>
                  <p class="">In particular, remember that certain providers may be located in or have facilities that are located at different jurisdiction than either you or us. So if you elect to proceed with a transaction that involves the services of a third- party service provider, then your information may become subject to the laws of the jurisdiction(s) in which that service provider or its facilities are located.</p></br>
                  <p class="">Once you leave our store’s website or are redirected to a third-party website or application, you are no longer governed by this Privacy Policy or our website’s Terms of Service. our website’s Terms of Service.</p></br>
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">7. SECURITY</h4>
                  <p class=""> To protect your personal information, we take reasonable precautions and follow industry best practices to make sure it is not inappropriately lost, misused, accessed, disclosed, altered or destroyed.</p></br>
                  
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">8. COOKIES</h4>
                  <p class=""> We use cookies to maintain session of user/s. It is not used to personally identify you on other websites.</p></br>
                  
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">9. AGE OF CONSENT</h4>
                  <p class=""> By using this site, you represent that you are at least the age of majority in your state or province of residence, or that you are the age of majority in your state or province of residence and you have given us your consent to allow any of your minor dependents to use this site.</p></br>
                  
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">10. CHANGES TO THIS PRIVACY POLICY</h4>
                  <p class=""> We reserve the right to modify this privacy policy at any time, so please review it frequently. Changes and clarifications will take effect immediately upon their posting on the website. If we make material changes to this policy, we will notify you here that it has been updated, so that you are aware of what information we collect, how we use it, and under what circumstances, if any, we use and/or disclose it. If our APP is acquired or merged with another company, your information may be transferred to the new owners so that we may continue to provide services to you.</p></br>
                  
              </div>
              <div class="mb-3">
                  <h4 class="mb-3">11. QUESTIONS AND CONTACT INFORMATION</h4>
                  <p class="mb-0"> If you would like to: access, correct, amend or delete any personal information we have, register a complaint, or simply want more information, mail our Privacy Compliance Officer at admin@masstv.app Or by contacting at the company contact which is hereby incorporated by this reference into the Terms of Service. the Terms of Service.</p></br>
                  
              </div>
           </div>

            </div>
           </div>

            
                
        </div>
        </main>

        <!-- Main container end -->
 @endsection