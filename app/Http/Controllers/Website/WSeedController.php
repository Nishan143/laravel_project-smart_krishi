<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Seed;

class WSeedController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_seed = Seed::orderBy('seed_product_id', 'DESC')->get();

        return view('website.seed.seed', compact('all_seed'));

    }

    public function order()
    {
        $all_seed = seed::orderBy('seed_product_id', 'DESC')->get();

        return view('website.seed.order', compact('all_seed'));
    }

    public function details()
    {
        $all_seed = seed::orderBy('seed_product_id', 'DESC')->get();

        return view('website.seed.details', compact('all_seed'));
    }

    public function confirm()
    {
        $all_seed = seed::orderBy('seed_product_id', 'DESC')->get();

        return view('website.seed.confirm', compact('all_seed'));
    }

    public function payment()
    {
        $all_seed = seed::orderBy('seed_product_id', 'DESC')->get();

        return view('website.seed.payment', compact('all_seed'));
    }

    public function message()
    {
        $all_seed = seed::orderBy('seed_product_id', 'DESC')->get();

        return view('website.seed.message', compact('all_seed'));
    }
}
