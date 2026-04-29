<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventory_category';

    protected $fillable = [
        'category_name',
        'slug',
        'description',
        'created_by',
        'updated_by',
    ];

    // Dates to be cast as Carbon instances
    protected $dates = ['deleted_at', 'created_at', 'updated_at'];
}
