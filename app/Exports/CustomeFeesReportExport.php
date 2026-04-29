<?php

namespace App\Exports;

use App\Models\SubmitFeesReceipt;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\User;
use App\Models\School;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\PaymentModeHistory;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\PageMargins;
class CustomeFeesReportExport implements FromView, WithDrawings, WithStyles, WithEvents
{
    protected $client;
    protected $school;
    protected $class;
    protected $section;
    protected $fromDate;
    protected $toDate;
    protected $page;
    protected $feesTypes;
    protected $feesData = [];
    protected $totalPayble = 0;
    protected $totalDue    = 0;
    protected $totalDiscount = 0;
    protected $totalPaid = 0;
    
   
    

    public function __construct(Request $request,$client)
    {
        $this->client = $client;

        changeDBToBaseClient();
        $this->school   = School::where('slug', $client)->first();
        // Get search parameters
        $this->class    = $request->input('classSlug');
        $this->section  = $request->input('section');
        $this->fromDate = $request->input('fromDate');
        $this->toDate   = $request->input('toDate');
        $this->page     =  $request->input('forPage') ?? 'ALL';
        $feesType       = $request->input('feesType', ['ALL']); // default ['ALL']
        // If sent as comma-separated string (from CSV export), convert to array
        if (is_string($feesType)) {
           $feesType = explode(',', $feesType);
        }

        // Ensure feesType array is never empty
        if (empty($feesType)) {
            $feesType = ['ALL'];
        }
        $this->feesTypes = $feesType;
      
        changeDB($client);
    }

    public function view(): View
    {

        $query = Student::query();

        if ($this->class && $this->class != 'ALL') {
            $query->where('class', $this->class);
        }

        if ( $this->section  &&  $this->section  != 'ALL') {
            $query->where('section',  $this->section);
        }

        if (count($this->feesTypes) === 1 && in_array('TRANSPORT_FEES', $this->feesTypes, true)) {
                $query->where('transport', 'YES');
            }
                    

        $sequence = ['PLAY_GROUP','NURSERY','KG','LKG', 'UKG', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE','SIX','SEVEN','EIGHT','NINE','TEN','ELEVEN','TWELVE'];

        $students = $query
                        ->orderByRaw(
                            "FIELD(class, '" . implode("','", $sequence) . "')"
                        )
                        ->orderBy('student_full_name', 'asc')
                        ->get();
        // Get the results with related fee receipts
        //$students =$query->get();
        
          foreach ($students as $student) {
            $fees = getStudentFeesByRollNo($student->roll_no,$this->feesTypes,$this->fromDate, $this->toDate );
        
            $this->feesData[] = $fees;
            $this->totalPayble += $fees['payble'];
            $this->totalDue    += $fees['due_fees'];
            $this->totalDiscount += $fees['total_discount'];
            $this->totalPaid += $fees['total_paid'];
            
        }
        

        return view('dashboard.reports.fees.custome_fees_report_export', [
            'feesData' =>  $this->feesData,
            'client'       => $this->client,
            'school'       => $this->school
        ]);
    }



    public function drawings()
    {
        if (!$this->school || !$this->school->logo) {
            return [];
        }

        $logoUrl = "https://www.sniic.in/".getSchoolLogo($this->client);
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

/**
     * ======================
     * STYLES & STATIC CELLS
     * ======================
     */
    public function styles(Worksheet $sheet)
    {
        /***********************
         * HEADER
         ***********************/
        $sheet->mergeCells('A1:I2');
        $sheet->mergeCells('A3:I3');
        $sheet->mergeCells('A4:I4');

        $sheet->setCellValue('A1', $this->school->school_name ?? 'School Name');
        $sheet->setCellValue('A3', 'Address: ' . ($this->school->address ?? ''));
        $sheet->setCellValue('A4', 'Contact: ' . ($this->school->mobile_no ?? ''));

        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 15]
        ]);

