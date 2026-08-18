<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryCoa extends Model
{
    use HasFactory;

    protected $table = 'category_coa';
    protected $fillable = ['name'];

    public function chartOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class);
    }
}
