<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'item_name',
        'amount',
        'receipt_image',
        'expense_date',
        'created_by',
        'type',
        'remark'
    ];

    // Har Expense ek Category se juda hota hai
    public function category()
    {
        return $this->belongsTo(MasterCategory::class, 'category_id');
    }
    
    public function staff()
{
    // 'add_by' is the foreign key on this table, 'id' is the owner key on staff table
    return $this->belongsTo(Staff::class, 'created_by', 'staff_id');
}
}