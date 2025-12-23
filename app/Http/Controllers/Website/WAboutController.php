<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;

class WAboutController extends Controller
{
    public function __construct() {}

    public function index()
    {

        return view('website.about.about');

    }
}
