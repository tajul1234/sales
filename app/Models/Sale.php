<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id','sale_date','total'];

    public function customer() {
        return $this->belongsTo(User::class,'user_id');
    }

    public function items() {
        return $this->hasMany(SaleItem::class);
    }

    public function notes() {
        return $this->morphMany(Note::class,'noteable');
    }

    public function getFormattedTotalAttribute() {
        return number_format($this->total,2).' BDT';
    }
}

