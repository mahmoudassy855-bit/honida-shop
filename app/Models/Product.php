<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category', 'name', 'description', 'price', 'image', 'active'];
    protected $casts = ['active' => 'boolean'];

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/'.$this->image) : asset('img/placeholder.svg');
    }
}
