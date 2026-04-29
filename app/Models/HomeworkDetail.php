<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeworkDetail extends Model
{
    use HasFactory;
    protected $table = 'homework_details';
    protected $fillable = [
        'homework_id',
        'chapter_id',
        'chapter_name',
        'exercise',
    ];

    /**
     * Har detail ek main homework se judi hoti hai
     */
    public function homework(): BelongsTo
    {
        return $this->belongsTo(Homework::class);
    }
}