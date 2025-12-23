<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BannerController extends Controller{

  public function __construct(){

  }
  public function index(){
    return view('admin.banner.all');
  }

  public function add(){
    return view('admin.banner.add');
  }

  public function edit(){

  }

  public function view(){

  }

  public function insert(){

  }

  public function update(){

  }

  public function softdelete(){

  }

  public function restore(){

  }

  public function delete(){

  }
}
