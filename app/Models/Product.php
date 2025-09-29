<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','price'];

    public function saleItems() {
        return $this->hasMany(SaleItem::class);
    }

    public function notes() {
        return $this->morphMany(Note::class,'noteable');
    }
}
