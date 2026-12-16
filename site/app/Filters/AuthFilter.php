<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface; use CodeIgniter\HTTP\RequestInterface; use CodeIgniter\HTTP\ResponseInterface;
class AuthFilter implements FilterInterface {
 public function before(RequestInterface $request,$arguments=null){
 $id=session('user_id'); $u=$id?(new \App\Models\UserModel())->find($id):null;
 if(!$u || !$u['is_active']){session()->remove(['user_id','role','name']);return redirect()->to(site_url('login'));}
 session()->set(['role'=>$u['role'],'name'=>$u['name']]);
 if($arguments && !in_array($u['role'],$arguments,true)) return service('response')->setStatusCode(403)->setBody(view('auth/page',['mode'=>'forbidden','title'=>'403 — Akses ditolak']));
 } public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){}
}
