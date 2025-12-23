<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;

class WBankController extends Controller
{
    public function __construct() {}

    public function index()
    {

        return view('website.bank.bank');

    }

    public function agrani()
    {

        return view('website.bank.agrani');

    }

     public function asia()
    {

        return view('website.bank.asia');

    }

     public function brac()
    {

        return view('website.bank.brac');

    }

     public function grameen()
    {

        return view('website.bank.grameen');

    }

     public function janata()
    {

        return view('website.bank.janata');

    }

     public function prime()
    {

        return view('website.bank.prime');

    }

     public function rupali()
    {

        return view('website.bank.rupali');

    }

     public function sonali()
    {

        return view('website.bank.sonali');

    }

     public function trust()
    {

        return view('website.bank.trust');

    }
}
