<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface; use CodeIgniter\HTTP\RequestInterface; use CodeIgniter\HTTP\ResponseInterface;
class GuestFilter implements FilterInterface {
 public function before(RequestInterface $request,$arguments=null){if(session('user_id')){$u=(new \App\Models\UserModel())->find(session('user_id'));if($u && $u['is_active'])return redirect()->to(site_url(\App\Controllers\AuthController::destination($u['role'])));session()->remove(['user_id','role','name']);}}
 public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){}
}
