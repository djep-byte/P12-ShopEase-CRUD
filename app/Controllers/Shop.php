<?php
namespace App\Controllers;
use App\Models\ProductModel;
class Shop extends BaseController {
 public function index(){return $this->render();}
 public function products(){return $this->render('Katalog produk');}
 public function category($category){return $this->render('Kategori: '.$category,$category);}
 public function about(){return $this->render('Tentang ShopEase',null,true);}
 private function render($title='Belanja lebih mudah', $category=null,$about=false){
 $products=(new ProductModel())->all();
 if($category!==null) $products=array_filter($products,fn($p)=>strtolower($p['category'])===strtolower($category));
 return view('shop',['products'=>$products,'title'=>$title,'about'=>$about]);
 }
}
