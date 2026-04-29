<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultMark extends Model
{
    use HasFactory;
    protected $table = 'result_marks';
    protected $fillable = [
        'roll_no',
        'class',
        'subject',
        'ut_1_or_internal_1_marks',
        'term_1_or_external_1_marks',
        'ut_2_or_internal_2_marks',
        'term_2_or_external_2_marks',
    ];

     // Define the relationship with the Student model
     public function student()
     {
         return $this->belongsTo(Student::class, 'roll_no', 'roll_no');
     }

     public function schoolClass()
     {
         return $this->belongsTo(SchoolClass::class, 'class', 'class_slug');
     }

   /**
 * Calculate the rank of a student based on total marks of all subjects.
 *
 * @param string $class
 * @param int $rollNo
 * @return int|null
 */
public static function calculateRank($class, $rollNo)
{
    // Fetch total marks for all students in the same class
    $studentTotalMarks = self::where('class', $class)
        ->selectRaw('roll_no, sum(ut_1_or_internal_1_marks + term_1_or_external_1_marks + ut_2_or_internal_2_marks + term_2_or_external_2_marks) as total_marks')
        ->groupBy('roll_no')
        ->pluck('total_marks', 'roll_no')
        ->toArray();

    // Sort the students based on total marks in descending order
    arsort($studentTotalMarks);

    // Get the rank of the specified student
    $rank = null;
    $counter = 1;
    foreach ($studentTotalMarks as $roll => $totalMarks) {
        if ($roll == $rollNo) {
            $rank = $counter;
            break;
        }
        $counter++;
    }
    // Return the rank with ordinal suffix
    return $rank ? $rank . ordinalSuffix($rank) : null;

}

}
