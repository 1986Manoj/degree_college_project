<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'asset_name',
        'barcode',
        'price',
        'purchase_date',
        'warranty_years',
        'guarantee_years',
        'receipt_image',
        'warranty_card_image',
        'location',
        'status',
        'created_by'
    ];

    // Har Asset ek Category se juda hota hai
    public function category()
    {
        return $this->belongsTo(MasterCategory::class, 'category_id');
    }
}