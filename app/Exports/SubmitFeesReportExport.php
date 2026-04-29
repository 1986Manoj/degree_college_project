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
use App\Http\Controllers\Reports\ReportController;
use Carbon\Carbon;
class SubmitFeesReportExport implements FromView, WithDrawings, WithStyles, WithEvents
{
    protected $client;
    protected $school;
    protected $class;
    protected $section;
    protected $fromDate;
    protected $toDate;
    protected $page;
    protected $feesTypes;
    protected $paymentMode;
    protected $totalPayble = 0;
    protected $totalDue    = 0;
    protected $totalDiscount = 0;
    protected $totalPaid = 0;
    protected $feesData;
    
   
    

    public function __construct(Request $request,$client)
    {
        $this->client = $client;

        changeDBToBaseClient();
        $this->school   = School::where('slug', $client)->first();
        changeDB($client);
        //Get search parameters
        $this->class    = $request->input('classSlug');
        $this->section  = $request->input('section');
        $this->fromDate = $request->input('fromDate');
        $this->toDate   = $request->input('toDate');
        $this->page     =  $request->input('forPage') ?? 'ALL';
        $feesType       = $request->input('feesType', ['ALL']); // default ['ALL']
        $paymentModes       = $request->input('paymentMode', ['ALL']); // default ['ALL']       = $request->input('feesType', ['ALL']); // default ['ALL']
        
        
        // If sent as comma-separated string (from CSV export), convert to array
        if (is_string($feesType)) {
          $feesType = explode(',', $feesType);
        }

        // Ensure feesType array is never empty
        if (empty($feesType)) {
            $feesType = ['ALL'];
        }
        $this->feesTypes = $feesType;
        
        
          // If sent as comma-separated string (from CSV export), convert to array
        if (is_string($paymentModes)) {
          $paymentModes = explode(',', $paymentModes);
        }

        // Ensure feesType array is never empty
        if (empty($paymentModes)) {
            $paymentModes = ['ALL'];
        }
        $this->paymentMode = $paymentModes;
     
        $this->feesData = getSubmitFeesFilterData($request, $client);
        
        changeDB($client);
    }

    public function view(): View
    {

        return view('dashboard.reports.fees.custome_fees_report_export', [
            'feesData'     => $this->feesData,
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

        // /***********************
        //  * TOTAL LABEL ROW (ROW 8)
        //  ***********************/
        $sheet->setCellValue('A8', 'Class');
        $sheet->setCellValue('B8', 'Section');
        $sheet->setCellValue('C8', 'Fees Types');
        $sheet->setCellValue('D8', 'Payment Mode');
        $sheet->setCellValue('F8', 'From Date');
        $sheet->setCellValue('G8', 'To Date');
        $sheet->setCellValue('H8', 'Total Discount');
        $sheet->setCellValue('I8', 'Total Paid');

        // /***********************
        //  * TOTAL VALUE ROW (ROW 9)
        //  ***********************/
        // Format dates in dd/mm/yyyy
        $fromDateFormatted = $this->fromDate ? Carbon::parse($this->fromDate)->format('d-m-Y') : '';
        $toDateFormatted   = $this->toDate ? Carbon::parse($this->toDate)->format('d-m-Y') : '';
        
        // Set to sheet
        $sheet->setCellValue('F9', $fromDateFormatted);
        $sheet->setCellValue('G9', $toDateFormatted);
        $sheet->setCellValue('H9', $this->feesData['totalDiscount']);
        $sheet->setCellValue('I9', $this->feesData['totalPaid']);
        $sheet->setCellValue('A9',  getClassName( $this->class) ?? 'ALL');
        $sheet->setCellValue('B9', $this->section);
        $sheet->setCellValue('D9',  implode(', ', array_map('strtoupper', $this->paymentMode)));
        $sheet->setCellValue(
            'C9',
            implode(', ', array_map('convertToTitleCase', $this->feesTypes))
        );
                
        
        // // Rupee format for totals
        $sheet->getStyle('H9:I9')
              ->getNumberFormat()
              ->setFormatCode('"₹"#,##0.00');

        /***********************
         * STYLE TOTAL ROWS
         ***********************/
         
        $sheet->getStyle('A8:D9')->applyFromArray([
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
            'B11' => 'Rec. No.',
            'C11' => 'Roll.No.',
            'D11' => 'Name',
            'E11' => 'Father Name',
            'F11' => 'Contact No',
            'G11' => 'DOS',
            // 'H11' => 'Fees Detail',
            'H11' => 'Discount',
            'I11' => 'Paid Amount',
            'J11' => 'Mode',
            'K11' => 'By',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getStyle('A11:K11')->applyFromArray([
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
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

public function registerEvents(): array
{
    // return [];
    return [
        AfterSheet::class => function (AfterSheet $event) {

            $sheet = $event->sheet->getDelegate();

            /**********************************
             * WRITE DATA
             **********************************/
            $startRow = 12;
            $srNo = 1;
            
         //dd($this->feesData);
          
            foreach ($this->feesData['data'] as $data) {

                $sheet->setCellValue("A{$startRow}", $srNo);
                $sheet->setCellValue("B{$startRow}", substr($data['receipt_no'] ?? '', -6));
                $sheet->setCellValue("C{$startRow}", $data['roll_no'] ?? '');
                $sheet->setCellValue("D{$startRow}", $data['name'] ?? '');
                $sheet->setCellValue("E{$startRow}", $data['father_name'] ?? '');
                $sheet->setCellValue("F{$startRow}", $data['contact'] ?? '');
                $sheet->setCellValue("G{$startRow}", $data['date_of_submit'] ?? 0);
                // $cleanFees = $this->cleanFeesDetails($data['fees_details'] ?? '');
                // $sheet->setCellValue("H{$startRow}", $cleanFees);
                // // Enable wrap text so multiple lines show properly
                // $sheet->getStyle("H{$startRow}")
                //       ->getAlignment()
                //       ->setWrapText(true);
                $sheet->setCellValue("H{$startRow}", $data['total_discount'] ?? 0);
                $sheet->setCellValue("I{$startRow}", $data['total_paid'] ?? 0);
                $sheet->setCellValue("J{$startRow}", strtoupper($this->firstWord($data['payment_mode'])) ?? '');
                
                $sheet->getStyle("J{$startRow}")
                      ->getAlignment()
                      ->setWrapText(true);
                
                $sheet->getRowDimension($startRow)->setRowHeight(-1);
                
                $sheet->setCellValue("K{$startRow}", $data['submitted_by'] ?? 0);

                // Rupee formatting
                $sheet->getStyle("H{$startRow}:I{$startRow}")
                      ->getNumberFormat()
                      ->setFormatCode('"₹"#,##0.00');

                // Borders & font
                $sheet->getStyle("A{$startRow}:K{$startRow}")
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
            
            // Set Payment Mode column (J) width ~100px
            $sheet->getColumnDimension('J')->setWidth(5.3);
            
            // Enable wrap text for entire column
            $sheet->getStyle('J')->getAlignment()->setWrapText(true);
        }
    ];
}

private function cleanFeesDetails($html)
{
    if (empty($html)) {
        return '';
    }

    // Convert <br> and </div> to new lines
    $text = str_replace(
        ['<br>', '<br/>', '<br />', '</div>', '</p>'],
        PHP_EOL,
        $html
    );

    // Remove remaining HTML tags
    $text = strip_tags($text);

    // Decode HTML entities
    return html_entity_decode(trim($text));
}

private function firstWord($value)
{
    return trim(strtok($value ?? '', ' '));
}
}

