<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'pcode', 'pname', 'unit', 'cost', 'price',
        'mng', 'alert_q', 'note', 'image', 'cid'
    ];

        public function category()
    {
        return $this->belongsTo(Category::class, 'cid');
    }
}
