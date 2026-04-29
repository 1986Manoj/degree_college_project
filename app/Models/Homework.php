<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Homework extends Model
{
    use HasFactory;
    protected $table = 'homeworks';
    protected $fillable = [
        'staff_id', 'class_slug', 'section', 'stream', 'side', 
        'medium', 'subject_slug', 'subject_part', 
        'topics_taught_today', 'youtube_link', 'submission_date', 'session',
    ];

    // Cleanup logic ko static rakhein, boot mein nahi
    public static function deleteOldHomeworkData()
    {
        $thresholdDate = Carbon::now()->subDays(30);
        $oldAttachments = HomeworkAttachment::where('created_at', '<', $thresholdDate)->get();
        foreach ($oldAttachments as $attachment) {
            $filePath = public_path($attachment->file_path);
            if (file_exists($filePath)) { @unlink($filePath); }
        }
        self::where('created_at', '<', $thresholdDate)->delete();
    }

    public function details(): HasMany { return $this->hasMany(HomeworkDetail::class); }
    public function attachments(): HasMany { return $this->hasMany(HomeworkAttachment::class); }
}