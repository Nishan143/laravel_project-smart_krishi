<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Image;

class FarmerController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_farmer = Farmer::orderBy('farmer_product_id', 'DESC')->get();

        return view('admin.farmer.all', compact('all_farmer'));
    }

    public function add()
    {
        return view('admin.farmer.add');
    }

    public function edit()
    {
        return view('admin.farmer.edit');
    }

    public function view()
    {
        return view('admin.farmer.view');
    }

    public function insert(Request $request)
    {
        // VALIDATION CODE ADDED HERE
        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'phone' => 'required|string|max:20',
            'datetime' => 'required|date',
            'pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            // error messages
            'name.required' => 'The product name is required.',
            'phone.required' => 'This phone number is required.',
            'price.numeric' => 'The price must be a valid number.',
            'datetime.date' => 'The post date must be a valid date.',
        ]);
        // END OF VALIDATION

        $insert = Farmer::insertGetId([
            'farmer_product_name' => $request['name'],
            'farmer_product_details' => $request['details'],
            'farmer_product_price' => $request['price'],
            'farmer_phone_number' => $request['phone'],
            'farmer_post_date' => $request['datetime'],
            'created_at' => Carbon::now()->toDateTimeString(),
        ]);

        if ($request->hasFile('pic')) {
            $image = $request->file('pic');
            $imageName = $insert.time().'.'.$image->getClientOriginalExtension();

            // Assuming Intervention Image (Image::read) is used for image handling
            Image::read($image)->save(base_path('public/uploads/farmers/'.$imageName));

            // Update the record with the image name
            Farmer::where('farmer_product_id', $insert)->update([
                'farmer_product_image' => $imageName,
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);
        }

        if ($insert) {
            return redirect('/dashboard/farmer')->with('success', 'Post successfully added!');
        } else {
            return redirect('/dashboard/farmer/add')->with('error', 'Opps! Try Again');
        }
    }

    public function update() {}

    public function softdelete() {}

    public function restore() {}

    public function delete() {}
}
