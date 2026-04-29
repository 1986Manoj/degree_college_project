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

class OldStudentReportExport implements FromView, WithDrawings, WithStyles, WithEvents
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

        list($startYear, $endYear) = explode('-', $session);
       $newAdmissions = Student::where(function ($q) use ($startYear) {
        $q->whereYear('admission_date', '<>', $startYear)
          ->orWhereNull('admission_date')
          ->orWhere('admission_date', '');
    })
    ->orderBy('admission_date', 'asc')
    ->get();

            

        
        $columns = [
                        "roll_no",
                        "class_roll_no",
                        "admission_date",
                        "student_full_name",
                        "father_name",
                         "class",
                        "section",
                        "side",
                        "medium",
                        "stream",
                        "gender",
                        "category",
                        "dob",
                        "religion",
                        "group",
                        "blood_group",
                        "adhar_no",
                        "pen_no",
                        "sr_no",
                        "apaar_id",
                        "u_dise_no",
                        "apar_status",
                        "address",
                        "district",
                        "state",
                        "email",
                        "father_contact",
                        "contact_no_2",
                        "alternate_mobile_no",
                        "father_email",
                        "father_occupation",
                        "mother_name",
                        "mother_aadhar_no",
                        "mother_occupation",
                        "transport",
                        "transport_pick_location",
                        "route",
                        "session",
                        "nationality",
                        "active_status",
                        "updated_by",
                        "house_group",
                        "prev_school",
                        "prev_school_class",
                        "tc",
                        "pin_code",
                        "created_at",
                        "father_adhar_no",
                        "transport_start_date",
                        "board",
                        "transport_active_months",
                        "previous_class_obtained_number",
                        "previous_class_maximum_number",
                        "previous_class_percentage",
                        "submit_documents",
                        "alloted_vehicle",
                        "subjects_group",
                        "registration_type",
                        ];

        return view('dashboard.reports.old_student_report', [
            'students' => $newAdmissions,
            'columns' => $columns,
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
    // Merge for school name, address, contact
    $sheet->mergeCells('A1:Z2');
    $sheet->mergeCells('A3:Z3');
    $sheet->mergeCells('A4:Z4');

    $sheet->setCellValue('A1', $this->school ? $this->school->school_name : 'School Name Not Available');
    $sheet->setCellValue('A3', $this->school ? 'Address: ' . $this->school->address : 'Address Not Available');
    $sheet->setCellValue('A4', $this->school ? 'Contact: ' . $this->school->mobile_no : 'Contact Not Available');

    // Style school name
    $sheet->getStyle('A1')->applyFromArray([
        'font' => ['bold' => true, 'size' => 16],
        'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 15]
    ]);

    // Address + Contact styling
    $sheet->getStyle('A3')->applyFromArray([
        'font' => ['bold' => true, 'size' => 10],
        'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
    ]);

    $sheet->getStyle('A4')->applyFromArray([
        'font' => ['bold' => true, 'size' => 10],
        'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'indent' => 17]
    ]);

    // 🔥 YOUR NEW REPORT HEADER
    $sheet->mergeCells('A6:Z6');
    $sheet->setCellValue('A6', 'OLD STUDENT REPORT - SESSION ' . getCurrentSession());

    $sheet->getStyle('A6')->applyFromArray([
        'font' => ['bold' => true, 'size' => 14],
        'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        'borders' => [
            'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
        ]
    ]);

    // Style header row (Row 7)
    $sheet->getStyle('A7:BG7')->applyFromArray([
        'font' => ['bold' => true],
        'borders' => [
            'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK],
            'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK]
        ]
    ]);

    // Auto-size columns
    foreach (range('A', 'BF') as $column) {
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
