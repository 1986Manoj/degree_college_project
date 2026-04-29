<?php
namespace App\Exports;

use App\Models\Student;
use App\Models\School;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Events\AfterSheet;

class SiblingStudentReportExport implements FromView, WithDrawings, WithStyles, WithEvents
{
    protected $client;
    protected $school;

    public function __construct($client)
    {
        $this->client = $client;

        changeDBToBaseClient();
        $this->school = School::where('slug', $client)->first();
        changeDB($client);
    }

    public function view(): View
    {
        $session = getCurrentSession();

        // GROUPING STUDENTS BY FATHER AADHAR + FATHER NAME + MOTHER NAME
        $siblings = Student::whereNotNull('father_adhar_no')
            ->where('father_adhar_no', '!=', '')
            ->orderBy('father_adhar_no')
            ->get()
            ->groupBy(function ($item) {
                $fatherName = trim(strtolower($item->father_name));
                $motherName = trim(strtolower($item->mother_name));
                $fatherAadhar = trim($item->father_adhar_no);
                return $fatherAadhar . '|' . $fatherName . '|' . $motherName;
            })
            ->filter(fn($group) => $group->count() > 1);

        // REQUIRED COLUMNS
        $columns = [
            "roll_no",
            "class_roll_no",
            "admission_date",
            "student_full_name",
            "father_name",
            "mother_name",
            "class",
            "section",
            "father_contact",
            "father_adhar_no"
        ];

        return view('dashboard.reports.sibling_students_report', [
            'students' => $siblings,
            'columns' => $columns,
            'client' => $this->client,
            'school' => $this->school,
        ]);
    }

    public function drawings()
    {
        if (!$this->school || !$this->school->logo) {
            return [];
        }

        $logoUrl = "https://www.sniic.in/" . $this->school->logo;
        $tempImagePath = storage_path('app/temp_logo.png');

        $imageContents = Http::get($logoUrl)->body();
        file_put_contents($tempImagePath, $imageContents);

        $drawing = new Drawing();
        $drawing->setName('School Logo');
        $drawing->setDescription($this->school->school_name);
        $drawing->setPath($tempImagePath);
        $drawing->setHeight(80);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(10);
        $drawing->setOffsetY(5);
        $drawing->setWidth(80);

        return [$drawing];
    }

    public function styles(Worksheet $sheet)
    {
        // HEADER MERGE
        $sheet->mergeCells('A1:K2');
        $sheet->mergeCells('A3:K3');
        $sheet->mergeCells('A4:K4');

        // HEADER TEXT
        $sheet->setCellValue('A1', $this->school ? $this->school->school_name : 'School Name Not Available');
        $sheet->setCellValue('A3', $this->school ? 'Address: ' . $this->school->address : 'Address Not Available');
        $sheet->setCellValue('A4', $this->school ? 'Contact: ' . $this->school->mobile_no : 'Contact Not Available');

        // STYLES
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 15]
        ]);

        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
        ]);

        $sheet->getStyle('A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
        ]);

        // REPORT TITLE
        $sheet->mergeCells('A6:K6');
        $sheet->setCellValue('A6', 'SIBLING STUDENT REPORT - SESSION ' . getCurrentSession());

        $sheet->getStyle('A6')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => 'center'],
            'borders' => ['bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ]);

        // TABLE HEADER (ROW 7)
        $sheet->getStyle('A7:K7')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK]
            ]
        ]);

        // AUTO SIZE COLUMNS
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                /* ------------------------------------------------------------
                    REPEAT HEADER ON EVERY PRINTED PAGE
                    Rows 1 to 7 = Full Header + Column Headers
                -------------------------------------------------------------*/
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(1, 7);
                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );
                $sheet->getPageSetup()->setPaperSize(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
                );
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);

                // PAGE FOOTER
                $sheet->getHeaderFooter()->setOddFooter('&CPage &P of &N');

                // MARGINS
                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
                $sheet->getPageMargins()->setLeft(0.2);
                $sheet->getPageMargins()->setRight(0.2);

                /* ------------------------------------------------------------
                    SEPARATOR LINE BETWEEN SIBLING GROUPS
                -------------------------------------------------------------*/
                for ($row = 1; $row <= $highestRow; $row++) {

                    $value = $sheet->getCell("A{$row}")->getValue();

                    if ($value === "__GROUP_START__") {

                        $separatorRow = $row - 1;

                        $sheet->getStyle("A{$separatorRow}:K{$separatorRow}")
                            ->applyFromArray([
                                'borders' => [
                                    'bottom' => [
                                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                                        'color' => ['argb' => '000000'],
                                    ],
                                ],
                            ]);

                        $sheet->setCellValue("A{$row}", "");
                    }
                }
            }
        ];
    }
}
