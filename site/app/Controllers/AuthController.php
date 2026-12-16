<?php
namespace App\Controllers;
use App\Models\UserModel;
class AuthController extends BaseController {
 public function login(){return view('auth/page',['mode'=>'login','title'=>'Masuk']);}
 public function register(){return view('auth/page',['mode'=>'register','title'=>'Daftar']);}
 public function attemptRegister(){
 $rules=['name'=>'required|max_length[120]','email'=>'required|valid_email|max_length[190]|is_unique[users.email]','phone'=>'permit_empty|max_length[30]','password'=>'required|min_length[8]|max_length[72]','confirm'=>'required|matches[password]'];
 if(!$this->validate($rules)) return redirect()->back()->with('error',implode(' ', $this->validator->getErrors()));
 try { $ok=(new UserModel())->insert(['name'=>$this->request->getPost('name'),'email'=>strtolower(trim($this->request->getPost('email'))),'phone'=>$this->request->getPost('phone'),'password_hash'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),'role'=>'customer','is_active'=>1]); } catch(\Exception $e){$ok=false;}
 if(!$ok) return redirect()->back()->with('error','Pendaftaran gagal. Periksa email atau koneksi database.');
 return redirect()->to(site_url('login'))->with('success','Akun berhasil dibuat. Silakan masuk.'); }
 public function attemptLogin(){
 if(!$this->validate(['email'=>'required|valid_email','password'=>'required|max_length[72]'])) return redirect()->back()->with('error','Email atau password tidak valid.');
 $u=(new UserModel())->where('email',strtolower(trim($this->request->getPost('email'))))->first();
 if(!$u || !$u['is_active'] || !password_verify($this->request->getPost('password'),$u['password_hash'])) return redirect()->back()->with('error','Email atau password tidak cocok.');
 session()->regenerate(true); session()->set(['user_id'=>$u['id'],'role'=>$u['role'],'name'=>$u['name']]); return redirect()->to(site_url(self::destination($u['role']))); }
 public static function destination($r){return match($r){'admin'=>'admin/dashboard','operator'=>'operator/dashboard',default=>'akun'};}
 public function logout(){session()->remove(['user_id','role','name']);session()->regenerate(true);return redirect()->to(site_url('/'))->with('success','Berhasil keluar.');}
}
