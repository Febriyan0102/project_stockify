<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    protected static function boot() {
        parent::boot();
        static::creating(fn($m) => $m->slug = Str::slug($m->name));
        static::updating(fn($m) => $m->slug = Str::slug($m->name));
    }

    public function products() { return $this->hasMany(Product::class); }
}