        $sheet->getStyle('A3:A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
        ]);

        /***********************
         * TOTAL LABEL ROW (ROW 8)
         ***********************/
        $sheet->setCellValue('F8', 'Total Payable');
        $sheet->setCellValue('G8', 'Total Discount');
        $sheet->setCellValue('H8', 'Total Paid');
        $sheet->setCellValue('I8', 'Total Due');
        $sheet->setCellValue('A8', 'Class');
        $sheet->setCellValue('B8', 'Section');
        $sheet->setCellValue('C8', 'Fees Types');
        /***********************
         * TOTAL VALUE ROW (ROW 9)
         ***********************/
        $sheet->setCellValue('F9', $this->totalPayble);
        $sheet->setCellValue('G9', $this->totalDiscount);
        $sheet->setCellValue('H9', $this->totalPaid);
        $sheet->setCellValue('I9', $this->totalDue);
        $sheet->setCellValue('A9',  getClassName( $this->class));
        $sheet->setCellValue('B9', $this->section);
        $sheet->setCellValue(
            'C9',
            implode(', ', array_map('convertToTitleCase', $this->feesTypes))
        );
                
        
        // Rupee format for totals
        $sheet->getStyle('F9:I9')
              ->getNumberFormat()
              ->setFormatCode('"₹"#,##0.00');

        /***********************
         * STYLE TOTAL ROWS
         ***********************/
         
        $sheet->getStyle('A8:C9')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THICK],
                'bottom' => ['borderStyle' => Border::BORDER_THICK],
                'left' => ['borderStyle' => Border::BORDER_THIN],
                'right' => ['borderStyle' => Border::BORDER_THIN],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center'
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F8F9FA']
            ]
        ]);
         
        $sheet->getStyle('F8:I9')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THICK],
                'bottom' => ['borderStyle' => Border::BORDER_THICK],
                'left' => ['borderStyle' => Border::BORDER_THIN],
                'right' => ['borderStyle' => Border::BORDER_THIN],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center'
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F8F9FA']
            ]
        ]);

        /***********************
         * TABLE HEADER (ROW 11)
         ***********************/
        $headers = [
            'A11' => 'Sr. No',
            'B11' => 'Roll No',
            'C11' => 'Name',
            'D11' => 'Father Name',
            'E11' => 'Contact No',
            'F11' => 'Payable Fees',
            'G11' => 'Discount',
            'H11' => 'Paid Amount',
            'I11' => 'Due Amount',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getStyle('A11:I11')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THICK],
                'bottom' => ['borderStyle' => Border::BORDER_THICK],
            ],
            'alignment' => ['horizontal' => 'center'],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'DEE2E6']
            ]
        ]);

        /***********************
         * AUTO SIZE
         ***********************/
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

public function registerEvents(): array
{
    return [
        AfterSheet::class => function (AfterSheet $event) {

            $sheet = $event->sheet->getDelegate();

            /**********************************
             * WRITE DATA
             **********************************/
            $startRow = 12;
            $srNo = 1;

            foreach ($this->feesData as $data) {

                $sheet->setCellValue("A{$startRow}", $srNo);
                $sheet->setCellValue("B{$startRow}", $data['roll_no']  ? $data['roll_no'].'-'.$data['class'] : '');
                $sheet->setCellValue("C{$startRow}", $data['name'] ?? '');
                $sheet->setCellValue("D{$startRow}", $data['father_name'] ?? '');
                $sheet->setCellValue("E{$startRow}", $data['contact'] ?? '');
                $sheet->setCellValue("F{$startRow}", $data['payble'] ?? 0);
                $sheet->setCellValue("G{$startRow}", $data['total_discount'] ?? 0);
                $sheet->setCellValue("H{$startRow}", $data['total_paid'] ?? 0);
                $sheet->setCellValue("I{$startRow}", $data['due_fees'] ?? 0);

                // // Rupee formatting
                // $sheet->getStyle("F{$startRow}:I{$startRow}")
                //       ->getNumberFormat()
                //       ->setFormatCode('"₹"#,##0.00');

                // Borders & font
                $sheet->getStyle("A{$startRow}:I{$startRow}")
                      ->applyFromArray([
                          'borders' => [
                              'allBorders' => [
                                  'borderStyle' => Border::BORDER_THIN
                              ]
                          ],
                          'font' => [
                              'size' => 11
                          ],
                          'alignment' => [
                              'vertical' => 'center'
                          ]
                      ]);

                // Highlight defaulters
                if (($data['status'] ?? '') === 'Defaulter') {
                    $sheet->getStyle("I{$startRow}")
                          ->getFont()
                          ->getColor()
                          ->setRGB('FF0000');
                }

                $srNo++;
                $startRow++;
            }

            /**********************************
             * PRINT SETTINGS (Fit All Columns)
             **********************************/

            // Repeat header row on each page
            $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(11, 11);

            // Landscape orientation
            $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);

            // Fit all columns on one page width (scaling auto)
            $sheet->getPageSetup()->setFitToWidth(1);
            $sheet->getPageSetup()->setFitToHeight(0); // Height adjusts automatically

            // Center horizontally
            $sheet->getPageSetup()->setHorizontalCentered(true);

            // Comfortable margins
            $sheet->getPageMargins()->setTop(0.5);
            $sheet->getPageMargins()->setBottom(0.5);
            $sheet->getPageMargins()->setLeft(0.3);
            $sheet->getPageMargins()->setRight(0.3);

            // Set the print area after all data is written
            $highestRow    = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();
            $sheet->getPageSetup()->setPrintArea("A1:{$highestColumn}{$highestRow}");
        }
    ];
}


}

