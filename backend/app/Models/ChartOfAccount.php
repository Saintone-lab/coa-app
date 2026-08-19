<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'type', 'category_coa_id'];

    public function category()
    {
        return $this->belongsTo(CategoryCoa::class, 'category_coa_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
