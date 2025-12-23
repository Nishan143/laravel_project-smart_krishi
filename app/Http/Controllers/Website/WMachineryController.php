<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Machinery;

class WMachineryController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_machinery = Machinery::orderBy('machinery_product_id', 'DESC')->get();

        return view('website.machinery.machinery', compact('all_machinery'));

    }

    public function add()
    {
        return view('website.machinery.add');
    }

    public function edit()
    {
        return view('website.machinery.edit');
    }

    public function view()
    {
        return view('website.machinery.view');
    }

    public function insert(Request $request)
    {
        $insert = Machinery::insertGetId([
            'machinery_product_name' => $request['name'], // Corrected access
            'machinery_product_Details' => $request['details'], // Corrected access
            'machinery_product_price' => $request['price'], // Corrected access
            // 'farmer_post_date&time' => $request['datetime'], // Corrected access
            'created_at' => Carbon::now()->toDateTimeString(),
        ]);

        if ($insert) {
            return redirect('/dashboards/machinery')->with('success', 'Post successfully added!'); // Redirects to a safe GET route
        } else {
            return redirect('/dashboards/machinery/add')->with('error', 'Opps! Try Again'); // Redirects to the form (a safe GET route)
        }
    }

    public function update() {}

    public function softdelete() {}

    public function restore() {}

    public function delete() {}

    public function order()
    {
        $all_machinery = Machinery::orderBy('machinery_product_id', 'DESC')->get();

        return view('website.machinery.order', compact('all_machinery'));
    }

    public function details()
    {
        $all_machinery = Machinery::orderBy('machinery_product_id', 'DESC')->get();

        return view('website.machinery.details', compact('all_machinery'));
    }

    public function confirm()
    {
        $all_machinery = Machinery::orderBy('machinery_product_id', 'DESC')->get();

        return view('website.machinery.confirm', compact('all_machinery'));
    }

    public function payment()
    {
        $all_machinery = Machinery::orderBy('machinery_product_id', 'DESC')->get();

        return view('website.machinery.payment', compact('all_machinery'));
    }

    public function message()
    {
        $all_machinery = Machinery::orderBy('machinery_product_id', 'DESC')->get();

        return view('website.machinery.message', compact('all_machinery'));
    }
}
