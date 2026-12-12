<?php
namespace App\Http\Controllers;
use App\Models\LaundryOrder;
use App\Models\LaundryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LaundryOrderController extends Controller
{
 public function create(): View { $services=LaundryService::where('is_active',true)->orderBy('price_per_kg')->get(); return view('orders.create',compact('services')); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['laundry_service_id'=>'required|exists:laundry_services,id','customer_name'=>'required|string|max:120','customer_phone'=>'required|string|max:25','pickup_address'=>'required|string|max:1000','weight_kg'=>'required|numeric|min:1|max:500','pickup_date'=>'nullable|date|after_or_equal:today','notes'=>'nullable|string|max:1000']);
  $service=LaundryService::where('is_active',true)->findOrFail($data['laundry_service_id']); $weight=(float)$data['weight_kg']; $total=(int)round($weight*$service->price_per_kg);
  do { $code='FK-'.now()->format('ymd').'-'.Str::upper(Str::random(5)); } while(LaundryOrder::where('order_code',$code)->exists());
  $order=LaundryOrder::create(['order_code'=>$code,'user_id'=>$request->user()->id,'laundry_service_id'=>$service->id,'customer_name'=>$data['customer_name'],'customer_phone'=>$data['customer_phone'],'pickup_address'=>$data['pickup_address'],'weight_kg'=>$weight,'price_per_kg'=>$service->price_per_kg,'total_price'=>$total,'pickup_date'=>$data['pickup_date']??null,'notes'=>$data['notes']??null,'status'=>'pending']);
  return redirect()->route('orders.show',$order)->with('success','Pesanan berhasil dibuat. Simpan kode pesanan Anda.');
 }
 public function index(Request $request): View { $orders=LaundryOrder::with('service')->where('user_id',$request->user()->id)->latest()->paginate(8); return view('orders.history',compact('orders')); }
 public function show(Request $request,LaundryOrder $order): View { abort_unless((int)$order->user_id===(int)$request->user()->id,403); $order->load('service'); return view('orders.show',compact('order')); }
}
