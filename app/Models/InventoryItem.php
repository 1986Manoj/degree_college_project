<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventory_items';

    protected $fillable = [
        'category_id',
        'item_name',
        'min_stock',
        'unit',
        'created_by',
        'updated_by',
        'slug',
        'category_slug'
    ];

    // Dates to be cast as Carbon instances
    protected $dates = ['deleted_at', 'created_at', 'updated_at'];

    // Define the relationship with InventoryCategory
    public function category()
    {
        return $this->belongsTo(InventoryCategory::class, 'category_id');
    }
}
