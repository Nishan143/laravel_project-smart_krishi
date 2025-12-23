<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Fertilizer;

class WFertilizerController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_fertilizer = Fertilizer::orderBy('fertilizer_product_id', 'DESC')->get();

        return view('website.fertilizer.fertilizer', compact('all_fertilizer'));

    }

    public function order()
    {
        $all_fertilizer = Fertilizer::orderBy('fertilizer_product_id', 'DESC')->get();

        return view('website.fertilizer.order', compact('all_fertilizer'));
    }

    public function details()
    {
        $all_fertilizer = Fertilizer::orderBy('fertilizer_product_id', 'DESC')->get();

        return view('website.fertilizer.details', compact('all_fertilizer'));
    }

    public function confirm()
    {
        $all_fertilizer = Fertilizer::orderBy('fertilizer_product_id', 'DESC')->get();

        return view('website.fertilizer.confirm', compact('all_fertilizer'));
    }

    public function payment()
    {
        $all_fertilizer = Fertilizer::orderBy('fertilizer_product_id', 'DESC')->get();

        return view('website.fertilizer.payment', compact('all_fertilizer'));
    }

    public function message()
    {
        $all_fertilizer = Fertilizer::orderBy('fertilizer_product_id', 'DESC')->get();

        return view('website.fertilizer.message', compact('all_fertilizer'));
    }
}
