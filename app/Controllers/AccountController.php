<?php
namespace App\Controllers;
class AccountController extends BaseController {
 public function index(){return view('auth/page',['mode'=>'account','title'=>'Akun saya','user'=>(new \App\Models\UserModel())->find(session('user_id'))]);}
 public function admin(){return view('auth/page',['mode'=>'dashboard','title'=>'Dashboard Admin']);}
 public function operator(){return view('auth/page',['mode'=>'dashboard','title'=>'Dashboard Operator']);}
 public function contact(){return view('auth/page',['mode'=>'contact','title'=>'Hubungi kami']);}
 public function send(){if(!$this->validate(['email'=>'required|valid_email','message'=>'required|max_length[2000]']))return redirect()->back()->with('error','Lengkapi formulir.');return redirect()->back()->with('success','Formulir valid (demo, pesan tidak dikirim).');}
}
