<?php

namespace App\Models;

// app/Models/InventoryTransaction.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryTransaction extends Model
{
    use SoftDeletes;

    protected $table = 'inventory_transactions'; // Define the table name

    protected $fillable = [
        'category_id',
        'item_id',
        'transaction_type',
        'bill_no',
        'reference_no',
        'bill',
        'paid_amount',
        'payment_mode',
        'payment_mode_id',
        'quantity',
        'current_quantity',
        'vehicle_number',
        'current_meter_reading',
        'billing_date',
        'remarks',
        'bill_paid_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_paidable',
        'session',
        'staff_id',
        'for_month'
    ];

    protected $dates = [
        'transaction_date',
        'deleted_at',
        'created_at',
        'updated_at',
        'billing_date'
    ];

    // Relationship to Category
    public function category()
    {
        return $this->belongsTo(InventoryCategory::class, 'category_id');
    }

    // // Relationship to Item
    // public function item()
    // {
    //     return $this->belongsTo(InventoryItem::class, 'item_id');
    // }


    // Custom method to get item by slug
    public function itemBySlug()
    {
        return InventoryItem::where('slug', $this->item_id)->first();
    }

    // Custom method to get item by slug
    public function addBy()
    {
        return Staff::where('staff_id', $this->created_by)->first();
    }

    // Custom method to get item by slug
    public function staff()
    {
        return Staff::where('staff_id', $this->staff_id)->first();
    }
}
