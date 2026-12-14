<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class LaundryOrder extends Model
{
    // Daftar status pesanan (kontrak integrasi di README_FADHIL.md) beserta labelnya.
    public const STATUSES = ['pending'=>'Menunggu konfirmasi','processing'=>'Sedang diproses','ready'=>'Siap diambil','completed'=>'Selesai','cancelled'=>'Dibatalkan'];

    protected $fillable = ['order_code','user_id','laundry_service_id','customer_name','customer_phone','pickup_address','weight_kg','price_per_kg','total_price','notes','status','pickup_date'];
    protected function casts(): array { return ['weight_kg'=>'decimal:2','price_per_kg'=>'integer','total_price'=>'integer','pickup_date'=>'date']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function service(): BelongsTo { return $this->belongsTo(LaundryService::class, 'laundry_service_id'); }
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
