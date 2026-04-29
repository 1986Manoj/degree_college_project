<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeworkAttachment extends Model
{
    use HasFactory;
    protected $table = 'homework_attachments';
    protected $fillable = [
        'homework_id',
        'file_path',
    ];

    /**
     * Har attachment ek main homework se juda hota hai
     */
    public function homework(): BelongsTo
    {
        return $this->belongsTo(Homework::class);
    }
}