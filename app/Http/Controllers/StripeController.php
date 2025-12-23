<?php

namespace App\Http\Controllers;

class StripeController extends Controller
{
    // 1. Show the payment form view
    public function index()
    {
        return view('stripe.checkout');
    }

    // 2. Process the payment charge
    public function createCharge(Request $request)
    {
        // Set the Stripe secret key
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            Charge::create([
                'amount' => 1000 * 100, // Amount in cents (e.g., $10.00)
                'currency' => 'usd',
                'source' => $request->stripeToken, // The token from the form
                'description' => 'Example One-Time Charge',
            ]);

            Session::flash('success', 'Payment successfully processed!');

            return back();

        } catch (\Exception $e) {
            Session::flash('error', $e->getMessage());

            return back();
        }
    }
}
