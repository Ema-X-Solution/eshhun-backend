@extends('layouts.landing')

@section('title', __('landing.meta_title'))
@section('description', __('landing.meta_desc'))

@push('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
@include('partials.landing-styles')
<script>
(function(){var k='eshhun-theme',d=document.documentElement;
try{var s=localStorage.getItem(k);d.setAttribute('data-theme',s||'dark');}catch(e){d.setAttribute('data-theme','dark');}
document.addEventListener('click',function(e){var b=e.target.closest?e.target.closest('#themeToggle'):null;if(!b)return;
var n=d.getAttribute('data-theme')==='dark'?'light':'dark';d.setAttribute('data-theme',n);
try{localStorage.setItem(k,n);}catch(e){}});
})();
</script>
@endpush

@section('content')
<div class="eh">


<div class="hero"><div class="wrap"><div class="hero-grid"><div>
      <div class="eyebrow"><i></i>{{ __('landing.hero_eyebrow') }}</div>
      <h1>{{ __('landing.hero_title') }}</h1>
      <p class="lede">{{ __('landing.hero_sub') }}</p>
      <div class="btnrow"><a class="btn btn-amber" href="https://apps.apple.com/om/app/eshhun-%D8%A7%D8%B4%D8%AD%D9%86/id6749196368" target="_blank" rel="noopener"><span class="btn-ic"><svg class="icf" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M16.4 12.7c0-2 1.6-3 1.7-3.1-1-1.4-2.4-1.6-2.9-1.6-1.2-.1-2.4.7-3 .7-.6 0-1.6-.7-2.6-.7-1.3 0-2.6.8-3.3 2-1.4 2.5-.4 6.1 1 8.1.7 1 1.5 2 2.5 2 1 0 1.4-.6 2.6-.6s1.6.6 2.6.6 1.8-1 2.4-2c.8-1.1 1.1-2.2 1.1-2.3-.1 0-2.1-.8-2.1-3.1zM14.6 6.2c.5-.6.9-1.5.8-2.4-.8 0-1.7.5-2.3 1.2-.5.6-.9 1.5-.8 2.4.9.1 1.8-.5 2.3-1.2z"/></svg></span>{{ __('landing.btn_ios') }}</a>
      <a class="btn btn-ghost" href="https://play.google.com/store/apps/details?id=com.eshhun.logisticservice" target="_blank" rel="noopener"><span class="btn-ic"><svg class="icf" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M4.5 3.2v17.6c0 .4.4.6.7.4l14-8.8c.3-.2.3-.6 0-.8l-14-8.8c-.3-.2-.7 0-.7.4z"/></svg></span>{{ __('landing.btn_android') }}</a></div>
      <div class="hero-meta"><span class="tag">{{ __('landing.type_pickup') }}</span><span class="tag">{{ __('landing.type_canter') }}</span><span class="tag">{{ __('landing.type_lorry') }}</span>
      <span class="note">{{ __('landing.hero_meta_types') }}</span></div></div><div class="book"><div class="book-top"><h3>{{ __('landing.form_title') }}</h3><span class="live">{{ __('landing.form_live') }}</span></div>                  <form class="transport-request">
                
                    <!-- Pickup -->
                    <div class="mb-3">
                      <label class="form-label">{{ __('landing.label_pickup') }}</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                        <input type="text" class="form-control" placeholder="{{ __('landing.ph_pickup') }}" id="pickupAddress" readonly onclick="openMap('pickup')">
                      </div>
                    </div>
                
                    <input type="hidden" class="form-control" id="pickupLat">
                    <input type="hidden" class="form-control" id="pickupLng">
                
                    <!-- Drop -->
                    <div class="mb-3">
                      <label class="form-label">{{ __('landing.label_drop') }}</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                        <input type="text" class="form-control" placeholder="{{ __('landing.ph_drop') }}" id="dropAddress" readonly onclick="openMap('drop')">
                      </div>
                    </div>
                
                    <input type="hidden" class="form-control" id="dropLat">
                    <input type="hidden" class="form-control" id="dropLng">
                    
                    <!--<input type="hidden" id="distanceInUnit" value="2.5">-->
                    <!--<input type="hidden" id="dropoffDistanceInMeters" value="2500">-->
                    <!--<input type="hidden" id="dropoffTimeInSeconds" value="600">-->
                
                    <!-- Next Step -->
                    <div id="nextStep" class="d-none mt-4">
                
                      <!-- Vehicle Type -->
                      <div class="mb-3">
                        <label class="form-label">{{ __('landing.label_vehicle') }}</label>
                        <div id="mainServiceContainer" class="vehicle-scroll"></div>
                        <input type="hidden" id="vehicleType" name="vehicleType">
                      </div>
                
                      <!-- Sub Vehicle Type -->
                      <div class="mb-3">
                        <label class="form-label">{{ __('landing.label_subvehicle') }}</label>
                        <div id="subServiceContainer" class="vehicle-scroll"></div>
                        <input type="hidden" id="subVehicleType" name="subVehicleType">
                      </div>
                
                      <!-- Helpers -->
                      <div class="mb-3">
                        <label for="helperCount" class="form-label">{{ __('landing.label_helpers') }}</label>
                        <input type="number" class="form-control" id="helperCount" min="0" value="0">
                      </div>
                
                      <!-- Load Type -->
                      <div class="mb-3">
                        <label class="form-label">{{ __('landing.label_load') }}</label>
                        <select id="loadTypeDropdown" class="form-select">
                          <option value="">{{ __('landing.load_placeholder') }}</option>
                        </select>
                      </div>
                
                      <!-- Value -->
                      <div class="mb-3">
                        <label for="value" class="form-label">{{ __('landing.label_value') }}</label>
                        <input type="number" class="form-control" id="value" placeholder="{{ __('landing.ph_goods_value') }}">
                      </div>
                
                      <!-- Estimated Price -->
                      <p id="estimatedPrice" class="fw-bold text-primary" hidden>{{ __('landing.estimated') }}</p>
                
                      <!-- Submit Button -->
                      <button type="submit" class="btn w-100 text-white" style="background-color: #ffb11c;">{{ __('landing.btn_submit') }}</button>
                    </div>
                
                  </form>
<button id="logoutBtn" onclick="logoutUser()">{{ __('landing.btn_logout') }}</button></div></div></div></div>


<section id="features"><div class="wrap">
  <div class="shead"><div><span class="kicker">{{ __('landing.kicker_features') }}</span><h2>{{ __('landing.features_title') }}</h2></div>
  <a class="btn btn-ghost btn-sm" href="#">{{ __('landing.btn_browse_features') }} <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></div>
  <div class="fgrid"><div class="card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/></svg></div><h3>{{ __('landing.f1_title') }}</h3><p>{{ __('landing.f1_desc') }}</p></div>
<div class="card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3"/><circle cx="12" cy="12" r="8.5" stroke-dasharray="3 3.5"/></svg></div><h3>{{ __('landing.f2_title') }}</h3><p>{{ __('landing.f2_desc') }}</p></div>
<div class="card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.6"/></svg></div><h3>{{ __('landing.f3_title') }}</h3><p>{{ __('landing.f3_desc') }}</p></div>
<div class="card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2.5 4.5 13.5H11l-1 8 8.5-11H12l1-8z"/></svg></div><h3>{{ __('landing.f4_title') }}</h3><p>{{ __('landing.f4_desc') }}</p></div>
<div class="card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8 4.5 5.6v5.9c0 4.3 3.1 8 7.5 9.7 4.4-1.7 7.5-5.4 7.5-9.7V5.6L12 2.8z"/><path d="M8.6 11.8l2.3 2.4 4.4-4.4"/></svg></div><h3>{{ __('landing.f5_title') }}</h3><p>{{ __('landing.f5_desc') }}</p></div>
<div class="card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.4l2.6 5.4 5.9.8-4.3 4.1 1.1 5.9-5.3-2.9-5.3 2.9 1.1-5.9L3.5 9.6l5.9-.8L12 3.4z"/></svg></div><h3>{{ __('landing.f6_title') }}</h3><p>{{ __('landing.f6_desc') }}</p></div></div></div></section>

<section class="svc" id="services"><div class="wrap">
  <div class="shead"><div><span class="kicker">{{ __('landing.kicker_fleet') }}</span><h2>{{ __('landing.fleet_title') }}</h2><p>{{ __('landing.fleet_sub') }}</p></div></div>
  <div class="fleet">
    <article class="fleet-card">
      <div class="fleet-art"><img class="fleet-hero" src="{{asset('storage/app/public/123/pickUp.png')}}" alt="Pick up"></div>
      <div class="fleet-top"><h3>{{ __('landing.type_pickup') }}</h3><span class="fleet-count">{{ __('landing.fleet_count_1') }}</span></div>
      <div class="fleet-rule"></div>
      <div class="fleet-boxes one">
        <button type="button" class="box-chip is-active" data-img="{{asset('storage/app/public/123/pickUp.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/123/pickUp.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.type_pickup') }}</span><span class="sz">(1.5 - 2.0 m)</span></span>
        </button>
      </div>
    </article>
    <article class="fleet-card">
      <div class="fleet-art"><img class="fleet-hero" src="{{asset('storage/app/public/125/canter-Closed-box.png')}}" alt="Canter"></div>
      <div class="fleet-top"><h3>{{ __('landing.type_canter') }}</h3><span class="fleet-count">{{ __('landing.fleet_count_5') }}</span></div>
      <div class="fleet-rule"></div>
      <div class="fleet-boxes">
        <button type="button" class="box-chip is-active" data-img="{{asset('storage/app/public/125/canter-Closed-box.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/125/canter-Closed-box.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_closed') }}</span><span class="sz">(3.5 - 4.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/127/canter-Refrigerator.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/127/canter-Refrigerator.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_fridge') }}</span><span class="sz">(3.5 - 4.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/128/canter-Open-box.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/128/canter-Open-box.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_open') }}</span><span class="sz">(3.5 - 4.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/129/canter-Open-box-with-crane.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/129/canter-Open-box-with-crane.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_crane') }}</span><span class="sz">(3.5 - 4.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/130/canter-Recovery-flat-bed.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/130/canter-Recovery-flat-bed.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_recovery') }}</span><span class="sz">(5.5 - 6.0 m)</span></span>
        </button>
      </div>
    </article>
    <article class="fleet-card">
      <div class="fleet-art"><img class="fleet-hero" src="{{asset('storage/app/public/134/lorry2.png')}}" alt="Lorry"></div>
      <div class="fleet-top"><h3>{{ __('landing.type_lorry') }}</h3><span class="fleet-count">{{ __('landing.fleet_count_5') }}</span></div>
      <div class="fleet-rule"></div>
      <div class="fleet-boxes">
        <button type="button" class="box-chip is-active" data-img="{{asset('storage/app/public/134/lorry2.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/134/lorry2.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_closed') }}</span><span class="sz">(6.5 - 7.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/133/lorry.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/133/lorry.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_fridge') }}</span><span class="sz">(6.5 - 7.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/136/lorry-open-box.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/136/lorry-open-box.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_open') }}</span><span class="sz">(6.5 - 7.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/137/lorry-Open-box-with-crane.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/137/lorry-Open-box-with-crane.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_crane') }}</span><span class="sz">(6.5 - 7.0 m)</span></span>
        </button>
        <button type="button" class="box-chip" data-img="{{asset('storage/app/public/138/lorry-recovory.png')}}">
          <img class="box-ic" src="{{asset('storage/app/public/138/lorry-recovory.png')}}" alt="">
          <span class="box-t"><span class="nm">{{ __('landing.box_recovery') }}</span><span class="sz">(7.5 - 9.0 m)</span></span>
        </button>
      </div>
    </article>
  </div>
  <script>
  document.querySelectorAll(".fleet-card").forEach(function(card){
    var hero=card.querySelector(".fleet-hero");
    card.querySelectorAll(".box-chip").forEach(function(chip){
      chip.addEventListener("click",function(){
        card.querySelectorAll(".box-chip").forEach(function(c){c.classList.remove("is-active");});
        chip.classList.add("is-active");
        var src=chip.getAttribute("data-img");
        if(!src||!hero||hero.getAttribute("src")===src)return;
        hero.style.opacity="0";
        setTimeout(function(){hero.src=src;hero.style.opacity="1";},140);
      });
    });
  });
  </script>
</div></section>

<section><div class="wrap pay-grid">
  <div><span class="kicker">{{ __('landing.kicker_payments') }}</span><h2>{{ __('landing.pay_title') }}</h2><div class="pay-items"><div class="pay-item"><div class="n">01</div><div><h3>{{ __('landing.pay1_title') }}</h3><p>{{ __('landing.pay1_desc') }}</p></div></div><div class="pay-item"><div class="n">02</div><div><h3>{{ __('landing.pay2_title') }}</h3><p>{{ __('landing.pay2_desc') }}</p></div></div></div></div>
  <div class="pay-visual"><img class="phone" src="{{asset('landing/images/eshhun_4.png')}}" alt="Eshhun payments"></div>
</div></section>

<section id="ourvalue" style="background:var(--panel3);border-top:1px solid var(--line);border-bottom:1px solid var(--line)"><div class="wrap">
  <span class="kicker">{{ __('landing.kicker_about') }}</span><h2>{{ __('landing.about_title') }}</h2><p class="purpose-intro">{{ __('landing.about_intro') }}</p>
  <div class="purpose-grid">
    <div class="purpose-card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3.4"/><path d="M12 1.5v3M12 19.5v3M1.5 12h3M19.5 12h3"/></svg></div><h3>{{ __('landing.mission_title') }}</h3><p>{{ __('landing.mission_desc') }}</p></div>
    <div class="purpose-card"><div class="ibox"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 12S6 5.8 12 5.8 21.5 12 21.5 12 18 18.2 12 18.2 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg></div><h3>{{ __('landing.vision_title') }}</h3><p>{{ __('landing.vision_desc') }}</p></div>
  </div></div></section>

<div class="articles"><div class="wrap articles-in"><h2>{{ __('landing.articles_title') }}</h2>
  <a class="btn btn-ghost btn-sm" href="#">{{ __('landing.btn_browse_articles') }} <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></div></div>

<div class="cta" id="download"><div class="wrap"><div class="cta-box"><h2>{{ __('landing.cta_title') }}</h2>
  <div class="btnrow"><a class="btn btn-dark" href="https://apps.apple.com/om/app/eshhun-%D8%A7%D8%B4%D8%AD%D9%86/id6749196368" target="_blank" rel="noopener"><span class="btn-ic"><svg class="icf" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M16.4 12.7c0-2 1.6-3 1.7-3.1-1-1.4-2.4-1.6-2.9-1.6-1.2-.1-2.4.7-3 .7-.6 0-1.6-.7-2.6-.7-1.3 0-2.6.8-3.3 2-1.4 2.5-.4 6.1 1 8.1.7 1 1.5 2 2.5 2 1 0 1.4-.6 2.6-.6s1.6.6 2.6.6 1.8-1 2.4-2c.8-1.1 1.1-2.2 1.1-2.3-.1 0-2.1-.8-2.1-3.1zM14.6 6.2c.5-.6.9-1.5.8-2.4-.8 0-1.7.5-2.3 1.2-.5.6-.9 1.5-.8 2.4.9.1 1.8-.5 2.3-1.2z"/></svg></span>{{ __('landing.btn_ios') }}</a>
  <a class="btn btn-outline-d" href="https://play.google.com/store/apps/details?id=com.eshhun.logisticservice" target="_blank" rel="noopener"><span class="btn-ic"><svg class="icf" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M4.5 3.2v17.6c0 .4.4.6.7.4l14-8.8c.3-.2.3-.6 0-.8l-14-8.8c-.3-.2-.7 0-.7.4z"/></svg></span>{{ __('landing.btn_android') }}</a></div></div></div></div>


</div>

                <div class="modal fade" id="pickupMapModal" tabindex="-1" aria-labelledby="pickupMapModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">{{ __('landing.modal_pickup') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body p-0">
                        <div id="pickupMap"></div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Drop Map Modal -->
                <div class="modal fade" id="dropMapModal" tabindex="-1" aria-labelledby="dropMapModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">{{ __('landing.modal_drop') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body p-0">
                        <div id="dropMap"></div>
                      </div>
                    </div>
                  </div>
                </div>
                
                
                <!-- Phone & OTP Modal -->
                <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="otpModalLabel">{{ __('landing.otp_title') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                
                        <!-- Phone input step -->
                        <div id="phoneStep">
                          <label for="phoneInput" class="form-label">{{ __('landing.otp_phone_label') }}</label>
                          <input type="text" class="form-control" id="phoneInput" maxlength="8" placeholder="{{ __('landing.ph_phone') }}">
                          <div class="mt-3">
                            <button class="btn btn-warning w-100" onclick="sendOTP()">{{ __('landing.btn_send_otp') }}</button>
                          </div>
                        </div>
                
                        <!-- OTP input step -->
                        <div id="otpStep" class="d-none">
                          <label for="otpInput" class="form-label">{{ __('landing.otp_code_label') }}</label>
                          <input type="text" class="form-control" id="otpInput" maxlength="6" placeholder="{{ __('landing.ph_otp') }}">
                          <div class="mt-3">
                            <button class="btn btn-success w-100" onclick="verifyOTP()">{{ __('landing.btn_verify_otp') }}</button>
                          </div>
                        </div>
                
                      </div>
                    </div>
                  </div>
                </div>



@verbatim
                <!-- Scripts -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
                <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                
                <script>
                  function selectVehicle(el) {
                    document.querySelectorAll('.vehicle-option').forEach(opt => opt.classList.remove('selected'));
                    el.classList.add('selected');
                    document.getElementById('vehicleType').value = el.getAttribute('data-value');
                  }
                </script>

                
                <script>
                  let pickupMap, dropMap, pickupMarker, dropMarker;
                
                  function openMap(type) {
                    if (type === 'pickup') {
                      const modal = new bootstrap.Modal(document.getElementById('pickupMapModal'));
                      modal.show();
                      setTimeout(() => {
                        if (!pickupMap) {
                          pickupMap = L.map('pickupMap').setView([23.5880, 58.3829], 7);
                          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(pickupMap);
                
                          pickupMap.on('click', async function (e) {
                            const lat = e.latlng.lat.toFixed(6);
                            const lng = e.latlng.lng.toFixed(6);
                
                            if (pickupMarker) pickupMap.removeLayer(pickupMarker);
                            pickupMarker = L.marker(e.latlng).addTo(pickupMap);
                
                            const address = await getAddressFromCoords(lat, lng);
                            document.getElementById('pickupAddress').value = address;
                            document.getElementById('pickupLat').value = lat;
                            document.getElementById('pickupLng').value = lng;
                
                            bootstrap.Modal.getInstance(document.getElementById('pickupMapModal')).hide();
                            checkIfBothSelected();
                          });
                        }
                      }, 200);
                    } else {
                      const modal = new bootstrap.Modal(document.getElementById('dropMapModal'));
                      modal.show();
                      setTimeout(() => {
                        if (!dropMap) {
                          dropMap = L.map('dropMap').setView([23.5880, 58.3829], 7);
                          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(dropMap);
                
                          dropMap.on('click', async function (e) {
                            const lat = e.latlng.lat.toFixed(6);
                            const lng = e.latlng.lng.toFixed(6);
                
                            if (dropMarker) dropMap.removeLayer(dropMarker);
                            dropMarker = L.marker(e.latlng).addTo(dropMap);
                
                            const address = await getAddressFromCoords(lat, lng);
                            document.getElementById('dropAddress').value = address;
                            document.getElementById('dropLat').value = lat;
                            document.getElementById('dropLng').value = lng;
                
                            bootstrap.Modal.getInstance(document.getElementById('dropMapModal')).hide();
                            checkIfBothSelected();
                          });
                        }
                      }, 200);
                    }
                  }
                
                  async function getAddressFromCoords(lat, lng) {
                    try {
                      const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`);
                      const data = await response.json();
                      return data.display_name || `${lat}, ${lng}`;
                    } catch (e) {
                      return `${lat}, ${lng}`;
                    }
                  }
                
                  function checkIfBothSelected() {
                    const pickupLat = document.getElementById('pickupLat').value;
                    const dropLat = document.getElementById('dropLat').value;
                
                    if (pickupLat && dropLat) {
                      document.getElementById('nextStep').classList.remove('d-none');
                    }
                  }
                </script>
                
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                    $(document).ready(function () {
                      // Load main services
                      $.get("https://eshhun.om/api/get-service", function (res) {
                        if (res.is_succeeded && res.response_data) {
                          let mainHtml = '';
                          res.response_data.forEach(service => {
                            mainHtml += `
                              <div class="vehicle-option" data-id="${service.id}" data-name="${service.name}">
                                <img src="${service.image_url}" alt="${service.name}">
                                <span>${service.name}</span>
                              </div>
                            `;
                          });
                          $('#mainServiceContainer').html(mainHtml);
                        }
                      });
                    
                      // Handle main service click
                    // Handle main service click
                    $(document).on('click', '#mainServiceContainer .vehicle-option', function () {
                      const id = $(this).data('id');
                      const name = $(this).data('name');
                    
                      // Set selected style
                      $('#mainServiceContainer .vehicle-option').removeClass('active');
                      $(this).addClass('active');
                    
                      // Set hidden field
                      $('#vehicleType').val(id);
                    
                      // Load sub-services
                      $.get(`https://eshhun.om/api/get-sub-service/${id}`, function (res) {
                        if (res.is_succeeded && res.response_data.length > 0) {
                          let subHtml = '';
                          res.response_data.forEach(sub => {
                            subHtml += `
                              <div class="vehicle-option sub-option" data-id="${sub.id}" data-name="${sub.name}">
                                <img src="${sub.image_url}" alt="${sub.name}">
                                <span>${sub.name}</span>
                              </div>
                            `;
                          });
                          $('#subServiceContainer').html(subHtml);
                        } else {
                          $('#subServiceContainer').html('<p>No sub services found.</p>');
                        }
                      });
                    });
                    
                    // Handle sub-service (sub vehicle) click & update amount
                    $(document).on('click', '#subServiceContainer .vehicle-option', function () {
                      const subId = $(this).data('id');
                      $('#subServiceContainer .vehicle-option').removeClass('active');
                      $(this).addClass('active');
                    
                      $('#subVehicleType').val(subId);
                    
                      if (verified) {
                        updatePriceEstimate(); // <-- This triggers price refresh
                      }
                    });
    
                    
                     $(document).on('click', '#subServiceContainer .vehicle-option', function () {
                      $('#subServiceContainer .vehicle-option').removeClass('active');
                      $(this).addClass('active');
                      const subServiceId = $(this).data('id');
                      $('#subVehicleType').val(subServiceId);
                
                      // Fetch Load Types after sub-service is selected
                      fetchLoadTypes(subServiceId);
                    });
                  });
                </script>
                
              <script>
                  // Fetch load types function remains unchanged
                  function fetchLoadTypes(subServiceId) {
                    const dropdown = document.getElementById('loadTypeDropdown');
                    console.log(`Fetching load types for subServiceId: ${subServiceId}`);
                    
                    dropdown.innerHTML = '<option value="">Loading...</option>';
                  
                    fetch(`https://eshhun.om/api/riderequest-load-type/${subServiceId}`)
                      .then(response => {
                        console.log('API response received');
                        return response.json();
                      })
                      .then(data => {
                        console.log('Parsed response:', data);
                        dropdown.innerHTML = '<option value="">Select Load Type</option>';
                  
                        if (data.is_succeeded && data.response_data && Array.isArray(data.response_data.load_types)) {
                          console.log(`Found ${data.response_data.load_types.length} load types`);
                          data.response_data.load_types.forEach(item => {
                            console.log(`Appending option: ${item.type_en} (ID: ${item.id})`);
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.textContent = item.type_en;
                            dropdown.appendChild(option);
                          });
                        } else {
                          console.warn('No load types found or unexpected data format');
                          dropdown.innerHTML = '<option value="">No Load Types Found</option>';
                        }
                      })
                      .catch(error => {
                        console.error('Error fetching load types:', error);
                        dropdown.innerHTML = '<option value="">Failed to Load</option>';
                      });
                  }
                </script>
                
               <script>
                  let phone = "";
                  let otp = "";
                  let verified = false;
                
                  // Check if user is already verified from localStorage (1-day cache)
                  document.addEventListener("DOMContentLoaded", function () {
                    const cache = JSON.parse(localStorage.getItem("riderUser"));
                    if (cache && cache.expires_at && Date.now() < cache.expires_at) {
                      verified = true;
                      phone = cache.user.contact_number;
                      console.log("User already verified.");
                      updatePriceEstimate(); // Show price immediately
                    } else {
                      localStorage.removeItem("riderUser");
                      console.log("OTP verification required.");
                    }
                  });
                
                  // Intercept form submit
                  document.querySelector('.transport-request').addEventListener('submit', function (e) {
                    if (!verified) {
                      e.preventDefault();
                      const otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
                      otpModal.show();
                    }
                  });
                
                  function sendOTP() {
                    let phoneInput = document.getElementById("phoneInput").value.trim();
                    phoneInput = phoneInput.replace(/\D/g, '');
                
                    if (!/^\d{8}$/.test(phoneInput)) {
                      alert("Please enter a valid 8-digit phone number.");
                      return;
                    }
                
                    phone = phoneInput;
                
                    const payload = {
                      contact_number: phone,
                      user_type: 'rider'
                    };
                
                    fetch('https://eshhun.om/api/send-otp', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify(payload)
                    })
                      .then(async response => {
                        const data = await response.json();
                        if (data.is_succeeded === true) {
                          document.getElementById("phoneStep").classList.add("d-none");
                          document.getElementById("otpStep").classList.remove("d-none");
                          console.log("OTP for testing:", data.response_data?.otp); // Remove in production
                        } else {
                          alert(data.error_description || "Failed to send OTP.");
                        }
                      });
                  }
                
                  function verifyOTP() {
                    otp = document.getElementById("otpInput").value.trim();
                    if (!/^\d{4,6}$/.test(otp)) {
                      alert("Invalid OTP format.");
                      return;
                    }
                
                    fetch('https://eshhun.om/api/verify-otp', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify({ contact_number: phone, otp: otp })
                    })
                      .then(res => res.json())
                      .then(data => {
                        if (data.is_succeeded) {
                          verified = true;
                
                          // Store session for 1 day
                          const cache = {
                            user: data.response_data.user,
                            token: data.response_data.token,
                            profile_image: data.response_data.profile_image,
                            expires_at: Date.now() + 24 * 60 * 60 * 1000
                          };
                          localStorage.setItem("riderUser", JSON.stringify(cache));
                
                          updatePriceEstimate(); // Refresh total price
                          bootstrap.Modal.getInstance(document.getElementById('otpModal')).hide();
                        } else {
                          alert(data.error_description || "OTP verification failed.");
                        }
                      })
                      .catch(err => {
                        console.error("Verify OTP error:", err);
                        alert("Error verifying OTP.");
                      });
                  }
                
                //   function updatePriceEstimate() {
                //     const pickupLat = $('#pickupLat').val();
                //     const pickupLng = $('#pickupLng').val();
                //     const dropLat = $('#dropLat').val();
                //     const dropLng = $('#dropLng').val();
                //     const serviceId = $('#subVehicleType').val();
                //     const helperCount = parseInt($('#helperCount').val()) || 0;
                
                //     if (!pickupLat || !pickupLng || !dropLat || !dropLng || !serviceId) return;
                
                //     fetch('https://eshhun.om/api/estimate-price-time', {
                //       method: 'POST',
                //       headers: { 'Content-Type': 'application/json' },
                //       body: JSON.stringify({
                //         pick_lat: pickupLat,
                //         pick_lng: pickupLng,
                //         drop_lat: dropLat,
                //         drop_lng: dropLng,
                //         helper_count: helperCount
                //       })
                //     })
                //       .then(res => res.json())
                //       .then(data => {
                //         if (data.is_succeeded && Array.isArray(data.response_data.data)) {
                //           const match = data.response_data.data.find(item => parseInt(item.service_id) === parseInt(serviceId));
                //           if (match) {
                            
                //               const totalHelperFee = parseFloat(match.total_helper_fee || 0);
                //               estimatedHelperFee = totalHelperFee; // Store it for later use
                              
                //             const total = (parseFloat(match.total_amount || 0) + parseFloat(match.total_helper_fee || 0)).toFixed(3);
                //             $('.transport-request button[type="submit"]').text(`${total} OMR`);
                //             $('#estimatedPrice').text(`Estimated: ${total} OMR`);
                //           }
                //         } else {
                //           console.warn("Estimate failed", data);
                //         }
                //       })
                //       .catch(err => console.error("Estimate API Error:", err));
                //   }
                
                function calculateDistanceAndTime(pickupLat, pickupLng, dropLat, dropLng) {
                  const R = 6371; // km
                  const dLat = (dropLat - pickupLat) * Math.PI / 180;
                  const dLng = (dropLng - pickupLng) * Math.PI / 180;
                  const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                            Math.cos(pickupLat * Math.PI / 180) * Math.cos(dropLat * Math.PI / 180) *
                            Math.sin(dLng / 2) * Math.sin(dLng / 2);
                  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                  const distanceKm = R * c;
                  const timeSeconds = (distanceKm / 40) * 3600; // Assuming 40 km/h speed
                
                  return {
                    distanceInUnit: distanceKm.toFixed(2),
                    dropoffDistanceInMeters: Math.round(distanceKm * 1000),
                    dropoffTimeInSeconds: Math.round(timeSeconds)
                  };
                }

                
                function updatePriceEstimate() {
                          const pickupLat = $('#pickupLat').val();
                          const pickupLng = $('#pickupLng').val();
                          const dropLat = $('#dropLat').val();
                          const dropLng = $('#dropLng').val();
                          const serviceId = $('#subVehicleType').val();
                          const helperCount = parseInt($('#helperCount').val()) || 0;
                        
                          // These 3 must exist in the DOM (can be hidden inputs or map-calculated values)
                        //   const distanceInUnit = $('#distanceInUnit').val(); // e.g., 2.5
                        //   const dropoffDistanceInMeters = $('#dropoffDistanceInMeters').val(); // e.g., 2500
                        //   const dropoffTimeInSeconds = $('#dropoffTimeInSeconds').val(); // e.g., 600
                          
                        
                          if (!pickupLat || !pickupLng || !dropLat || !dropLng || !serviceId) return;
                          
                          const {
                            distanceInUnit,
                            dropoffDistanceInMeters,
                            dropoffTimeInSeconds
                          } = calculateDistanceAndTime(pickupLat, pickupLng, dropLat, dropLng);
                        
                          console.log("Calculated:", {
                            distanceInUnit,
                            dropoffDistanceInMeters,
                            dropoffTimeInSeconds
                          });
                        
                        const formData = new FormData();
                        formData.append("pick_lat", pickupLat);
                        formData.append("pick_lng", pickupLng);
                        formData.append("drop_lat", dropLat);
                        formData.append("drop_lng", dropLng);
                        formData.append("helper_count", helperCount);
                        formData.append("distance_in_unit", distanceInUnit);
                        formData.append("dropoff_distance_in_meters", dropoffDistanceInMeters);
                        formData.append("dropoff_time_in_seconds", dropoffTimeInSeconds);
                        
                        fetch('https://eshhun.om/api/estimate-price-time', {
                          method: 'POST',
                          body: formData
                        })
                          
                            .then(res => res.json())
                            .then(data => {
                                    console.log("Full API response from estimate-price-time:", data);

                              if (data.is_succeeded && Array.isArray(data.response_data.data)) {
                                const match = data.response_data.data.find(item => parseInt(item.service_id) === parseInt(serviceId));
                                if (match) {
                                  const totalHelperFee = parseFloat(match.total_helper_fee || 0);
                                  estimatedHelperFee = totalHelperFee;
                                    
                                    console.log("API total_amount:", match.total_amount);
                                    
                         
                                  const total = (parseFloat(match.total_amount || 0) + totalHelperFee).toFixed(3);
                                  $('.transport-request button[type="submit"]').text(`${total} OMR`);
                                  $('#estimatedPrice').text(`Estimated: ${total} OMR`);
                                  
                                    console.log("Sending payload to estimate API:", {
                                      pick_lat: pickupLat,
                                      pick_lng: pickupLng,
                                      drop_lat: dropLat,
                                      drop_lng: dropLng,
                                      helper_count: helperCount,
                                      distance_in_unit: distanceInUnit,
                                      dropoff_distance_in_meters: dropoffDistanceInMeters,
                                      dropoff_time_in_seconds: dropoffTimeInSeconds
                                    });
                                }
                              } else {
                                console.warn("Estimate failed", data);
                              }
                            })
                            .catch(err => console.error("Estimate API Error:", err));
                    }
                    
                  
                 

                  // Helper input change
                  $('#helperCount').on('input', function () {
                    updatePriceEstimate();
                  });
                
                  // Sub-service selection
                  $(document).on('click', '#subServiceContainer .vehicle-option', function () {
                    const subId = $(this).data('id');
                    $('#subServiceContainer .vehicle-option').removeClass('active');
                    $(this).addClass('active');
                    $('#subVehicleType').val(subId);
                    updatePriceEstimate();
                  });
                
                  // Main service loads sub services
                  $(document).on('click', '#mainServiceContainer .vehicle-option', function () {
                    const id = $(this).data('id');
                    $('#mainServiceContainer .vehicle-option').removeClass('active');
                    $(this).addClass('active');
                    $('#vehicleType').val(id);
                
                    $.get(`https://eshhun.om/api/get-sub-service/${id}`, function (res) {
                      if (res.is_succeeded && res.response_data.length > 0) {
                        let subHtml = '';
                        res.response_data.forEach(sub => {
                          subHtml += `
                            <div class="vehicle-option" data-id="${sub.id}" data-name="${sub.name}">
                              <img src="${sub.image_url}" alt="${sub.name}">
                              <span>${sub.name}</span>
                            </div>
                          `;
                        });
                        $('#subServiceContainer').html(subHtml);
                      } else {
                        $('#subServiceContainer').html('<p>No sub services found.</p>');
                      }
                    });
                  });
                
                  // Load Types (optional use)
                  function fetchLoadTypes(subServiceId) {
                    const dropdown = document.getElementById('loadTypeDropdown');
                    dropdown.innerHTML = '<option value="">Loading...</option>';
                
                    fetch(`https://eshhun.om/api/riderequest-load-type/${subServiceId}`)
                      .then(response => response.json())
                      .then(data => {
                        dropdown.innerHTML = '<option value="">Select Load Type</option>';
                        if (data.is_succeeded && data.response_data && Array.isArray(data.response_data.load_types)) {
                          data.response_data.load_types.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.textContent = item.type_en;
                            dropdown.appendChild(option);
                          });
                        } else {
                          dropdown.innerHTML = '<option value="">No Load Types Found</option>';
                        }
                      })
                      .catch(error => {
                        console.error('Error fetching load types:', error);
                        dropdown.innerHTML = '<option value="">Failed to Load</option>';
                      });
                  }
                </script>
                
                
                <script>
                document.addEventListener("DOMContentLoaded", function () {
                  const cache = JSON.parse(localStorage.getItem("riderUser"));
                  if (cache && cache.expires_at && Date.now() < cache.expires_at) {
                    const user = cache.user;
                    const fullName = `${user.first_name} ${user.last_name}`;
                    document.getElementById("userNameDisplay").textContent = fullName;
                  }
                });
                </script>


                
                <script>
                  // Hide logout button if user is not verified
                  document.addEventListener("DOMContentLoaded", function () {
                    const user = JSON.parse(localStorage.getItem("riderUser"));
                    const logoutBtn = document.getElementById("logoutBtn");
                
                    if (!user || !user.token) {
                      // No user or no token = not verified
                      logoutBtn.style.display = "none";
                    }
                  });
                
                  function logoutUser() {
                    localStorage.removeItem("riderUser");
                    location.reload();
                  }
                </script>

                
                <script>
                document.querySelector('.transport-request').addEventListener('submit', function (e) {
                  e.preventDefault();
                
                  const session = JSON.parse(localStorage.getItem('riderUser'));
                  if (!session || !session.token || Date.now() > session.expires_at) {
                    alert("Session expired. Please verify your phone number again.");
                    return;
                  }
                  
                  function getCurrentDateTime() {
                      const now = new Date();
                      const year = now.getFullYear();
                      const month = String(now.getMonth() + 1).padStart(2, '0');
                      const day = String(now.getDate()).padStart(2, '0');
                      const hours = String(now.getHours()).padStart(2, '0');
                      const minutes = String(now.getMinutes()).padStart(2, '0');
                      const seconds = String(now.getSeconds()).padStart(2, '0');
                      return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
                    }
                
                  const userId = session.user.id;
                  const token = session.token;
                
                  const data = {
                    rider_id: userId,
                    service_id: $('#vehicleType').val(),
                    start_latitude: $('#pickupLat').val(),
                    start_longitude: $('#pickupLng').val(),
                    start_address: $('#pickupAddress').val(),
                    end_latitude: $('#dropLat').val(),
                    end_longitude: $('#dropLng').val(),
                    end_address: $('#dropAddress').val(),
                    status: 'pending',
                    payment_type: 'cash_wallet',
                    load_type_id: $('#loadTypeDropdown').val(),
                    good_value: $('#value').val(),
                    total_amount: $('.transport-request button[type="submit"]').text().replace('OMR', '').trim(),
                    sub_service_id: $('#subVehicleType').val(),
                    helper_count: parseInt($('#helperCount').val()) || 0,
                    total_helper_fee: estimatedHelperFee,
                    datetime: getCurrentDateTime()
                  };
                
                  console.log("Submitting ride request:", data);
                
                  fetch('https://eshhun.om/api/save-riderequest', {
                    method: 'POST',
                    headers: {
                      'Authorization': `Bearer ${token}`,
                      'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                  })
                  .then(res => res.json())
                  .then(response => {
                    if (response.is_succeeded) {
                      alert("Transport request submitted successfully!");
                      window.location.reload();
                    } else {
                      alert(response.error_description || "Failed to submit request.");
                    }
                  })
                  .catch(error => {
                    console.error("Ride request error:", error);
                    alert("An error occurred while submitting your request.");
                  });
                });
                </script>






                
                <!-- Optional CSS to highlight selected vehicle -->
                <style>
                  .vehicle-option.selected {
                    border: 2px solid #007bff;
                    background-color: #e9f7fe;
                  }
                  .vehicle-option {
                    display: inline-block;
                    text-align: center;
                    margin: 10px;
                    cursor: pointer;
                    border: 1px solid #ccc;
                    padding: 10px;
                    border-radius: 5px;
                  }
                  .vehicle-option img {
                    width: 50px;
                    height: 50px;
                  }
                  .vehicle-option span {
                    display: block;
                    margin-top: 5px;
                    color:#000;
                  }
                  
                  .vehicle-option.active {
                      border: 2px solid #28a745; /* Bootstrap green */
                      background-color: #e6ffe6; /* light green background */
                      box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
                      transform: scale(1.05);
                      transition: 0.2s;
                    }
                    
                    table.table.table-bordered tr th, table.table.table-bordered tr th{
                        background: #000000 !important;
                        color: #fff;
                    }
                    td {
                        background: #000000 !important;
                        color: #fff !important;
                    }
                    
                    table.table.table-bordered {
                        border-radius: 23px !important;
                        border-color: #232323;
                    }
                    
                    span.status {
                      color: #fff;
                      padding: 3px 7px;
                      border-radius: 5px;
                      font-size: 0.875rem;
                      text-transform: capitalize;
                      display: inline-block;
                    }
                    
                    /* Status-specific colors */
                    .status.pending {
                      background-color: orange;
                    }
                    
                    .status.accepted {
                      background-color: #ffc107; /* Bootstrap yellow */
                      color: #000;
                    }
                    
                    .status.arrived {
                      background-color: #0d6efd; /* Bootstrap blue */
                    }
                    
                    .status.completed {
                      background-color: #28a745; /* Bootstrap green */
                    }
                    
                    .status.canceled {
                      background-color: red;
                    }
                    
                    .card-home-achievement-text {
                        color: #fff;
                    }
                    
                    .card-home-achievement-number {
                        color: #fff;
                    }
                    
                   
                    
                   
                    
                    @media (min-width: 320px) and (max-width: 480px) {
                    
                        .w-layout-grid.home-achievements-grid {
                            margin: auto !important;
                            position: relative;
                            right: 57px;
                            width: 75%;
                        }
                        
                        h2.title.home-achievements {
                            text-align: left;
                        }
                        
                        p.paragraph.home-achievements {
                            text-align: left;
                            padding-right: 126px;
                        }
                    
                    }
                    
                      .home-achievements-wrapper {
                           
                            display: block;
                        }
                    
                    
                    .home-achievements-grid {
                      display: grid;
                      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                      gap: 20px;
                    }
                    
                    
                    #vertical-tab {
                      padding: 0px 0;
                    }
                    #vertical-tab .vertical-tab-wrapper {
                      box-shadow: 0px 0px 5.88px 0.12px rgba(0, 0, 0, 0.14);
                      background: #282828;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab .each-tab {
                      padding: 15px 30px;
                      background-color: #000000;
                      position: relative;
                      cursor: pointer;
                      font-size: 0;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab .each-tab .title {
                      font-size: 1rem;
                      font-family: "Source Sans Pro", sans-serif;
                      font-weight: 600;
                      display: inline-block;
                      vertical-align: middle;
                      width: 70%;
                      line-height: 1.2;
                      color: #fff;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab .each-tab.active {
                      background-color: #282828;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab .each-tab.active .title {
                      color: #ffb11c;
                    }
                    
                    #vertical-tab .vertical-tab-wrapper .vertical-tab-content {
                      display: none;
                      padding: 35px 45px 15px 25px;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab-content h3 {
                      font-size: 2.25rem;
                      font-family: "Source Sans Pro", sans-serif;
                      font-weight: 700;
                      line-height: 1;
                      color: #1c2a51;
                      margin: 0 0 30px;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab-content p {
                      font-size: 1.125rem;
                      font-family: "Source Sans Pro", sans-serif;
                      font-weight: 400;
                      color: #1c2a51;
                      line-height: 1.4;
                      font-size: 1rem;
                      color: #333333;
                      margin: 0 0 30px;
                    }
                    #vertical-tab .vertical-tab-wrapper .vertical-tab-content.active {
                      display: block;
                    }
                    #vertical-tab .mobile-vertical-tab {
                      display: none;
                      position: relative;
                      box-shadow: 0px 0px 5.88px 0.12px rgba(0, 0, 0, 0.14);
                    }
                    #vertical-tab .mobile-vertical-tab .vertical-tab-header .each-tab-header .each-tab {
                      padding: 16px;
                      background-color: #5d9ccc;
                      border-bottom: 1px solid #fff;
                      position: relative;
                      text-align: center;
                    }
                    #vertical-tab .mobile-vertical-tab .vertical-tab-header .each-tab-header .each-tab .title {
                      font-size: 1.375rem;
                      font-family: "Source Sans Pro", sans-serif;
                      font-weight: 600;
                      line-height: 1.1;
                      color: #f7dd4b;
                    }

                   
                    h5.sub-title {
                        font-size: 12px;
                    }
                    
                    @media (min-width: 320px) and (max-width: 480px) {
  
                          .vertical-tab, div#tab9 {
                            /* width: 80%; */
                            position: relative;
                            right: 60px;
                        }

                      
                    }
                    
                </style>
                
