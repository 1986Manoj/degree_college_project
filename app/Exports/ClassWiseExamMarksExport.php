<?php

namespace App\Exports;

use App\Models\ExamMark;
use App\Models\SubmitFeesReceipt;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\User;
use App\Models\School;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\PaymentModeHistory;
use App\Models\SchoolClass;
use Carbon\Carbon;

class ClassWiseExamMarksExport implements FromView, WithDrawings, WithStyles, WithEvents
{
    protected $client;
    protected $school;
    protected $currentSession;
    protected $class;
    protected $section;
    protected $exam;
    protected $session;
    protected $subjects;
    protected $students;
    protected $exams;
    protected $examNames;



    protected $marksColumn = ['F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q'];
    public function __construct($client, $class, $section, $exam, $session)
    {
        $this->client   = $client;
        $this->class    = $class;
        $this->section  = $section;
        $this->exam     = $exam;
        $this->session  = $session;

        $this->subjects = ExamMark::where([
            'class' => $this->class,
            'session' => $this->session,
        ])
            ->get(['subject_slug', 'subject_name']) // Get both columns
            ->unique('subject_slug') // Ensure unique subjects by slug
            ->values()
            ->map(function ($item) {
                return [
                    'subject_slug' => $item->subject_slug,
                    'subject_name' => $item->subject_name,
                ];
            })
            ->toArray();




        $this->students = ExamMark::where([
            'class' => $this->class,
            'section' => $this->section,
            'session' => $this->session,
        ])
            ->with(['student'])
            ->get()
            ->map(function ($examMark) {
                return [
                    'roll_no' => $examMark->roll_no,
                    'name' => $examMark->student->full_name ?? 'Unknown',
                    'father_name' =>  $examMark->student->father_name ?? 'Unknown',
                ];
            })
            ->unique('roll_no') // Keep only unique roll numbers
            ->values(); // Reset keys (optional, for cleaner array)

        $this->exams = ExamMark::where([
            'class' => $this->class,
            'section' => $this->section,
            'session' => $this->session,
        ])
            ->with(['exam']) // Eager load the related exam
            ->get()
            ->sortBy(function ($examMark) {
                return $examMark->exam->start_date; // Use a fallback in case exam is null
            })
            ->map(function ($examMark) {
                return [
                    'roll_no' => $examMark->roll_no,
                    'exam_slug' => $examMark->exam->exam_slug ?? '',
                    'exam_name' => $examMark->exam->exam_name ?? '',
                    'subject_slug' => $examMark->subject_slug ?? '',
                    'theory_max_marks' => $examMark->theory_max_marks ?? '',
                    'theory_obtain_marks' => $examMark->theory_obtain_marks ?? '',
                    'practical_max_marks' => $examMark->practical_max_marks ?? '',
                    'practical_obtain_marks' => $examMark->practical_obtain_marks ?? '',
                    'grade' => $examMark->grade ?? null,
                    'remarks' => $examMark->remarks ?? '',
                ];
            })
            ->values(); // Reset keys

        $this->examNames = ExamMark::where([
            'class' => $this->class,
            'section' => $this->section,
            'session' => $this->session,
        ])
            ->with(['exam']) // Eager load the related exam
            ->get()
            ->sortBy(function ($examMark) {
                return $examMark->exam->start_date; // Use a fallback in case exam is null
            })
            ->map(function ($examMark) {
                return [
                    'exam_slug' => $examMark->exam->exam_slug ?? '',
                    'exam_name' => $examMark->exam->exam_name ?? '',
                ];
            })
            ->unique('exam_slug') // Keep only unique exams by slug
            ->values(); // Reset keys



        changeDBToBaseClient();
        $this->school = School::where('slug', $client)->first();
        changeDB($client);
    }

    public function view(): View
    {
        $this->currentSession = getCurrentSession();
        // Extract student names from loaded data





        return view('dashboard.reports.class_wise_student_marks', [
            'students'     => $this->students,
            'subjects'     => $this->subjects,
            'session'      => $this->session,
            'client'       => $this->client,
            'school'       => $this->school
        ]);
    }



    public function drawings()
    {
        if (!$this->school || !$this->school->logo) {
            return [];
        }

        $logoUrl = "https://www.sniic.in/storage/sister_neetu_international_intermediate_college/school_logos/1728795733.jpg";
        $tempImagePath = public_path('logo/lib_logo.jpg');

        $imageContents = Http::get($logoUrl)->body();
        file_put_contents($tempImagePath, $imageContents);

        $drawing = new Drawing();
        $drawing->setName('School Logo');
        $drawing->setDescription($this->school->school_name);
        $drawing->setPath($tempImagePath);
        $drawing->setHeight(80);
        $drawing->setCoordinates('A1');

        // Make image circular
        $drawing->setOffsetX(10);
        $drawing->setOffsetY(5);
        $drawing->setWidth(80);
        $drawing->setHeight(80);

        return [$drawing];
    }

