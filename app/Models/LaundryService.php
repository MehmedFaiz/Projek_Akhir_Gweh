<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class LaundryService extends Model
{
    protected $fillable = ['name','description','price_per_kg','estimated_days','is_active'];
    protected function casts(): array { return ['price_per_kg'=>'integer','estimated_days'=>'integer','is_active'=>'boolean']; }
    public function orders(): HasMany { return $this->hasMany(LaundryOrder::class, 'laundry_service_id'); }
}
