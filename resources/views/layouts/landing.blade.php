<!DOCTYPE html><!--  This site was created in Webflow. https://webflow.com  --><!--  Last Published: Tue Jul 23 2024 07:45:04 GMT+0000 (Coordinated Universal Time)  -->
@if(str_replace('_', '-', app()->getLocale())=="en")
<html class="no-js" lang="en" data-wf-page="{{ (request()->is('register/*')) ? '669d03ee528b441865765a55' : '669d03ee528b441865765a61' }}" data-wf-site="669d03ee528b4418657659c2">
@else
<html class="no-js" lang="ar" dir="rtl" data-wf-page="{{ (request()->is('register/*')) ? '669d03ee528b441865765a55' : '669d03ee528b441865765a61' }}" data-wf-site="669d03ee528b4418657659c2">
@endif
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Eshhun - Effortless Transport & Logistics in Oman')</title>
  <meta name="description" content="@yield('description', 'Eshhun is your all-in-one transportation and logistics app in Oman. Book a pick up, canter or lorry in seconds, track your shipment live, and pay easily from the app.')">
  <meta property="og:title" content="@yield('og_title', 'Eshhun - Effortless Transport & Logistics in Oman')">
  <meta property="og:site_name" content="Eshhun">
  <meta property="og:url" content="@yield('canonical', 'https://eshhun.om/')">
  <link rel="canonical" href="@yield('canonical', 'https://eshhun.om/')">
  <meta property="og:description" content="@yield('description', 'Eshhun is your all-in-one transportation and logistics app in Oman. Book a pick up, canter or lorry in seconds, track your shipment live, and pay easily from the app.')">
  <meta property="og:image" content="@yield('og_image', 'https://eshhun.om/images/og-eshhun.png')">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Eshhun - Effortless Transport & Logistics in Oman">
  <meta name="twitter:title" content="@yield('og_title', 'Eshhun - Effortless Transport & Logistics in Oman')">
  <meta name="twitter:description" content="@yield('description', 'Eshhun is your all-in-one transportation and logistics app in Oman. Book a pick up, canter or lorry in seconds, track your shipment live, and pay easily from the app.')">
  <meta name="twitter:image" content="@yield('og_image', 'https://eshhun.om/images/og-eshhun.png')">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="Webflow" name="generator">
  <link href="{{asset('landing/css/normalize.css')}}" rel="stylesheet" type="text/css">
  <link href="{{asset('landing/css/webflow.css')}}" rel="stylesheet" type="text/css">
  <link href="{{asset('landing/css/houtarous-dynamite-site-da0295c5a224374.webflow.css')}}" rel="stylesheet" type="text/css">
  <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
  <link rel="icon" href="{{asset('images/favicon.ico')}}" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="{{asset('images/favicon-32.png')}}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{asset('images/apple-touch-icon.png')}}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <style>
  .header-logo {
    max-width: 84px !important;
      
  }
  p.paragraph.footer-main-content-parargraph {
    font-size: 18px;
}

