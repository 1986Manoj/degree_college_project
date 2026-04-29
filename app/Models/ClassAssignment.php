<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ClassAssignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['staff_id', 'class_name','stream', 'section', 'medium','deleted_by'];

    public function teacher()
    {
        // foreign key in class_assignments table = staff_id
        // owner key in staff table = staff_id
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_name', 'class_slug');
    }
}
