@extends('layouts.landing')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

  <style>
    #pickupMap, #dropMap {
      height: 400px;
      width: 100%;
    }
    
    div#services {
        padding-top: 0px;
        padding-bottom: 0px;
    }
    
   
    input {
    font-size: 14px !important;
    }
    
    h5.modal-title {
    color: #333 !important;
    }
    
    form.transport-request {
        background: #fffcfc17;
        padding: 40px;
        border-radius: 12px;
        margin-bottom: 40px;
    }
    
    form.transport-request label{
        color:#fff;
    }
    
     .vehicle-scroll {
        display: flex;
        overflow-x: auto;
        gap: 1rem;
        padding-bottom: 10px;
      }
  
  
  @media (min-width: 320px) and (max-width: 480px) {
      
      
      .header-logo {
        max-width: 50px !important;
    }
  
    .vehicle-scroll {
        display: flow !important;
        overflow-x: auto;
        gap: 1rem;
        padding-bottom: 10px;
      }
      
       img.image.home-hero {
        background: #272727;
        border-radius: 30px;
    }
    
        .nav-menu {
        border: 1px solid var(--neutral-300);
        background-color: #000000;
            
        }
   
  
 }

  .vehicle-option {
    cursor: pointer;
    border: 2px solid #ccc;
    border-radius: 10px;
    min-width: 120px;
    text-align: center;
    padding: 10px;
    transition: all 0.3s ease;
  }

  .vehicle-option.selected {
    border-color: #0d6efd;
    background-color: #e7f1ff;
  }

  .vehicle-option img {
    width: 60px;
    height: 60px;
    object-fit: contain;
    margin-bottom: 8px;
  }

  .vehicle-option span {
    display: block;
    font-weight: 500;
  }
  
  .vehicle-scroll {
      display: flex;
      overflow-x: auto;
      gap: 1rem;
      padding-bottom: 10px;
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none;  /* Internet Explorer 10+ */
    }
    
    .vehicle-scroll::-webkit-scrollbar {
      display: none; /* Chrome, Safari, Opera */
    }
    
    .vehicle-option.active span{
        color:#000 !important;
    }
    
    .vehicle-option {
        background: #fff !important;
    }
    
    .home-achievements-content {
    min-width: 458px;
    max-width: 100%;
}