.title.footer-menu {
    font-size: 20px;
}
a.footer-nav-link {
    font-size: 18px;
}
  .w-webflow-badge{
  display:none !important;
  }
  .button-primary {
    background-color: #ffb11b !important;
      
  }
  .footer {
    background-color: #1e1e1e !important;
      
  }
  
  .title.footer-menu {
    color: #ffffff;
      
  }
  .footer {
    border-top: 1px solid #343434;
      
  }
  .footer-content-bottom {
    border-top: 1px solid #3e3e3e;
      
  }
      html:not([data-theme="light"]) body {
        background-color:#121212 !important;
        color: #fffffff !important;
        font-family: Thicccboi, sans-serif;
        font-size: 18px;
        font-weight: 500;
        line-height: 1.611em;
    }
    html:not([data-theme="light"]) h1,html:not([data-theme="light"]) h2,html:not([data-theme="light"]) h3,html:not([data-theme="light"]) h4,html:not([data-theme="light"]) h5,html:not([data-theme="light"]) h6,html:not([data-theme="light"]) a {
    color: #ffffff !important;
        
    }
    
    html:not([data-theme="light"]) .bg.header {
    background-color: #121212 !important;
        
    }
    
    html:not([data-theme="light"]) .card {
    background-color: #282828 !important;
        
    }
    
    html:not([data-theme="light"]) p{
        color: #d7d7d7;
    }
    html:not([data-theme="light"]) .bg-neutral-200 {
        background-color: #1a1919 !important;
    }
    li.nav-item-wrapper a {
    font-size: 18px;
}
 </style>

        @if(str_replace('_', '-', app()->getLocale())=="ar")
            <style>
                @font-face {
                    font-family: 'Tajawal';
                    src: url('public/landing/new/fonts/Tajawal-Regular.ttf') format('truetype');
                }
                h1, h2, h3, h4, h5, h6, a, p, span, button, label {
                    font-family: 'Tajawal', sans-serif !important;
                }
                a.button-primary.download-app.w-inline-block.android-btn {
                    position: relative;
                    right: 10px;
                }
                .download-android-icon, .download-apple-icon{
                  margin-left: 8px;
                }
                .image.first-perk-icon, .image.second-perk-icon {
                    margin-left: 25px;
                }
                .image.plan-feature-icon{
                  margin-left: 14px;
                }
                .footer-nav {
                    margin-bottom: 0;
                    margin-left: 28px;
                    padding-right: 0;
                }
                .image.footer-nav-link-social-media-icon {  
                  margin-left: 11px;
                }

                .bg.contact {
                    border-top-right-radius: 60px;
                    border-bottom-right-radius: 60px;
                    border-top-left-radius: 0px;
                    border-bottom-left-radius: 0px;
                    left: 0;
                    right: auto;
                }
                .image-wrapper.contact-link-icon{
                  margin-left:13px;
                }
                .book-now-icon{
                    font-size:22px; 
                    margin-left:8px;
                }
            </style>
            
            @else
            
            <style>
                .book-now-icon{
                    font-size:22px; 
                    margin-right:8px;
                }
            </style>
        @endif
  <style>
    .brand .logo-dark, .footer-logo-container .logo-dark{display:none}
    html[data-theme="dark"] .brand .logo-light, html[data-theme="dark"] .footer-logo-container .logo-light{display:none}
    html[data-theme="dark"] .brand .logo-dark, html[data-theme="dark"] .footer-logo-container .logo-dark{display:block}
  </style>
  @stack('head')
