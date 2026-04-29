<?php

namespace App\Exports;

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
use Carbon\Carbon;
class MonthlyFeesCollectionExport implements FromView, WithDrawings, WithStyles, WithEvents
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
        $feesReceipts = SubmitFeesReceipt::whereMonth('date_of_submit', Carbon::now()->month)
        ->whereYear('date_of_submit', Carbon::now()->year)
        ->with('student') // Load Student relationship
        ->get()
        ->groupBy('receipt_no'); // Grouping by receipt number

        // Formatting grouped data
        $formattedFeesReceipts = $feesReceipts->map(function ($groupedReceipts, $receiptNo) {
            $firstReceipt   = $groupedReceipts->first(); // Take first entry for student details
            $paymentHistory = PaymentModeHistory::where('receipt_no', $receiptNo)->first();
            return [
                'Receipt No'                => $receiptNo,
                'Student Name'              => strtoupper($firstReceipt->name), // Convert to uppercase
                'Roll No'                   => $firstReceipt->roll_no,
                'Father Name'               => $firstReceipt->student->father_name ?? 'N/A', // Fetch from student model
                'Father Contact'            => $firstReceipt->student->father_contact ?? 'N/A', // Fetch from student model
                'Class'                     => $firstReceipt->student->schoolClass->class_name . '-' . $firstReceipt->student->section ?? 'N/A', // Fetch from student model
                'Total Fees'                => number_format($groupedReceipts->sum('actual_fees'), 2),
                'Paid Amount'               => number_format($groupedReceipts->sum('paid_amount'), 2),
                'Due Amount'                => number_format($groupedReceipts->sum('due_amount'), 2),
                'Discount'                  => number_format($groupedReceipts->sum('discount'), 2),
                'Payment Mode'              => $paymentHistory->payment_mode,
                'Transaction ID/Cheque No'  => (string) ($paymentHistory->payment_mode == 'cheque'
                    ? $paymentHistory->cheque_number
                    : ($paymentHistory->payment_mode == 'upi'
                        ? $paymentHistory->upi_transaction_number
                        : ''
                    )),
                'Date of Submit'            => \Carbon\Carbon::parse($firstReceipt->date_of_submit)->format('d-m-Y'),
                'Submitted By'              => ucwords($firstReceipt->submittedByUser->name)
            ];
        })->values(); // Convert to array

        return view('dashboard.reports.monthly_fees_collection', [
            'feesReceipts' => $formattedFeesReceipts,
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

        // Style row 7 (bold with top and bottom border)
        $sheet->getStyle('A9:M9')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK]
            ]
        ]);

        // Auto-size columns
        foreach (range('A', 'M') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

            // Get total paid amount for the current month
            $totalPaidAmount = SubmitFeesReceipt::whereMonth('date_of_submit', Carbon::now()->month)
                ->whereYear('date_of_submit', Carbon::now()->year)
                ->sum('paid_amount');
            
            // Get total discount for the current month
            $totalDiscount = SubmitFeesReceipt::whereMonth('date_of_submit', Carbon::now()->month)
                ->whereYear('date_of_submit', Carbon::now()->year)
                ->sum('discount');

                // Set date in B6
                // Set month name with year in B6
                $sheet->setCellValue('B6', 'Month : ' . now()->format('F Y'));

                $sheet->getStyle('B6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00'] // Yellow background
                    ]
                ]);

                // Set total paid amount in H6
                $sheet->setCellValue('E6', 'Total Paid : ₹' . number_format($totalPaidAmount, 2));
                $sheet->getStyle('E6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00'] // Yellow background
                    ]
                ]);

                // Set total discount in J6
                $sheet->setCellValue('F6', 'Total Discount : ₹' . number_format($totalDiscount, 2));
                $sheet->getStyle('F6')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00'] // Yellow background
                    ]
                ]);

                // Set header row (9th row) styling
                $sheet->getStyle('A9:M9')->applyFromArray([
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
                    $sheet->getStyle("A{$row}:M{$row}")->applyFromArray([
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
            }
        ];
    }

}
