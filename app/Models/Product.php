<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'slug',
        'category_id',
        'supplier_id',
        'description',
        'unit',
        'purchase_price',
        'selling_price',
        'stock',
        'min_stock',
        'image',
        'is_active'
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // ❌ HAPUS AUTO SLUG DI SINI (INI PENYEBAB ERROR)
    /*
    protected static function boot() {
        parent::boot();
        static::creating(fn($m) => $m->slug = Str::slug($m->name));
        static::updating(fn($m) => $m->slug = Str::slug($m->name));
    }
    */

    public function isLowStock(): bool {
        return $this->stock <= $this->min_stock;
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }

    public function stockTransactions() {
        return $this->hasMany(StockTransaction::class);
    }

    public function stockOpnames() {
        return $this->hasMany(StockOpname::class);
    }
}