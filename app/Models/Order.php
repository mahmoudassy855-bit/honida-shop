<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['name', 'phone', 'address', 'notes', 'occasion_date', 'reference_image', 'items', 'total', 'status'];
    public function getWhatsappAttribute(): string
    {
        $n = preg_replace('/\D/', '', (string) $this->phone);
        if (str_starts_with($n, '00')) $n = substr($n, 2);
        elseif (str_starts_with($n, '0')) $n = '20'.substr($n, 1);
        return $n;
    }

    protected $casts = ['items' => 'array', 'occasion_date' => 'date'];
}