</head>
<body>
  <div class="page-wrapper">
    <div data-collapse="medium" data-animation="over-left" data-duration="400" data-w-id="58db7844-5919-d71b-dd74-2323ed8dffe9" data-easing="ease" data-easing2="ease" role="banner" class="header w-nav">
      <div class="container-default w-container">
        <div class="header-wrapper">
          <div class="split-content header-right">
            <a href="/" aria-current="page" class="brand w-nav-brand w--current"><img src="{{asset('images/eshhun-logo-dark.png')}}" alt="Eshhun" class="header-logo logo-light"><img src="{{asset('images/eshhun-logo-white.png')}}" alt="Eshhun" class="header-logo logo-dark"></a>
          </div>
          <div class="split-content header-center">
            <nav role="navigation" class="nav-menu w-nav-menu">
              <ul role="list" class="header-navigation">
                <li class="nav-item-wrapper">
                  <a href="#home" aria-current="page" class="nav-link w--current">Home</a>
                </li>
                <li class="nav-item-wrapper">
                  <a href="#features" class="nav-link">Features</a>
                </li>
                <li class="nav-item-wrapper">
                  <a href="#services" class="nav-link">Services</a>
                </li>
                <li class="nav-item-wrapper">
                  <a href="#ourvalue" class="nav-link">Our Value</a>
                </li>
                <li class="nav-item-wrapper button-mobile">
                  <a href="https://www.apple.com/app-store/" target="_blank" class="button-primary header-button mobile w-button">Download</a>
                </li>
              </ul>
            </nav>
            <div data-node-type="commerce-cart-wrapper" data-open-product="" data-wf-cart-type="rightSidebar" data-wf-cart-query="" data-wf-page-link-href-prefix="" class="w-commerce-commercecartwrapper cart" style="display:none;">
              <a href="#" data-node-type="commerce-cart-open-link" class="w-commerce-commercecartopenlink cart-button w-inline-block" role="button" aria-haspopup="dialog" aria-label="Open cart">
                <div class="w-inline-block">Cart <span class="accent-text-neutral-600">(</span></div>
                <div class="w-commerce-commercecartopenlinkcount cart-quantity">0</div>
                <div class="accent-text-neutral-600">)</div>
              </a>
              <div data-node-type="commerce-cart-container-wrapper" style="display:none" class="w-commerce-commercecartcontainerwrapper w-commerce-commercecartcontainerwrapper--cartType-rightSidebar cart-wrapper">
                <div data-node-type="commerce-cart-container" role="dialog" class="w-commerce-commercecartcontainer cart-container">
                  <div class="w-commerce-commercecartheader cart-header">
                    <h4 class="w-commerce-commercecartheading">Your Cart</h4>
                    <a href="#" data-node-type="commerce-cart-close-link" class="w-commerce-commercecartcloselink cart-close-button w-inline-block" role="button" aria-label="Close cart"><svg width="16px" height="16px" viewbox="0 0 16 16">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <g fill-rule="nonzero" fill="#333333">
                            <polygon points="6.23223305 8 0.616116524 13.6161165 2.38388348 15.3838835 8 9.76776695 13.6161165 15.3838835 15.3838835 13.6161165 9.76776695 8 15.3838835 2.38388348 13.6161165 0.616116524 8 6.23223305 2.38388348 0.616116524 0.616116524 2.38388348 6.23223305 8"></polygon>
                          </g>
                        </g>
                      </svg></a>
                  </div>
                  <div class="w-commerce-commercecartformwrapper">
                    <form data-node-type="commerce-cart-form" style="display:none" class="w-commerce-commercecartform">
                      <script type="text/x-wf-template" id="wf-template-86d01ae5-f4f5-e0fe-d623-45a4fc1f5cf4"></script>
                      <div class="w-commerce-commercecartlist cart-list" data-wf-collection="database.commerceOrder.userItems" data-wf-template-id="wf-template-86d01ae5-f4f5-e0fe-d623-45a4fc1f5cf4"></div>
                      <div class="w-commerce-commercecartfooter cart-footer">
                        <div aria-live="" aria-atomic="false" class="w-commerce-commercecartlineitem">
                          <div>Subtotal</div>
                          <div class="w-commerce-commercecartordervalue cart-subtotal"></div>
                        </div>
                        <div>
                          <div data-node-type="commerce-cart-quick-checkout-actions">
                            <a role="button" tabindex="0" aria-haspopup="dialog" aria-label="Apple Pay" data-node-type="commerce-cart-apple-pay-button" style="background-image:-webkit-named-image(apple-pay-logo-white);background-size:100% 50%;background-position:50% 50%;background-repeat:no-repeat" class="w-commerce-commercecartapplepaybutton apple-pay">
                              <div></div>
                            </a>
                            <a role="button" tabindex="0" aria-haspopup="dialog" data-node-type="commerce-cart-quick-checkout-button" style="display:none" class="w-commerce-commercecartquickcheckoutbutton"><svg class="w-commerce-commercequickcheckoutgoogleicon" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="16" height="16" viewbox="0 0 16 16">
                                <defs>
                                  <polygon id="google-mark-a" points="0 .329 3.494 .329 3.494 7.649 0 7.649"></polygon>
                                  <polygon id="google-mark-c" points=".894 0 13.169 0 13.169 6.443 .894 6.443"></polygon>
                                </defs>
                                <g fill="none" fill-rule="evenodd">
                                  <path fill="#4285F4" d="M10.5967,12.0469 L10.5967,14.0649 L13.1167,14.0649 C14.6047,12.6759 15.4577,10.6209 15.4577,8.1779 C15.4577,7.6339 15.4137,7.0889 15.3257,6.5559 L7.8887,6.5559 L7.8887,9.6329 L12.1507,9.6329 C11.9767,10.6119 11.4147,11.4899 10.5967,12.0469"></path>
                                  <path fill="#34A853" d="M7.8887,16 C10.0137,16 11.8107,15.289 13.1147,14.067 C13.1147,14.066 13.1157,14.065 13.1167,14.064 L10.5967,12.047 C10.5877,12.053 10.5807,12.061 10.5727,12.067 C9.8607,12.556 8.9507,12.833 7.8887,12.833 C5.8577,12.833 4.1387,11.457 3.4937,9.605 L0.8747,9.605 L0.8747,11.648 C2.2197,14.319 4.9287,16 7.8887,16"></path>
                                  <g transform="translate(0 4)">
                                    <mask id="google-mark-b" fill="#fff">
                                      <use xlink:href="#google-mark-a"></use>
                                    </mask>
                                    <path fill="#FBBC04" d="M3.4639,5.5337 C3.1369,4.5477 3.1359,3.4727 3.4609,2.4757 L3.4639,2.4777 C3.4679,2.4657 3.4749,2.4547 3.4789,2.4427 L3.4939,0.3287 L0.8939,0.3287 C0.8799,0.3577 0.8599,0.3827 0.8459,0.4117 C-0.2821,2.6667 -0.2821,5.3337 0.8459,7.5887 L0.8459,7.5997 C0.8549,7.6167 0.8659,7.6317 0.8749,7.6487 L3.4939,5.6057 C3.4849,5.5807 3.4729,5.5587 3.4639,5.5337" mask="url(#google-mark-b)"></path>
                                  </g>
                                  <mask id="google-mark-d" fill="#fff">
                                    <use xlink:href="#google-mark-c"></use>
                                  </mask>
                                  <path fill="#EA4335" d="M0.894,4.3291 L3.478,6.4431 C4.113,4.5611 5.843,3.1671 7.889,3.1671 C9.018,3.1451 10.102,3.5781 10.912,4.3671 L13.169,2.0781 C11.733,0.7231 9.85,-0.0219 7.889,0.0001 C4.941,0.0001 2.245,1.6791 0.894,4.3291" mask="url(#google-mark-d)"></path>
                                </g>
                              </svg><svg class="w-commerce-commercequickcheckoutmicrosofticon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16">
                                <g fill="none" fill-rule="evenodd">
                                  <polygon fill="#F05022" points="7 7 1 7 1 1 7 1"></polygon>
                                  <polygon fill="#7DB902" points="15 7 9 7 9 1 15 1"></polygon>
                                  <polygon fill="#00A4EE" points="7 15 1 15 1 9 7 9"></polygon>
                                  <polygon fill="#FFB700" points="15 15 9 15 9 9 15 9"></polygon>
                                </g>
                              </svg>
                              <div>Pay with browser.</div>
                            </a>
                          </div>
                          <a href="checkout.html" value="Continue to Checkout" data-node-type="cart-checkout-button" class="w-commerce-commercecartcheckoutbutton button-primary" data-loading-text="Hang Tight...">Continue to Checkout</a>
                        </div>
                      </div>
                    </form>
                    <div class="w-commerce-commercecartemptystate cart-empty-state">
                      <div>No items found.</div>
                      <a href="pricing.html" class="button-primary cart-empty w-button">Go to pricing</a>
                    </div>
                    <div aria-live="" style="display:none" data-node-type="commerce-cart-error" class="w-commerce-commercecarterrorstate error-message">
                      <div class="w-cart-error-msg" data-w-cart-quantity-error="Product is not available in this quantity." data-w-cart-general-error="Something went wrong when adding this item to the cart." data-w-cart-checkout-error="Checkout is disabled on this site." data-w-cart-cart_order_min-error="The order minimum was not met. Add more items to your cart to continue." data-w-cart-subscription_error-error="Before you purchase, please use your email invite to verify your address so we can send order updates.">Product is not available in this quantity.</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="split-content header-left">