    public function styles(Worksheet $sheet)
    {
        // Merge for school name, address, and contact
        $sheet->mergeCells('A1:E2');
        $sheet->mergeCells('A3:E3');
        $sheet->mergeCells('A4:E4');

        // Set school name
        $sheet->setCellValue('A1', $this->school ? $this->school->school_name : 'School Name Not Available');

        // Set school address
        $sheet->setCellValue('A3', $this->school ? 'Address: ' . $this->school->address : 'Address Not Available');

        // Set school contact
        $sheet->setCellValue('A4', $this->school ? 'Contact: ' . $this->school->mobile_no : 'Contact Not Available');

        // Style school name
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 15]
        ]);

        // Style address (bold)
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
        ]);

        // Style contact number (bold)
        $sheet->getStyle('A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
        ]);
        $subjectCount = count($this->subjects);
        // Style row 7 (bold with top and bottom border)
        $sheet->getStyle("A9:{$this->marksColumn[$subjectCount - 1]}9")->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK]
            ]
        ]);

        // Auto-size columns
        foreach (range('A', $this->marksColumn[$subjectCount - 1]) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $subjectCount = count($this->subjects);
                $class = SchoolClass::where('class_slug', $this->class)->first();

                // Set date in B6
                $sheet->setCellValue('B6', 'Session : ' . $this->session);
                $sheet->getStyle('B6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00'] // Yellow background
                    ]
                ]);

                // Set total paid amount in H6
                $sheet->setCellValue('E6', 'Class: ' . $class->class_name . ' ' . $this->section);
                $sheet->getStyle('E6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00'] // Yellow background
                    ]
                ]);


                //Header Setting
                $sheet->setCellValue('A9', 'Sr.No.');
                $sheet->setCellValue('B9', 'Roll.No.');
                $sheet->setCellValue('C9', 'Name');
                $sheet->setCellValue('D9', 'Father Name');
                $sheet->setCellValue('E9', 'Exam');

                $i = 0;
                foreach ($this->subjects as $subject) {
                    $sheet->setCellValue($this->marksColumn[$i] . '9', $subject['subject_name']);
                    $i++;
                }

                $row = 10;
                $index = 0;

                foreach ($this->students as $student) {
                    $sheet->setCellValue("A{$row}", $index + 1);
                    $sheet->setCellValue("B{$row}", $student['roll_no']);
                    $sheet->setCellValue("C{$row}", $student['name']);
                    $sheet->setCellValue("D{$row}", $student['father_name']);

                    foreach ($this->examNames as $exam) {
                        $rollNo =  $student['roll_no'];
                        $examSlug = $exam['exam_slug'];
                        $sheet->setCellValue("E{$row}", $exam['exam_name']);
                        $subIndex = 0;
                        foreach ($this->subjects as $subject) {
                            $rollNo =  $student['roll_no'];
                            $examSlug = $exam['exam_slug'];
                            $subjectSlug = $subject['subject_slug'];
                            $record = collect($this->exams)->first(function ($item) use (&$rollNo, &$examSlug, &$subjectSlug) {
                                return $item['roll_no'] === $rollNo
                                    && $item['exam_slug'] === $examSlug
                                    && $item['subject_slug'] === $subjectSlug;
                            });

                            /*************set value in cell */
                            $cellValue = '0'; // Default fallback

                            if ($record) {
                                if (!empty($record['grade'])) {
                                    $cellValue = $record['grade'];
                                } elseif (!empty($record['practical_obtain_marks']) && $record['practical_obtain_marks'] != 0) {
                                    $theory = $record['theory_obtain_marks'] ?? '0';
                                    $practical = $record['practical_obtain_marks'] ?? '0';
                                    $cellValue = $theory . '|' . $practical;
                                } else {
                                    $cellValue = $record['theory_obtain_marks'] ?? '0';
                                }
                            }

                            $sheet->setCellValue($this->marksColumn[$subIndex] . $row, $cellValue);
                            /******************************* */

                            $subIndex++;
                        }
                        $row++;
                    }
                    $index++;
                }

                // Set header row (9th row) styling
                $sheet->getStyle("A9:{$this->marksColumn[$subjectCount - 1]}9")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], // White text
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '000000'] // Black background
                    ],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center']
                ]);

                // Alternate row colors from the 10th row onwards
                for ($row = 10; $row <= $sheet->getHighestRow(); $row++) {
                    $color = ($row % 2 == 0) ? 'F2F2F2' : 'FFFFFF'; // Light Gray & White
                    $sheet->getStyle("A{$row}:{$this->marksColumn[$subjectCount-1]}{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => ['rgb' => $color]
                        ]
                    ]);
                }





                // Ensure Transaction ID/Cheque No column is treated as text
                $sheet->getStyle('L:L')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

                // Print settings
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(1, 7);

                // Set page number in footer
                $sheet->getHeaderFooter()->setOddFooter('&CPage &P of &N');

                // Set margins
                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
                $sheet->getPageMargins()->setLeft(0.2);
                $sheet->getPageMargins()->setRight(0.2);

                $highestRow = $sheet->getHighestRow();
                $lastColumn = $this->marksColumn[$subjectCount]; // Include last subject column

                $sheet->getStyle("A10:{$lastColumn}{$highestRow}")->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ]
                ]);

                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(9, 9);
            }
        ];
    }
}
