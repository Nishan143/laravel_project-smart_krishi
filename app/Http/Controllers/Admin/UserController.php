<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Image; // Assuming this is for Intervention Image

class UserController extends Controller
{
    public function __construct() {}

    public function index()
    {
        $all_user = User::orderBy('id', 'DESC')->get();

        return view('admin.user.all', compact('all_user'));
    }

    public function add()
    {
        return view('admin.user.add');
    }

    public function edit()
    {
        return view('admin.user.edit');
    }

    public function view()
    {
        return view('admin.user.view');
    }

    public function insert(Request $request)
    {
        // FIX APPLIED: Validation rule for 'pass' now correctly matches $request['pass']
        // Also reverted to standard positional arguments for cross-PHP version compatibility.
        $request->validate([
            'name' => 'required|string|max:255',
            // Added max:255 to name for consistency with schema defaults
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'required|string|max:100|unique:users,username',
            'pass' => 'required|string|min:8', // <--- THE KEY FIX IS HERE
            'pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            // Custom error messages (Messages are optional, but good practice)
            'phone.unique' => 'This phone number is already registered.',
            'email.unique' => 'This email is already registered.',
            'username.unique' => 'This username is already taken.',
            'pic.image' => 'The file must be an image.',
            'pic.max' => 'The picture size must not exceed 2MB.',
            'pass.min' => 'The password must be at least 8 characters.',
        ]);

        $insert = User::insertGetId([
            'name' => $request['name'],
            'phone' => $request['phone'],
            'email' => $request['email'],
            'username' => $request['username'],
            'password' => Hash::make($request['pass']), // Uses the validated 'pass'
            'created_at' => Carbon::now()->toDateTimeString(),
        ]);

        if ($request->hasFile('pic')) {
            $image = $request->file('pic');
            $imageName = $insert.time().'.'.$image->getClientOriginalExtension();

            // Image::read is for newer versions of Intervention/Image (v3)
            // If you are using v2, the syntax should be Image::make($image)->save(...)
            Image::read($image)->save(base_path('public/uploads/users/'.$imageName));

            User::where('id', $insert)->update([
                // Assuming 'photo' is the column name for the image in the DB
                'photo' => $imageName,
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);
        }

        if ($insert) {
            // Using clear 'success' key for session flash
            return redirect('/dashboard/user')->with('success', 'User successfully added.');
        } else {
            // Using clear 'error' key for session flash
            return redirect('/dashboard/user/add')->with('error', 'Opps! User creation failed. Try Again');
        }
    }

    public function update() {}

    public function softdelete() {}

    public function restore() {}

    public function delete() {}
}
