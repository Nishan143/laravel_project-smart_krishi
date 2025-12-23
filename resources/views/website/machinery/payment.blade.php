@extends('website.layouts.website')

{{-- NOTE: I have moved the form and payment logic OUTSIDE the @foreach loop,
     as payment is typically a single action for the entire cart/order.
     If you need product details for display, calculate them BEFORE the form. --}}

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">💳 Secure Card Payment</h2>

        {{-- Display product details briefly (assuming you only need summary here) --}}
        @foreach ($all_machinery as $data)
            {{-- <p class="text-muted">Price: ${{ number_format((float) $data->machinery_product_price, 2) }}</p> --}}
            {{--
            // Example Fix in Controller:
            $formatted_price = number_format((float) $price_from_db, 2); --}}
            {{-- Assuming $all_machinery is the entire cart, you'd show a total here. --}}
        @endforeach
        <hr>

        {{-- 1. THE MAIN PAYMENT FORM --}}
        <form id="payment-form" action="{{ route('stripe.create-charge') }}" method="POST">
            @csrf

            {{-- You MUST include the token and price/product data here --}}
            <input type="hidden" name="stripeToken" id="stripe-token-id">

            {{-- Example of sending total price (you need to calculate this in the controller) --}}
            {{-- <input type="hidden" name="total_amount" value="{{ $total_amount_in_dollars }}"> --}}

            <div class="form-group mb-4">
                <label for="card-element">Credit or Debit Card</label>

                {{-- 💥 FIX: This DIV is the ONLY place card details go. Stripe Elements will render the secure fields here. --}}
                <div id="card-element" class="form-control p-2 border">
                </div>

                {{-- Used to display form errors from Stripe --}}
                <div id="card-errors" role="alert" class="text-danger mt-2"></div>
            </div>

            <div class="d-flex justify-content-between mt-5">
                <a href="{{ url('dashboards/machinery/confirm') }}" class="btn btn-secondary">Back to Confirmation</a>

                {{-- 💥 FIX: Button must be type="submit" and should NOT contain an <a> tag --}}
                <button type="submit" id="pay-btn" class="btn btn-success">
                    Pay Now
                </button>
            </div>
        </form>
    </div>
    {{-- Load Stripe.js --}}
    <script src="https://js.stripe.com/v3/"></script>

    {{-- 2. THE JAVASCRIPT LOGIC --}}
    <script>
        // Use the code from the previous response, but ensure the IDs match

        // 1. Initialize Stripe with your publishable key
        var stripe = Stripe('{{ env('STRIPE_KEY') }}');
        var elements = stripe.elements();

        // Custom styling for the card element (optional)
        var style = {
            base: {
                fontSize: '16px',
                color: '#32325d',
                '::placeholder': {
                    color: '#aab7c4',
                },
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        };

        // 2. Create an instance of the card Element and mount it to the div
        var cardElement = elements.create('card', {
            style: style
        });
        cardElement.mount('#card-element'); // This targets the new div

        var form = document.getElementById('payment-form');
        var stripeTokenInput = document.getElementById('stripe-token-id');
        var payButton = document.getElementById('pay-btn');
        var cardErrors = document.getElementById('card-errors');

        // Handle form submission
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            payButton.disabled = true; // Disable button to prevent double-submission

            // 3. Create a token from the card element
            stripe.createToken(cardElement).then(function(result) {
                if (result.error) {
                    // Display errors to the user
                    cardErrors.textContent = result.error.message;
                    payButton.disabled = false;
                } else {
                    // Token was successfully created, insert the token into the hidden input
                    stripeTokenInput.value = result.token.id;
                    form.submit(); // Submit the form to the Laravel backend
                }
            });
        });
    </script>
@endsection
