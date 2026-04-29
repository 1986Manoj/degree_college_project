<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffFaceData extends Model
{
    protected $table = 'staff_face_data'; // Table name specify kiya
    protected $fillable = ['staff_id', 'name', 'face_embedding'];

    protected $casts = [
        'face_embedding' => 'array', 
    ];
}

?>