@extends('website.layouts.website')
@section('content')
    <div class="krishinet-container shadow-lg">
        <h2 class="mb-4"><strong>KrishiNet</strong></h2>

        <form>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="state" class="form-label"><strong>State</strong></label>
                    <input type="text" class="form-control" id="state" placeholder="Enter State">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="district" class="form-label"><strong>District</strong></label>
                    <input type="text" class="form-control" id="district" placeholder="Enter District">
                </div>
            </div>

            <div class="row">
                <div class="col-lg-5 mb-4">

                    <label for="date-predict" class="form-label"><strong>Date to Predict on</strong></label>
                    <div class="date-input-container">
                        <label for="predictionDate" class="mb-2" style="color: #4CAF50; font-weight: bold;"></label>
                        <input type="date" id="predictionDate" name="predictionDate">
                    </div>
                    <small class="text-muted fst-italic">*The model can predict price only for the upcoming 2-3
                        months</small>
                </div>

                <div class="col-lg-3 d-flex flex-column justify-content-start mb-4">
                    <div class="mb-4">
                        <label for="avg-temp" class="form-label"><strong>Average Temperature</strong></label>
                        <input type="number" step="0.1" class="form-control" id="avg-temp"
                            placeholder="e.g., 25.5 °C">
                    </div>

                    <div>
                        <label for="avg-humidity" class="form-label"><strong>Average Humidity</strong></label>
                        <input type="number" step="1" class="form-control" id="avg-humidity"
                            placeholder="e.g., 65 %">
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <label class="form-label"><strong>Season</strong></label>

                    <div class="season-group-box">
                        <div class="d-grid gap-2 season-btn-group">

                            <input type="radio" class="btn-check" name="season" id="season-summer" autocomplete="off"
                                checked>
                            <label class="btn" for="season-summer">Summer</label>

                            <input type="radio" class="btn-check" name="season" id="season-winter" autocomplete="off">
                            <label class="btn" for="season-winter">Winter</label>

                            <input type="radio" class="btn-check" name="season" id="season-monsoon" autocomplete="off">
                            <label class="btn" for="season-monsoon">Monsoon</label>

                            <input type="radio" class="btn-check" name="season" id="season-post-monsoon"
                                autocomplete="off">
                            <label class="btn" for="season-post-monsoon">Post-Monsoon</label>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="row mt-4 mb-4">
                <div class="col-12 col-md-6">
                    <div class="predicted-price-text">Predicted Price</div>
                    <div class="predicted-price-display">₹ 1,500.00 / quintal (Example)</div>
                </div>

                <div class="col-12 col-md-6 d-flex align-items-end justify-content-md-end mt-3 mt-md-0">
                    <button type="submit" class="btn btn-success btn-lg"
                        style="background-color: #4CAF50; border-color: #4CAF50;">
                        Predict Price
                    </button>
                </div>
            </div>

        </form>
    </div>

    <a href="{{ url('dashboards/information') }}" class="whatsapp-fab" target="_blank"
        aria-label="Chat with us on WhatsApp">
        <i class="fa-brands fa-pied-piper-hat"></i>
    </a>
    <!-- common_heading end -->
@endsection
