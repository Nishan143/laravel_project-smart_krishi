<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Farmer;

class WebsiteController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_farmer = Farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('website.dashboards.index', compact('all_farmer'));

    }

    public function order()
    {
        $all_farmer = farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('website.farmer.order', compact('all_farmer'));
    }

    public function details()
    {
        $all_farmer = farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('website.farmer.details', compact('all_farmer'));
    }

    public function confirm()
    {
        $all_farmer = farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('website.farmer.confirm', compact('all_farmer'));
    }

    public function payment()
    {
        $all_farmer = farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('website.farmer.payment', compact('all_farmer'));
    }

    public function message()
    {
        $all_farmer = farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('website.farmer.message', compact('all_farmer'));
    }
}
