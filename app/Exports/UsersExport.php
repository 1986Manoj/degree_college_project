<?php
namespace App\Exports;

use App\Models\User;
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

class UsersExport implements FromView, WithDrawings, WithStyles, WithEvents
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
        return view('dashboard.reports.users', [
            'users' => User::all(),
            'client' => $this->client,
            'school' => $this->school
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
        $sheet->getStyle('A7:E7')->applyFromArray([
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK]
            ]
        ]);

        // Auto-size columns
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Set print settings
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);

                // Repeat first 7 rows on every printed page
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
