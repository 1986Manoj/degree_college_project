<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ExamType extends Model
{

    protected $table = 'exam_type';

    protected $fillable = [
    'exam_name',
    'exam_slug'
    ];
    
    
    public static function getFormattedExamTypes()
    {
        return self::select('exam_slug as value', 'exam_name as label')
                   ->get()
                   ->toArray();
    }
}
