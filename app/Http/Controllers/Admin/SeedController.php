<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seed;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Image;

class SeedController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_seed = Seed::orderBy('seed_product_id', 'DESC')->get();

        return view('admin.seed.all', compact('all_seed'));
    }

    public function add()
    {
        return view('admin.seed.add');
    }

    public function edit()
    {
        return view('admin.seed.edit');
    }

    public function view()
    {
        return view('admin.seed.view');
    }

    public function insert(Request $request)
    {
          // VALIDATION CODE ADDED HERE
        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'datetime' => 'required|date',
            'pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            // error messages
            'name.required' => 'The product name is required.',
            'price.numeric' => 'The price must be a valid number.',
            'datetime.date' => 'The post date must be a valid date.',
        ]);

        $insert = Seed::insertGetId([
            'seed_product_name' => $request['name'], // Corrected access
            'seed_product_details' => $request['details'], // Corrected access
            'seed_product_price' => $request['price'], // Corrected access
            'seed_post_date' => $request['datetime'], // Corrected access
            'created_at' => Carbon::now()->toDateTimeString(),
        ]);

        if ($request->hasFile('pic')) {
            $image = $request->file('pic');
            $imageName = $insert.time().'.'.$image->getClientOriginalExtension();
            Image::read($image)->save(base_path('public/uploads/seeds/'.$imageName));

            Seed::where('seed_product_id', $insert)->update([
                'seed_product_image' => $imageName,
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);
        }

        if ($insert) {
            return redirect('/dashboard/seed')->with('success', 'Post successfully added!'); // Redirects to a safe GET route
        } else {
            return redirect('/dashboard/seed/add')->with('error', 'Opps! Try Again'); // Redirects to the form (a safe GET route)
        }
    }

    public function update() {}

    public function softdelete() {}

    public function restore() {}

    public function delete() {}
}
