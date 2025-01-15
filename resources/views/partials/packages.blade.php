  <!-- BEGIN: Top Airports -->
  @php
      // Current date
      $currentDate = \Carbon\Carbon::now();

      // Check-in: 2 days after current day
      $checkInDate = $currentDate->addDays(2)->format('m-d-Y h:i A');

      // Check-out: 3 days after check-in
      $checkOut3Days = \Carbon\Carbon::createFromFormat('m-d-Y h:i A', $checkInDate)->addDays(2)->format('m-d-Y h:i A');
      $checkOut5Days = \Carbon\Carbon::createFromFormat('m-d-Y h:i A', $checkInDate)->addDays(4)->format('m-d-Y h:i A');
      $checkOut7Days = \Carbon\Carbon::createFromFormat('m-d-Y h:i A', $checkInDate)->addDays(6)->format('m-d-Y h:i A');
      $checkOut15Days = \Carbon\Carbon::createFromFormat('m-d-Y h:i A', $checkInDate)->addDays(14)->format('m-d-Y h:i A');
  @endphp
  <section id="recent-blog">
    <div class="row top-offer">
      <div class="container">
        <div class="section-title text-center">
          <h2>Use Coupon On Parking Packages</h2>
        </div>
        
      <div class="row mrg-top-5">
        <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
            <div class="card room-grid-view mrg-bot-15">
            <span class="label label-danger" style="position: absolute;">3 days</span>
            <a href="{{ url('/reservation/parking-detail') }}?location=71&check_in={{ $checkInDate }}&check_out={{ $checkOut3Days }}&type=parking&go_to=summary">
              <img src="{{ url('/assets/images/location/71.jpeg') }}" class="card-img-top" alt="Fairfield Inn & Suites (FLL)" width="100%" height="200">
              <div class="card-body text-center">
                <h5 class="card-title mb-0 btn-airport">Fairfield Inn & Suites (FLL)</h5>
              </div>
            </a>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
          <div class="card room-grid-view mrg-bot-15">
            <span class="label label-danger" style="position: absolute;">5 days</span>
            <a href="{{ url('/reservation/parking-detail') }}?location=71&check_in={{ $checkInDate }}&check_out={{ $checkOut5Days }}&type=parking&go_to=summary">
              <img src="{{ url('/assets/images/location/71.jpeg') }}" class="card-img-top" alt="Fairfield Inn & Suites (FLL)" width="100%" height="200">
              <div class="card-body text-center">
                <h5 class="card-title mb-0 btn-airport">Fairfield Inn & Suites (FLL)</h5>
              </div>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
          <div class="card room-grid-view mrg-bot-15">
            <span class="label label-danger" style="position: absolute;">7 days</span>
            <a href="{{ url('/reservation/parking-detail') }}?location=71&check_in={{ $checkInDate }}&check_out={{ $checkOut7Days }}&type=parking&go_to=summary">
              <img src="{{ url('/assets/images/location/71.jpeg') }}" class="card-img-top" alt="Fairfield Inn & Suites (FLL)" width="100%" height="200">
              <div class="card-body text-center">
                <h5 class="card-title mb-0 btn-airport">Fairfield Inn & Suites (FLL)</h5>
              </div>
            </a>
          </div>
        </div>
      
        <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
          <div class="card room-grid-view mrg-bot-15">
            <span class="label label-danger" style="position: absolute;">15 days</span>
            <a href="{{ url('/reservation/parking-detail') }}?location=71&check_in={{ $checkInDate }}&check_out={{ $checkOut15Days }}&type=parking&go_to=summary">
              <img src="{{ url('/assets/images/location/71.jpeg') }}" class="card-img-top" alt="Fairfield Inn & Suites (FLL)" width="100%" height="200">
              <div class="card-body text-center">
                <h5 class="card-title mb-0 btn-airport">Fairfield Inn & Suites (FLL)</h5>
              </div>
            </a>
          </div>
        </div>
      </div>
  </div>
  </div>
  </section>
  <!-- END: Top Airports -->