<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ReportCardSetting extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'report_card_settings';

    protected $fillable = [
            'classes',
            'stream',
            'subject',
            'sequence',
            'ut_or_internal_marks',
            'term_or_external_marks',
            'practical_status'
        ];

        public function classes()
        {
            return $this->belongsToMany(SchoolClass::class);
        }

    /**
     * Get the sum of the specified column for the given class and stream.
     *
     * @param string $class
     * @param string $stream
     * @param string $columnName
     * @return int
     */
    public static function getColumnSum($class, $stream, $columnName)
    {


        // Query the database to get the sum of the specified column
        $sum = self::where(function ($query) use ($class) {
                        $query->whereRaw("FIND_IN_SET('$class', classes)");
                    })
                    ->where('stream', $stream)
                    ->sum($columnName);

        return $sum;
    }
}
