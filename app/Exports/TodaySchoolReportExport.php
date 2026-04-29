<?php

namespace App\Exports;

use App\Models\Staff;
use App\Models\School;
use App\Models\EmpAttendance;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TodaySchoolReportExport implements FromView, WithDrawings, WithStyles, WithEvents
{
    protected $client;
    protected $school;
    protected $totalActiveStaff;
    protected $totalPresent;
    protected $totalAbsent;
    protected $absentStaffNames;
    protected $staffReport;
    protected $classesAtt;
    protected $feesDetail;
    protected $date;


    public function __construct($client)
    {
        $this->client = $client;

        // Switch database if needed
        changeDBToBaseClient();
        $this->school = School::where('slug', $client)->first();
        changeDB($client);
    }

    public function view(): View
    {

       // $this->date = '2025-12-11';
        $this->date = Carbon::now()->format('Y-m-d');
        $today = Carbon::parse($this->date);
        $endOfDay = Carbon::parse($this->date)->endOfDay();

        // Active staff
        $activeStaff = Staff::where('active_status', 'ACTIVE')->whereNull('deleted_at')->get();
        $this->totalActiveStaff = $activeStaff->count();

        // Attendance: get all entries for today, grouped by staff
        $attendances = EmpAttendance::whereBetween('time', [$today, $endOfDay])
            ->orderBy('empid')
            ->orderBy('time')
            ->get()
            ->groupBy('empid');

        // Build staff report
        $this->staffReport = $activeStaff->map(function ($staff) use ($attendances) {

            $staffAttendance = $attendances->get($staff->staff_id);

            if ($staffAttendance) {
                $inTime = $staffAttendance->first()->time; // first entry
                $outTime = $staffAttendance->last()->time; // last entry

                $status = 'Present';
            } else {
                $inTime = null;
                $outTime = null;
                $status = 'Absent';
            }

            return [
                'staff_id' => $staff->staff_id,
                'name' => trim($staff->first_name . ' ' . ($staff->middle_name ? $staff->middle_name . ' ' : '') . $staff->last_name),
                // Format in_time and out_time as AM/PM
                'in_time' => $inTime ? Carbon::parse($inTime)->format('h:i A') : null,
                'out_time' => $outTime ? Carbon::parse($outTime)->format('h:i A') : null,
                'status' => $status,
            ];
        });



        $this->totalPresent = $this->staffReport->where('status', 'Present')->count();
        $this->totalAbsent = $this->totalActiveStaff - $this->totalPresent;
        $this->absentStaffNames = $this->staffReport->where('status', 'Absent')->pluck('name')->implode(', ');
        $this->classesAtt = getClassSectionAttendanceSummary($this->date);
        $this->feesDetail = getTotalsByDate($this->date);

        return view('dashboard.reports.todaySchoolReport', [
            'client' => $this->client,
            'school' => $this->school,
            'staffReport' => $this->staffReport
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
        $drawing->setWidth(80);
        $drawing->setHeight(80);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(10);
        $drawing->setOffsetY(5);

        return [$drawing];
    }

public function styles(Worksheet $sheet)
{
    // Merge for school info
    $sheet->mergeCells('A1:E2');
    $sheet->mergeCells('A3:E3');
    $sheet->mergeCells('A4:E4');

    $sheet->setCellValue('A1', $this->school ? $this->school->school_name : 'School Name Not Available');
    $sheet->setCellValue('A3', $this->school ? 'Address: ' . $this->school->address : 'Address Not Available');
    $sheet->setCellValue('A4', $this->school ? 'Contact: ' . $this->school->mobile_no : 'Contact Not Available');
    $sheet->setCellValue(
        'A6',
        'Date: ' . \Carbon\Carbon::parse($this->date)->format('d-m-y')
    );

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

    // Attendance header
    $sheet->setCellValue('A8', 'Staff Attendance Summary');
    $sheet->mergeCells('A8:E8');

    $sheet->getStyle('A8:E8')->applyFromArray([
        'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '000000']],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'F9BF09']
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
        ]
    ]);
    
       $sheet->getStyle('A6')->applyFromArray([
        'font' => ['bold' => true, 'size' => 12],
        'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 15]
    ]);


    // Columns width
    $columns = ['A', 'B', 'C', 'D', 'E', 'G', 'H', 'I', 'J'];
    foreach ($columns as $col) {
        $sheet->getColumnDimension($col)->setWidth(23);
    }

    // Header row
    $sheet->setCellValue('A9', "Staff Id");
    $sheet->setCellValue('B9', "Name");
    $sheet->setCellValue('C9', "In Time");
    $sheet->setCellValue('D9', "Out Time");
    $sheet->setCellValue('E9', "Status");

    $sheet->getStyle('A9:E9')->applyFromArray([
        'font' => ['bold' => true, 'size' => 10],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            'indent' => 1
        ],
        'borders' => [
            'top' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ],
            'bottom' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ]
        ]
    ]);

    // Populate staff rows
    $currentrowforstaff = 10;
    foreach ($this->staffReport as $staff) {
        $sheet->setCellValue('A' . $currentrowforstaff, $staff['staff_id']);
        $sheet->setCellValue('B' . $currentrowforstaff, $staff['name']);
        $sheet->setCellValue('C' . $currentrowforstaff, $staff['in_time']);
        $sheet->setCellValue('D' . $currentrowforstaff, $staff['out_time']);
        $sheet->setCellValue('E' . $currentrowforstaff, $staff['status']);

        // Conditional row color (STAFF)
        if (strtolower($staff['status']) === 'present') {
            $sheet->getStyle("A{$currentrowforstaff}:E{$currentrowforstaff}")
                ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('C6EFCE');
        } else {
            $sheet->getStyle("A{$currentrowforstaff}:E{$currentrowforstaff}")
                ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('FFC7CE');
        }

        $currentrowforstaff++;
    }

    // Summary
    $currentrowforstaff += 1;
    $sheet->setCellValue('B' . $currentrowforstaff, 'Total Active Staff:');
    $sheet->setCellValue('C' . $currentrowforstaff, $this->totalActiveStaff);

    $currentrowforstaff++;
    $sheet->setCellValue('B' . $currentrowforstaff, 'Total Present:');
    $sheet->setCellValue('C' . $currentrowforstaff, $this->totalPresent);
    $sheet->getStyle("B{$currentrowforstaff}:C{$currentrowforstaff}")
        ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setRGB('C6EFCE');

    $currentrowforstaff++;
    $sheet->setCellValue('B' . $currentrowforstaff, 'Total Absent:');
    $sheet->setCellValue('C' . $currentrowforstaff, $this->totalAbsent);
    $sheet->getStyle("B{$currentrowforstaff}:C{$currentrowforstaff}")
        ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setRGB('FFC7CE');

    /************** STUDENT ATTENDANCE SECTION **************/
    $sheet->setCellValue('G9', 'Student Attendance Summary');
    $sheet->mergeCells('G9:H9');

    $sheet->getStyle('G9:H9')->applyFromArray([
        'font' => ['bold' => true, 'size' => 16],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'F9BF09']
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
        ]
    ]);

    $sheet->setCellValue('G10', "Class(Section)");
    $sheet->setCellValue('H10', "Present/Absent");

    $sheet->getStyle('G10:H10')->applyFromArray([
        'font' => ['bold' => true, 'size' => 10],
        'borders' => [
            'bottom' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            ]
        ]
    ]);

    // ✅ FIXED STUDENT COLOR LOGIC (minimal change)
    $currentrowforstudent = 11;
    foreach ($this->classesAtt as $class) {
        $sheet->setCellValue('G' . $currentrowforstudent, $class['class_name'] . ' (' . $class['section'] . ')');
        $sheet->setCellValue('H' . $currentrowforstudent, $class['present'] . ' / ' . $class['absent']);

        if ($class['absent'] == 0) {
            $sheet->getStyle("G{$currentrowforstudent}:H{$currentrowforstudent}")
                ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('C6EFCE');
        } else {
            $sheet->getStyle("G{$currentrowforstudent}:H{$currentrowforstudent}")
                ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('FFC7CE');
        }

        $currentrowforstudent++;
    
    }
    
    
    
    
    /**************************************Fees Report******************************************************* */

        $feesReportRow =  $currentrowforstudent + 2;
        // Attendance header
        $sheet->setCellValue("G{$feesReportRow}", 'Submit Fees Summary');
        $sheet->mergeCells("G{$feesReportRow}:I{$feesReportRow}");

        $sheet->getStyle("G{$feesReportRow}:I{$feesReportRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '000000']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F9BF09']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER]
        ]);

        $feesReportRow++;
        // Header row
        $sheet->setCellValue("G{$feesReportRow}", "Fees Type");
        $sheet->setCellValue("H{$feesReportRow}", "Amount");
        $sheet->setCellValue("I{$feesReportRow}", "Discount");


        $sheet->getStyle("G{$feesReportRow}:I{$feesReportRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'indent' => 1],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '000000']]
            ]
        ]);

        // Populate staff rows
        $feesReportRow++;
        foreach ($this->feesDetail['by_category'] as $fees) {
            $sheet->setCellValue('G' . $feesReportRow, convertToTitleCase($fees['fees_category']));
            $sheet->setCellValue('H' . $feesReportRow,"₹". $fees['total_paid']);
            $sheet->setCellValue('I' . $feesReportRow, "₹".$fees['total_discount']);
            $feesReportRow++;
        }
        $sheet->setCellValue('G' . $feesReportRow, "Total");
        $sheet->setCellValue('H' . $feesReportRow, $this->feesDetail['grand_total_paid']);
        $sheet->setCellValue('I' . $feesReportRow, $this->feesDetail['grand_total_discount']);

        $styleRange = "G{$feesReportRow}:I{$feesReportRow}";

        $sheet->getStyle($styleRange)->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['rgb' => 'FFF2CC'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);

        // Apply ₹ formatting
        $sheet->getStyle("H{$feesReportRow}:I{$feesReportRow}")
            ->getNumberFormat()
            ->setFormatCode('"₹" #,##0.00');
}


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(1, 6);
                $sheet->getHeaderFooter()->setOddFooter('&CPage &P of &N');
                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
                $sheet->getPageMargins()->setLeft(0.2);
                $sheet->getPageMargins()->setRight(0.2);
            }
        ];
    }
}
