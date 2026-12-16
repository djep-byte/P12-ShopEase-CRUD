<?php
namespace App\Models;
class ProductModel {
 public function all(): array { return [
 ['id'=>1,'name'=>'Studio Headphones','category'=>'Elektronik','price'=>349000,'icon'=>'🎧'],
 ['id'=>2,'name'=>'Everyday Backpack','category'=>'Fashion','price'=>229000,'icon'=>'🎒'],
 ['id'=>3,'name'=>'Classic Sneakers','category'=>'Fashion','price'=>399000,'icon'=>'👟'],
 ['id'=>4,'name'=>'Desk Lamp','category'=>'Rumah','price'=>159000,'icon'=>'💡'],
 ['id'=>5,'name'=>'Smart Watch','category'=>'Elektronik','price'=>499000,'icon'=>'⌚'],
 ['id'=>6,'name'=>'Ceramic Mug','category'=>'Rumah','price'=>79000,'icon'=>'☕']]; }
}
