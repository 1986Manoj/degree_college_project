<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppStaffPermission extends Model
{
    use HasFactory;

    // Agar aapne table ka naam 'app_staff_permissions' rakha hai
    protected $table = 'app_permission_staff'; 

    // Mass assignment ke liye fields
    protected $fillable = [
        'staff_id',
        'app_permission_id',
        'add_by'
    ];

    // Pivot table mein timestamps (created_at, updated_at) aksar nahi hote, 
    // agar aapne migration mein $table->timestamps() nahi likha toh ise false kar dein.
    public $timestamps = false;

    /**
     * Relationship: Ye permission kis staff ki hai
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    /**
     * Relationship: Ye kaunsi menu permission hai
     */
    public function permissionMenu()
    {
        return $this->belongsTo(AppPermission::class, 'app_permission_id');
    }
}