@if(request()->is('/'))
            <button class="tgl" id="themeToggle" type="button" aria-label="Switch theme">
              <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/></svg>
              <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.1 5.1l1.6 1.6M17.3 17.3l1.6 1.6M18.9 5.1l-1.6 1.6M6.7 17.3l-1.6 1.6"/></svg>
            </button>
            @endif
            <a href="https://www.apple.com/app-store/" target="_blank" class="button-primary header-button w-button">Download</a>
            <div class="menu-button w-nav-button">
              <div class="header-menu-button-icon-wrapper">
                <div class="icon-wrapper">
                  <div class="header-menu-button-icon-top"></div>
                  <div class="header-menu-button-icon-medium"></div>
                  <div class="header-menu-button-icon-bottom"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="bg header"></div>
    </div>
        


        @yield('content')
        <footer class="footer" id="contact">
      <div class="container-default w-container">
        <div class="footer-wrapper">
          <div data-w-id="0a603cb5-369c-00f7-72ab-607afee37b9d" class="footer-content-top">
             <div class="footer-main-content">
              <a href="/" aria-current="page" class="footer-logo-container w-inline-block w--current"><img src="{{asset('images/eshhun-logo-dark.png')}}" alt="Eshhun" class="footer-logo logo-light"><img src="{{asset('images/eshhun-logo-white.png')}}" alt="Eshhun" class="footer-logo logo-dark"></a>
              <p class="paragraph footer-main-content-parargraph">Eshhun is your all-in-one transportation and logistics app designed to connect drivers and users seamlessly.</p>
            </div>
            <div class="footer-nav-wrapper">
              <div class="footer-menu-wrapper first">
                <div class="title footer-menu">Quick Links</div>
                <div class="footer-menu-content">
                  <ul role="list" class="footer-nav w-list-unstyled">
                    <li class="footer-nav-item">
                      <a href="/privacy-policy" aria-current="page" class="footer-nav-link w--current">Privacy Policy</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="/terms-condition" class="footer-nav-link">Terms & Condition</a>
                    </li>
                   
                  </ul>
                  <ul role="list" class="footer-nav last w-list-unstyled" hidden>
                    <li class="footer-nav-item">
                      <a href="pricing.html" class="footer-nav-link">Pricing</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://apptemplate.webflow.io/product/standard" class="footer-nav-link">Pricing Single</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="careers.html" class="footer-nav-link">Jobs</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://apptemplate.webflow.io/career/web-designer-developer" class="footer-nav-link">Jobs Single</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="contact.html" class="footer-nav-link">Contact</a>
                    </li>
                  </ul>
                </div>
              </div>
              
            <div class="store-badges">
              <a href="https://play.google.com/store/apps/details?id=com.eshhun.logisticservice" target="_blank" rel="noopener"><img src="{{asset('landing/images/store-google-play.png')}}" alt="Get it on Google Play" class="store-badge"></a>
              <a href="https://www.apple.com/app-store/" target="_blank" rel="noopener"><img src="{{asset('landing/images/store-app-store.png')}}" alt="Download on the App Store" class="store-badge"></a>
            </div>

              <div class="footer-menu-wrapper" hidden>
                <div class="title footer-menu">Utility Pages</div>
                <div class="footer-menu-content">
                  <ul role="list" class="footer-nav last w-list-unstyled">
                    <li class="footer-nav-item">
                      <a href="https://apptemplate.webflow.io/404" class="footer-nav-link">404 Not Found</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://apptemplate.webflow.io/401" class="footer-nav-link">Password Protected</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="utility-pages/licenses.html" class="footer-nav-link">Licences</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="utility-pages/styleguide.html" class="footer-nav-link">Style Guide</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="utility-pages/start-here.html" class="footer-nav-link">Start Here</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="utility-pages/changelog.html" class="footer-nav-link">Changelog</a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://brixtemplates.com/more-templates" class="footer-nav-link special">Browse More Templates</a>
                    </li>
                  </ul>
                </div>
              </div>
            <div class="footer-menu-wrapper last" hidden>
                <div class="title footer-menu">Downlaod</div>
                <div class="footer-menu-content">
                  <ul role="list" class="footer-nav last w-list-unstyled">
                    <li class="footer-nav-item">
                      </a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://twitter.com/" target="_blank" class="footer-nav-link social-media w-inline-block"><img src="{{asset('landing/images/icon-2-social-media-app-x-template.svg')}}" alt="Twitter - App X Webflow Template" class="image footer-nav-link-social-media-icon twitter-shadow">
                        <div class="footer-social-media-text">Twitter</div>
                      </a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://www.instagram.com/" target="_blank" class="footer-nav-link social-media w-inline-block"><img src="{{asset('landing/images/icon-3-social-media-app-x-template.svg')}}" alt="Instagram - App X Webflow Template" class="image footer-nav-link-social-media-icon intagram-shadow">
                        <div class="footer-social-media-text">Instagram</div>
                      </a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://www.linkedin.com/" target="_blank" class="footer-nav-link social-media w-inline-block"><img src="{{asset('landing/images/icon-4-social-media-app-x-template.svg')}}" alt="LinkedIn - App X Webflow Template" class="image footer-nav-link-social-media-icon linkedin-shadow">
                        <div class="footer-social-media-text">LinkedIn</div>
                      </a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://www.youtube.com/" target="_blank" class="footer-nav-link social-media w-inline-block"><img src="{{asset('landing/images/icon-5-social-media-app-x-template.svg')}}" alt="YouTube - App X Webflow Template" class="image footer-nav-link-social-media-icon youtube-shadow">
                        <div class="footer-social-media-text">YouTube</div>
                      </a>
                    </li>
                    <li class="footer-nav-item">
                      <a href="https://www.whatsapp.com/" target="_blank" class="footer-nav-link social-media w-inline-block"><img src="{{asset('landing/images/icon-6-social-media-app-x-template.svg')}}" alt="Whatsapp - App X Webflow Template" class="image footer-nav-link-social-media-icon whatsapp-shadow">
                        <div class="footer-social-media-text">WhatsApp</div>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>            
              </div>
          </div>
          <div data-w-id="9fb42a9d-7d08-ab73-7fc7-50a06cda0011" class="footer-content-bottom">
            <div class="footer-small-print"><p>&copy; <script> document.write(new Date().getFullYear())</script> Eshhun powered by <a href="https://eshhun.om/" targer="_blank">Eshhun Team </a></p>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </div>
 
  <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=669d03ee528b4418657659c2" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
  <script src="{{asset('landing/js/webflow.js')}}" type="text/javascript"></script>
</body>
</html>