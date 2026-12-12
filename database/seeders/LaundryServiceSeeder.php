<?php
namespace Database\Seeders;
use App\Models\LaundryService;
use Illuminate\Database\Seeder;
class LaundryServiceSeeder extends Seeder
{
 public function run(): void {
  $items=[['name'=>'Cuci Reguler','description'=>'Pencucian reguler.','price_per_kg'=>7000,'estimated_days'=>3],['name'=>'Cuci Express','description'=>'Layanan lebih cepat.','price_per_kg'=>12000,'estimated_days'=>1],['name'=>'Cuci + Setrika','description'=>'Pakaian dicuci dan disetrika.','price_per_kg'=>9000,'estimated_days'=>3]];
  foreach($items as $item) LaundryService::updateOrCreate(['name'=>$item['name']],$item+['is_active'=>true]);
 }
}
