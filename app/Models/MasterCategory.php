<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type','school_slug','add_by'];

    // Category ke andar kitne Assets hain
    public function assets()
    {
        return $this->hasMany(SchoolAsset::class, 'category_id');
    }

    // Category ke andar kitne Expenses hain
    public function expenses()
    {
        return $this->hasMany(DailyExpense::class, 'category_id');
    }
}