@endverbatim
                <div id="rideRequestSection" style="display: none;">
                      <h4>{{ __('landing.rides_title') }}</h4>
                    
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th hidden>{{ __('landing.th_id') }}</th>
                            <th hidden>{{ __('landing.th_start') }}</th>
                            <th hidden>{{ __('landing.th_end') }}</th>
                            <th>{{ __('landing.th_status') }}</th>
                            <th>{{ __('landing.th_total') }}</th>
                            <th>{{ __('landing.th_date') }}</th>
                          </tr>
                        </thead>
                        <tbody id="rideRequestTableBody"></tbody>
                      </table>
                    
                      <nav>
                        <ul class="pagination" id="paginationControls" hidden></ul>
                      </nav>
                    </div>
@verbatim

                
              <script>
                document.addEventListener('DOMContentLoaded', function () {
                  const session = JSON.parse(localStorage.getItem('riderUser'));
                  const section = document.getElementById('rideRequestSection');
                
                  if (!session || !session.token || !session.user || Date.now() > session.expires_at) return;
                
                  section.style.display = 'block';
                  const riderId = session.user.id;
                  let currentPage = 1;
                
                  function fetchRideRequests(page = 1) {
                    fetch(`https://eshhun.om/api/riderequest-list?per_page=10&rider_id=${riderId}&page=${page}`, {
                      method: 'GET',
                      headers: {
                        'Authorization': 'Bearer ' + session.token,
                        'Content-Type': 'application/json'
                      }
                    })
                    .then(res => res.json())
                    .then(data => {
                      if (data.is_succeeded) {
                        renderRequests(data.response_data.data);
                        renderPagination(data.response_data.pagination);
                      }
                    })
                    .catch(err => console.error('Fetch error:', err));
                  }
                
                  function renderRequests(rides) {
                    const tbody = document.getElementById('rideRequestTableBody');
                    tbody.innerHTML = rides.map(ride => `
                      <tr>
                        <td hidden>${ride.id}</td>
                        <td hidden>${ride.start_address}</td>
                        <td hidden>${ride.end_address}</td>
                        <td><span class="status ${ride.status.toLowerCase()}">${ride.status}</span></td>
                        <td>${ride.total_amount}</td>
                        <td>${ride.datetime}</td>
                      </tr>
                    `).join('');
                  }
                
                  function renderPagination(pagination) {
                    const pag = document.getElementById('paginationControls');
                    pag.innerHTML = '';
                
                    for (let i = 1; i <= pagination.totalPages; i++) {
                      const li = document.createElement('li');
                      li.classList.add('page-item', i === pagination.currentPage ? 'active' : '');
                      li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                      li.addEventListener('click', (e) => {
                        e.preventDefault();
                        currentPage = i;
                        fetchRideRequests(currentPage);
                      });
                      pag.appendChild(li);
                    }
                  }
                
                  fetchRideRequests(currentPage);
                });
                </script>
@endverbatim

@endsection