/*img.image.home-hero {*/
/*    background: #272727;*/
/*    padding: 40px;*/
/*    border-radius: 30px;*/
/*}  */
  </style>

  <div data-w-id="ee66bade-55fe-b19a-4c7f-34e218c66fb2" class="section home-hero" id="home">
      <div class="container-default home-hero w-container">
        <div class="home-hero-wrapper">
          <div class="home-hero-content">
            <!--<h1 data-w-id="03394d4c-e7c1-e58b-b865-8094a937b6ac" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0">Effortless Transport & Logistics at Your Fingertips</h1>-->
            <!--<p data-w-id="23fb7eef-2a62-4fb6-f069-fb30d03803ae" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="paragraph-large home-hero">Whether you’re a driver looking for opportunities or a user in need of reliable transport and logistics services, Eshhun brings it all together in one app.</p>-->
            

                <div class="">
                  <h3>Make Transport Request </h3>
                  <br>
                <button id="logoutBtn" onclick="logoutUser()">Logout</button>

                  <!--<form class="transport-request">-->
                      
                
                    <!-- Pickup -->
                  <!--  <div class="mb-3">-->
                    
                  <!--      <div class="input-group">-->
                  <!--        <span class="input-group-text">-->
                  <!--          <i class="bi bi-geo-alt-fill"></i>-->
                  <!--        </span>-->
                  <!--        <input type="text" class="form-control" placeholder="Choose pickup address on map" id="pickupAddress" readonly onclick="openMap('pickup')">-->
                  <!--      </div>-->
                  <!--  </div>-->
                  <!--  <div class="row mb-3">-->
                  <!--    <div class="col">-->
                  <!--      <input type="hidden" class="form-control" id="pickupLat" placeholder="Latitude" readonly>-->
                  <!--    </div>-->
                  <!--    <div class="col">-->
                  <!--      <input type="hidden" class="form-control" id="pickupLng" placeholder="Longitude" readonly>-->
                  <!--    </div>-->
                  <!--  </div>-->
                
                    <!-- Drop -->
                  <!--  <div class="mb-3">-->
                  <!--      <div class="input-group">-->
                  <!--        <span class="input-group-text">-->
                  <!--          <i class="bi bi-geo-alt-fill"></i> <!-- Bootstrap Icon -->-->
                  <!--        </span>-->
                  <!--        <input type="text" class="form-control" placeholder="Choose drop address on map" id="dropAddress" readonly onclick="openMap('drop')">-->
                  <!--      </div>                    -->
                  <!--  </div>-->
                  <!--  <div class="row mb-3">-->
                  <!--    <div class="col">-->
                  <!--      <input type="hidden" class="form-control" id="dropLat" placeholder="Latitude" readonly>-->
                  <!--    </div>-->
                  <!--    <div class="col">-->
                  <!--      <input type="hidden" class="form-control" id="dropLng" placeholder="Longitude" readonly>-->
                  <!--    </div>-->
                  <!--  </div>-->
                
                    <!-- Next Step: Vehicle & Weight -->
                  <!--  <div id="nextStep" class="d-none mt-4">-->

                  <!--   <div class="mb-3">-->
                  <!--        <label class="form-label">Vehicle Type</label>-->
                  <!--        <div id="mainServiceContainer" class="vehicle-scroll"></div>-->
                  <!--        <input type="hidden" id="vehicleType" name="vehicleType" required>-->
                  <!--      </div>-->
                        
                  <!--      <div class="mb-3">-->
                  <!--        <label class="form-label">Sub Vehicle Type</label>-->
                  <!--        <div id="subServiceContainer" class="vehicle-scroll"></div>-->
                  <!--        <input type="hidden" id="subVehicleType" name="subVehicleType" required>-->
                  <!--      </div>-->
                        
                  <!--      <div class="mb-3">-->
                  <!--        <label for="helperCount" class="form-label">Number of Helpers</label>-->
                  <!--        <input type="number" class="form-control" id="helperCount" min="0" value="0">-->
                  <!--      </div>-->
                        

                  <!--      <div class="mb-3">-->
                  <!--        <label class="form-label">Load Type</label>-->
                  <!--        <select id="loadTypeDropdown" class="form-select" required>-->
                  <!--          <option value="">Select Load Type</option>-->
                  <!--        </select>-->
                  <!--      </div>-->

                
                  <!--    <div class="mb-3">-->
                  <!--      <label for="weight" class="form-label">Value (OMR)</label>-->
                  <!--      <input type="number" class="form-control" id="value" placeholder="Good Value" required>-->
                  <!--    </div>-->
                      
                  <!--    <p id="estimatedPrice" hidden>Estimated: -</p>-->

                 
                
                  <!--    <button type="submit" class="btn btn-primary" style="color: #ffffff; background: #ffb11c; border: none;">Submit Request</button>-->
                  <!--  </div>-->
                
                  <!--</form>-->
                  <div class="container py-4">
                  <form class="transport-request">
                
                    <!-- Pickup -->
                    <div class="mb-3">
                      <label class="form-label">Pickup Location</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                        <input type="text" class="form-control" placeholder="Choose pickup address on map" id="pickupAddress" readonly onclick="openMap('pickup')">
                      </div>
                    </div>
                
                    <input type="hidden" class="form-control" id="pickupLat">
                    <input type="hidden" class="form-control" id="pickupLng">
                
                    <!-- Drop -->
                    <div class="mb-3">
                      <label class="form-label">Drop Location</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                        <input type="text" class="form-control" placeholder="Choose drop address on map" id="dropAddress" readonly onclick="openMap('drop')">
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
                        <label class="form-label">Vehicle Type</label>
                        <div id="mainServiceContainer" class="vehicle-scroll"></div>
                        <input type="hidden" id="vehicleType" name="vehicleType">
                      </div>
                
                      <!-- Sub Vehicle Type -->
                      <div class="mb-3">
                        <label class="form-label">Sub Vehicle Type</label>
                        <div id="subServiceContainer" class="vehicle-scroll"></div>
                        <input type="hidden" id="subVehicleType" name="subVehicleType">
                      </div>
                
                      <!-- Helpers -->
                      <div class="mb-3">
                        <label for="helperCount" class="form-label">Number of Helpers</label>
                        <input type="number" class="form-control" id="helperCount" min="0" value="0">
                      </div>
                
                      <!-- Load Type -->
                      <div class="mb-3">
                        <label class="form-label">Load Type</label>
                        <select id="loadTypeDropdown" class="form-select">
                          <option value="">Select Load Type</option>
                        </select>
                      </div>
                
                      <!-- Value -->
                      <div class="mb-3">
                        <label for="value" class="form-label">Value (OMR)</label>
                        <input type="number" class="form-control" id="value" placeholder="Goods Value">
                      </div>
                
                      <!-- Estimated Price -->
                      <p id="estimatedPrice" class="fw-bold text-primary" hidden>Estimated: -</p>
                
                      <!-- Submit Button -->
                      <button type="submit" class="btn w-100 text-white" style="background-color: #ffb11c;">Submit Request</button>
                    </div>
                
                  </form>
                </div>

                </div>
                
                <!-- Pickup Map Modal -->
                <div class="modal fade" id="pickupMapModal" tabindex="-1" aria-labelledby="pickupMapModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Select Pickup Location</h5>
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
                        <h5 class="modal-title">Select Drop Location</h5>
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
                        <h5 class="modal-title" id="otpModalLabel">Phone Verification</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                
                        <!-- Phone input step -->
                        <div id="phoneStep">
                          <label for="phoneInput" class="form-label">Enter your phone number</label>
                          <input type="text" class="form-control" id="phoneInput" maxlength="8" placeholder="8-digit phone number">
                          <div class="mt-3">
                            <button class="btn btn-warning w-100" onclick="sendOTP()">Send OTP</button>
                          </div>
                        </div>
                
                        <!-- OTP input step -->
                        <div id="otpStep" class="d-none">
                          <label for="otpInput" class="form-label">Enter OTP</label>
                          <input type="text" class="form-control" id="otpInput" maxlength="6" placeholder="Enter OTP">
                          <div class="mt-3">
                            <button class="btn btn-success w-100" onclick="verifyOTP()">Verify OTP</button>
                          </div>
                        </div>
                
                      </div>
                    </div>
                  </div>
                </div>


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
                
                <div id="rideRequestSection" style="display: none;">
                      <h4>Your Ride Requests</h4>
                    
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th hidden>ID</th>
                            <th hidden>Start</th>
                            <th hidden>End</th>
                            <th>Status</th>
                            <th>Total (OMR)</th>
                            <th>Date</th>
                          </tr>
                        </thead>
                        <tbody id="rideRequestTableBody"></tbody>
                      </table>
                    
                      <nav>
                        <ul class="pagination" id="paginationControls" hidden></ul>
                      </nav>
                    </div>

                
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




            
            <div data-w-id="c1f3bee1-f286-6938-1843-2c03ee407d62" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="_2-buttons home-hero">
              <a href="https://www.apple.com/app-store/" target="_blank" class="button-primary download-app _2-buttons-button w-inline-block">
                <div class="download-app-wrapper">
                  <div class="download-apple-icon"></div>
                  <div>Download for iOS</div>
                </div>
              </a>
              <a href="https://play.google.com/" target="_blank" class="button-primary download-app w-inline-block">
                <div class="download-app-wrapper">
                  <div class="download-android-icon"></div>
                  <div>Download for Android</div>
                </div>
              </a>
            </div>
          </div>
          <div class="hero-image-wrapper"><img src="{{asset('landing/images/eshhun_1.png')}}" alt="App - App X Webflow Template" class="image home-hero">
            <div class="bg home-hero"><img src="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}}" srcset="images/bg-home-hero-app-x-template-p-500.jpeg 500w, {{asset('landing/images/bg-home-hero-app-x-template.jpg')}} 1080w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1410w" data-w-id="b68f268d-3dcc-ef2b-8ead-6e0f1eb73aaa" sizes="(max-width: 479px) 100vw, (max-width: 767px) 90vw, (max-width: 991px) 550px, (max-width: 1919px) 48vw, 551px" alt="" class="image bg-home-hero"></div>
          </div>
        </div>
      </div>
    </div>
    <div class="section home-companies" hidden>
      <div class="container-default w-container">
        <div class="home-companies-wrapper">
          <h2 data-w-id="91f54e17-b407-80b2-f2e1-9ecc079b2fae" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="title h3-size home-companies">As featured on</h2>
          <div class="home-companies-logos"><img src="{{asset('landing/images/triminog.png')}}" alt="Appfly X - Agency Logo - Mobile App Webflow Template" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" data-w-id="e4f524d4-c78d-1b7d-ad96-24c2325c0cc9" class="image home-company-logo google"><img src="{{asset('landing/images/application-logo-app-x-webflow-template.svg')}}" alt="Appfly X - Application Logo - Mobile App Webflow Template" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" data-w-id="bfa6f636-56e1-53ca-11e0-5208b8537b93" class="image home-company-logo"><img src="{{asset('landing/images/business-logo-app-x-webflow-template.svg')}}" alt="Appfly X - Business Logo - Mobile App Webflow Template" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" data-w-id="05843452-553c-39b5-6b12-f881c4a75663" class="image home-company-logo youtube"><img src="{{asset('landing/images/company-logo-app-x-webflow-template.svg')}}" alt="Appfly X - Company Logo - Mobile App Webflow Template" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" data-w-id="4d6b7ab4-e2c3-be36-2690-b28917f45132" class="image home-company-logo"></div>
        </div>
      </div>
    </div>
    <div class="section bg-neutral-200" id="features">
      <div class="container-default w-container">
        <div data-w-id="db0762b5-562e-ac28-ca67-c1b6a0e72734" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="content-top home-features">
          <div class="split-content content-top-home-features-left">
            <h2 class="title home-features">Why Choose Eshhun?</h2>
          </div>
          <div class="split-content content-top-home-features-right">
            <a href="#" class="button-primary w-button">Browse features</a>
          </div>
        </div>
        <div data-w-id="3c013df3-4ca3-325c-6a4e-3b0b88d37f5e" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="w-layout-grid home-features-grid">
          <div id="w-node-_0f8c0aa7-29e3-48db-ff11-a7f0174c08cc-65765a61" class="card home-feature featured" hidden>
            <div class="split-content card-home-feature">
                <img src="{{asset('landing/images/tracking.svg')}}" alt="Digital Wallet - App X Webflow Template" class="image card-home-feature-icon">
              <div class="card-home-feature-content">
                <h3 class="title card-home-feature">Real-Time Tracking</h3>
                <p class="paragraph card-home-feature">Stay informed with live GPS tracking that lets you monitor your delivery status and driver location in real-time.</p>
              </div>
            </div>
            <img src="{{asset('landing/images/image-home-features-app-x-template.png')}}" alt="Digital Wallet - App X Webflow Template" class="image card-home-feature" style="">
          </div>
          <div class="card home-feature"><img src="{{asset('landing/images/tracking.svg')}}" alt="Receive Payments - App X Webflow Template" class="image card-home-feature-icon">
            <div class="card-home-feature-content">
              <h3 class="title card-home-feature">Real-Time Tracking</h3>
              <p class="paragraph card-home-feature">Stay informed with live GPS tracking that lets you monitor your delivery status and driver location in real-time.</p>
            </div>
          </div>
          <div class="card home-feature"><img src="{{asset('landing/images/service.svg')}}" alt="Receive Payments - App X Webflow Template" class="image card-home-feature-icon">
            <div class="card-home-feature-content">
              <h3 class="title card-home-feature">Multi-Service Platform</h3>
              <p class="paragraph card-home-feature">Access a range of services from transportation to logistics, all within a single, user-friendly app designed for both drivers and users.</p>
            </div>
          </div>
          <div class="card home-feature"><img src="{{asset('landing/images/booking.svg')}}" alt="Monthly Reports - App X Webflow Template" class="image card-home-feature-icon">
            <div class="card-home-feature-content">
              <h3 class="title card-home-feature">Instant Booking</h3>
              <p class="paragraph card-home-feature">Enjoy hassle-free, instant booking options that connect you with drivers or logistics services in seconds, no matter where you are.</p>
            </div>
          </div>
          <div class="card home-feature"><img src="{{asset('landing/images/payment.svg')}}" alt="Encryption - App X Webflow Template" class="image card-home-feature-icon">
            <div class="card-home-feature-content">
              <h3 class="title card-home-feature">Secure Payment Options</h3>
              <p class="paragraph card-home-feature">Benefit from secure and flexible payment methods, ensuring a smooth transaction experience every time you use the app.</p>
            </div>
          </div>
          <div class="card home-feature"><img src="{{asset('landing/images/rating.svg')}}" alt="Credit Card - App X Webflow Template" class="image card-home-feature-icon">
            <div class="card-home-feature-content">
              <h3 class="title card-home-feature">User Ratings & Feedback</h3>
              <p class="paragraph card-home-feature">Rate your experience and read reviews from other users, helping to maintain high service standards and build trust within the community.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
   
            <?php 
                $mainServices = \DB::table('services')
                    ->whereNull('parent_id')
                    ->leftJoin('media', function($join) {
                        $join->on('media.model_id', '=', 'services.id')
                             ->where('media.model_type', '=', 'App\Models\Service');
                    })
                    ->select('services.*', 'media.id as media_id', 'media.file_name')
                    ->get();

                $servicesWithSubs = [];
            
                foreach ($mainServices as $main) {
                    $mainImage = null;
                    if ($main->media_id && $main->file_name) {
                        $mainImage = url("storage/app/public/{$main->media_id}/{$main->file_name}");
                    }

                    // Fetch sub-services for each main service
                    $subServices = \DB::table('services')
                        ->where('services.parent_id', $main->id)
                        ->leftJoin('media', function($join) {
                            $join->on('media.model_id', '=', 'services.id')
                                 ->where('media.model_type', '=', 'App\Models\Service');
                        })
                        ->select('services.*', 'media.id as media_id', 'media.file_name')
                        ->get();
            
                    $subServicesData = [];
                    foreach ($subServices as $sub) {
                        $subImage = null;
                        if ($sub->media_id && $sub->file_name) {
                            $subImage = url("storage/app/public/{$sub->media_id}/{$sub->file_name}");
                        }
                        $subServicesData[] = [
                            'id' => $sub->id,
                            'name' => $sub->name,
                            'image_url' => $subImage
                        ];
                    }

                    $servicesWithSubs[] = [
                        'id' => $main->id,
                        'title' => $main->name,
                        'image' => $mainImage,
                        'sub_services' => $subServicesData
                    ];
                }
            ?>
            
             <div class="section bg-neutral-200" id="services">
      <div class="container-default w-container">
       
            
           <section id="vertical-tab">
               
          
            <div class="container">
                  <h2 class="title home-achievements">Our Quality <br>Logistics Services</h2>
            <p class="paragraph home-achievements">we pride ourselves on delivering high-quality logistics services that are reliable.</p>
                <div class="vertical-tab-wrapper">
                    <div class="row">
                        <!-- Left Tabs -->
                        <div class="col-md-4">
                            <div class="vertical-tab">
                                @foreach($servicesWithSubs as $index => $service)
                                    <div class="each-tab {{ $index === 0 ? 'active' : '' }}" data-target="#tab{{ $service['id'] }}">
                                        <div class="title">
                                            <img src="{{ $service['image'] }}" alt="{{ $service['title'] }}" style="width: 50%;">
                                            {{ $service['title'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
        
                        <!-- Right Content -->
                        <div class="col-md-8">
                            @foreach($servicesWithSubs as $index => $service)
                               <div id="tab{{ $service['id'] }}" class="vertical-tab-content {{ $index === 0 ? 'active' : '' }}">
                                    @if(count($service['sub_services']))
                                        <div class="row">
                                            @foreach($service['sub_services'] as $sub)
                                                <div class="col-md-4 mb-4 text-center">
                                                    <img src="{{ $sub['image_url'] }}" alt="{{ $sub['name'] }}" class="img-fluid mb-2">
                                                    <h6 class="sub-title">{{ $sub['name'] }}</h6>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p>No sub-services available.</p>
                                    @endif
                                </div>

                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

 </div>
      </div>

     
    <script>
         $(".vertical-tab .each-tab").on("click", function(e) {
    var dis = $(this),
      dataTarget = dis.data("target");
    dis.addClass("active").siblings(".each-tab").removeClass("active");
    $(".vertical-tab-wrapper .vertical-tab-content").hide();
    $(dataTarget).show().addClass("active").siblings().removeClass("active");
});
    </script>
    <div class="section" id="ourvalue">
      <div class="container-default w-container">
        <div class="first-perks-wrapper">
          <div class="image-wrapper first-perks"><img src="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}}" srcset="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 500w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1080w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1152w" data-w-id="40cf2ef2-bb08-8ac9-eacd-c1000ecd8a9b" sizes="(max-width: 479px) 93vw, (max-width: 767px) 94vw, (max-width: 991px) 720px, (max-width: 1919px) 50vw, 576px" alt="" class="bg first-perks" ><img src="{{asset('landing/images/eshhun_4.png')}}" alt="App - App X Webflow Template" style="-webkit-transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" data-w-id="98e9122a-9983-0aae-f65d-3385a55a9545" class="image first-perks"></div>
          <div data-w-id="466df1bc-3840-e11f-8254-a90ecf55cd10" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="first-perks-content">
            <h2 class="title first-perks">Send and Receive Payments Easily</h2>
            <p class="paragraph first-perks"></p>
            <div class="w-layout-grid first-perks-grid">
              <div class="first-perk-wrapper"><img src="{{asset('landing/images/transaction.svg')}}" alt="Send Payments - App X Webflow Template" class="image first-perk-icon">
                <div class="first-perk-content">
                  <h3 class="title h5-size first-perk">Seamless Transactions</h3>
                  <p class="paragraph first-perk">Enjoy quick and secure payment processing that allows users to send and receive payments effortlessly within the app.</p>
                </div>
              </div>
              <div class="first-perk-wrapper"><img src="{{asset('landing/images/payment.svg')}}" alt="Request Payments - App X Webflow Template" class="image first-perk-icon">
                <div class="first-perk-content">
                  <h3 class="title h5-size first-perk">Multiple Payment Options</h3>
                  <p class="paragraph first-perk">Choose from a variety of payment methods, including credit/debit cards, e-wallets, and bank transfers, ensuring convenience and flexibility for all users.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="section bg-neutral-200">
      <div class="container-default w-container">
        <div class="second-perks-wrapper">
          <div data-w-id="59ac52ee-430f-d264-1805-dfdae3bb015c" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="second-perks-content">
            <h2 class="title second-perks">Our Purpose and Future </h2>
            <p class="paragraph second-perks">At Eshhun, our purpose is to create a seamless transportation and logistics experience for users and drivers alike.</p>
            <div class="w-layout-grid second-perks-grid">
              <div class="second-perk-wrapper"><img src="{{asset('landing/images/mission.svg')}}" alt="Monthly Reports - App X Webflow Template" class="image second-perk-icon">
                <div class="second-perk-content">
                  <h3 class="title h5-size second-perk">Our Mission</h3>
                  <p class="paragraph second-perk">To revolutionize our services by providing an all-in-one platform that connects drivers and users seamlessly.</p>
                </div>
              </div>
              <div class="second-perk-wrapper"><img src="{{asset('landing/images/vision.svg')}}" alt="Transactions History - App X Webflow Template" class="image second-perk-icon">
                <div class="second-perk-content">
                  <h3 class="title h5-size second-perk">Our Vision</h3>
                  <p class="paragraph second-perk">To be the leading our service provider, empowering communities with innovative solutions that drive economic growth.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="image-wrapper second-perks"><img src="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}}" srcset="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 500w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 800w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1080w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1158w" data-w-id="6d9ed0b8-47c4-fcf0-cb72-3613121c0c08" sizes="(max-width: 479px) 93vw, (max-width: 767px) 94vw, (max-width: 991px) 720px, (max-width: 1919px) 55vw, 579px" alt="" class="bg second-perks"><img src="{{asset('landing/images/eshhun_3.png')}}" alt="Finance - App X Webflow Template" style="-webkit-transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 0, 0) scale3d(1.1, 1.1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" data-w-id="59ac52ee-430f-d264-1805-dfdae3bb015b" class="image second-perks"></div>
        </div>
      </div>
    </div>
    
    <div class="section bg-neutral-200" hidden>
      <div class="container-default w-container">
        <div data-w-id="df14d219-661d-8ac7-8e8e-801b68272142" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="content-top blog-section">
          <div class="split-content content-top-blog-section-left">
            <h2 class="title blog-section">Articles &amp; News</h2>
          </div>
          <div class="split-content content-top-blog-section-right">
            <a href="blog.html" class="button-secondary w-button">Browse articles</a>
          </div>
        </div>
        <div class="w-dyn-list">
          <div role="list" class="blog-section-grid w-dyn-items">
            <div data-w-id="ffc0457e-dc89-d2fb-020d-7909cb9be4ac" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" role="listitem" class="post-item w-dyn-item">
              <a href="#" class="card post w-inline-block">
                <div class="image-wrapper card-post"><img src="" alt="" class="image card-post w-dyn-bind-empty"></div>
                <div class="card-post-content">
                  <h3 class="title card-post w-dyn-bind-empty"></h3>
                  <div class="card-post-about-wrapper"><img src="" alt="" class="image card-post-about-author w-dyn-bind-empty">
                    <div class="card-post-about-content">
                      <div class="card-post-about-author-name w-dyn-bind-empty"></div>
                      <div class="card-post-about-content-bottom">
                        <div class="w-dyn-bind-empty"></div>
                        <div class="card-post-about-content-bottom-divider"></div>
                        <div class="card-post-about-reading-time-wrapper">
                          <div class="w-dyn-bind-empty"></div>
                          <div> min read</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="card empty-state w-dyn-empty">
            <div>No items found.</div>
          </div>
        </div>
      </div>
    </div>
    <div class="section cta">
      <div class="container-default w-container">
        <div class="cta-main-wrapper">
          <div data-w-id="800a1e5f-50e2-aff5-15c5-703b77d7c9e6" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="cta-wrapper">
            <div class="cta-content">
              <h2 data-w-id="2b06b3da-7964-8164-d243-a5954b50e82a" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="title neutral-100 cta">Maximize Your Time, Maximize Your Life</h2>
              <div data-w-id="5790bd47-cad9-ded5-a759-5fd8436b9d70" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" class="_2-buttons cta">
                <a href="https://www.apple.com/app-store/" target="_blank" class="button-primary download-app _2-buttons-button w-inline-block">
                  <div class="download-app-wrapper">
                    <div class="download-apple-icon"></div>
                    <div>Download for iOS</div>
                  </div>
                </a>
                <a href="https://play.google.com/" target="_blank" class="button-primary download-app w-inline-block">
                  <div class="download-app-wrapper">
                    <div class="download-android-icon"></div>
                    <div>Download for Android</div>
                  </div>
                </a>
              </div>
            </div><img class="image cta" src="{{asset('landing/images/eshhun_4.png')}}" alt="Send Payments - App X Webflow Template" style="-webkit-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-moz-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);-ms-transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);transform:translate3d(0, 80px, 0) scale3d(1, 1, 1) rotateX(0) rotateY(0) rotateZ(0) skew(0, 0);opacity:0" sizes="(max-width: 479px) 76vw, (max-width: 991px) 363.9921875px, (max-width: 1919px) 37vw, 398.234375px" data-w-id="a99e4d98-7333-f71a-ac9b-534c75db9f5a" srcset="{{asset('landing/images/image-cta-app-x-template-p-500.png')}} 500w, {{asset('landing/images/eshhun_4.png')}} 789w">
            <div class="cta-bg-wrapper"><img src="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}}" srcset="{{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1080w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 1600w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 2000w, {{asset('landing/images/bg-home-hero-app-x-template-p-1080.jpeg')}} 2448w" data-w-id="51f986a3-a767-160c-08bc-f5882dd5c8ca" sizes="(max-width: 479px) 93vw, (max-width: 767px) 94vw, (max-width: 991px) 95vw, (max-width: 1919px) 96vw, 1224px" alt="" class="bg cta"></div>
          </div>
        </div>
      </div>
    </div>

@endsection