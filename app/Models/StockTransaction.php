<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number', 'product_id', 'user_id', 'type',
        'quantity', 'stock_before', 'stock_after',
        'price_per_unit', 'notes', 'source', 'transaction_date'
    ];

    protected $casts = [
        'price_per_unit' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
}