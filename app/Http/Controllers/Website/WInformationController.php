<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;


class WInformationController extends Controller
{
       public function __construct() {}

    public function index()
    {

        return view('website.information.information');

    }
}
