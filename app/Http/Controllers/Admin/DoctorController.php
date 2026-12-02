<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Doctor;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $cases = CaseStudy::orderBy('case_number')->get();
        $search = trim((string) $request->query('search'));
        $caseFilter = $request->filled('case') && (int) $request->query('case') > 0 ? (int) $request->query('case') : null;
        $doctors = Doctor::query()
            ->with(['responses.question'])
            ->withCount('responses')
            ->when($caseFilter, fn ($query) => $query->where(function ($inner) use ($caseFilter) {
                $inner->where('selected_case', $caseFilter)
                    ->orWhereHas('responses', fn ($responseQuery) => $responseQuery->where('case_number', $caseFilter));
            }))
            ->when($search, fn ($query) => $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('degree', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            }))
            ->latest()
            ->get();

        return view('admin.doctors.index', compact('doctors', 'search', 'caseFilter', 'cases'));
    }

    public function toggle(Doctor $doctor): RedirectResponse
    {
        $doctor->update(['is_active' => ! $doctor->is_active]);

        return back()->with('success', 'Doctor status updated.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        $doctor->delete();

        return back()->with('swal_success', 'Doctor and all associated responses were deleted successfully.');
    }

    public function export(): StreamedResponse
    {
        $questions = Question::orderBy('case_number')->orderBy('sort_order')->orderBy('id')->get();
        $doctors = Doctor::with(['responses' => fn ($query) => $query->orderBy('question_id'), 'responses.question'])
            ->orderBy('id')
            ->get();

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getProperties()
            ->setCreator(config('app.name'))
            ->setTitle('Doctor responses')
            ->setDescription('Registered doctors and their assessment responses');

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Doctor Responses');
        $sheet->setShowGridlines(false);

        $headers = array_merge(
            ['Doctor Name', 'Specialty', 'Email', 'Phone Number', 'State', 'City', 'Case'],
            $questions->map(fn (Question $question) => $question->question_title
                ? $question->question_title.' - '.$question->question_text
                : $question->question_text)->all(),
            ['Registered At (IST)', 'Last Login At (IST)'],
        );
        foreach ($headers as $index => $header) {
            $column = Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValueExplicit($column.'1', $this->excelSafe($header), DataType::TYPE_STRING);
        }

        $registeredAtColumnIndex = count($headers) - 1;
        $registeredAtColumn = Coordinate::stringFromColumnIndex($registeredAtColumnIndex);
        $lastLoginAtColumn = Coordinate::stringFromColumnIndex(count($headers));
        $lastColumn = $lastLoginAtColumn;

        $row = 2;
        foreach ($doctors as $doctor) {
            foreach ([
                'A' => $doctor->name,
                'B' => $doctor->degree,
                'C' => $doctor->email,
                'D' => $doctor->mobile_number,
                'E' => $doctor->state,
                'F' => $doctor->city,
                'G' => $doctor->caseLabel(),
            ] as $column => $value) {
                $sheet->setCellValueExplicit($column.$row, $this->excelSafe($value), DataType::TYPE_STRING);
            }

            $responsesByQuestion = $doctor->responses->keyBy('question_id');
            foreach ($questions as $questionIndex => $question) {
                $column = Coordinate::stringFromColumnIndex(8 + $questionIndex);
                $response = $responsesByQuestion->get($question->id);
                $answer = $response ? implode(', ', $response->answer ?? []) : '';
                $sheet->setCellValueExplicit($column.$row, $this->excelSafe($answer), DataType::TYPE_STRING);
            }

            if ($doctor->created_at) {
                $registeredAt = $doctor->created_at->copy()->timezone('Asia/Kolkata');
                $sheet->setCellValue($registeredAtColumn.$row, Date::PHPToExcel($registeredAt));
            }
            if ($doctor->last_login_at) {
                $lastLoginAt = $doctor->last_login_at->copy()->timezone('Asia/Kolkata');
                $sheet->setCellValue($lastLoginAtColumn.$row, Date::PHPToExcel($lastLoginAt));
            }

            $row++;
        }

        $lastRow = max(1, $row - 1);
        $sheet->setAutoFilter('A1:'.$lastColumn.$lastRow);
        $sheet->getStyle('A1:'.$lastColumn.'1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'C81E2B']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getStyle('A1:'.$lastColumn.$lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('D9DEE3');
        if ($lastRow >= 2) {
            $sheet->getStyle('A2:'.$lastColumn.$lastRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
            $sheet->getStyle($registeredAtColumn.'2:'.$registeredAtColumn.$lastRow)->getNumberFormat()->setFormatCode('dd mmm yyyy, hh:mm AM/PM');
            $sheet->getStyle($lastLoginAtColumn.'2:'.$lastLoginAtColumn.$lastRow)->getNumberFormat()->setFormatCode('dd mmm yyyy, hh:mm AM/PM');
            if ($questions->isNotEmpty()) {
                $lastQuestionColumn = Coordinate::stringFromColumnIndex(7 + $questions->count());
                $sheet->getStyle('H2:'.$lastQuestionColumn.$lastRow)->getAlignment()->setWrapText(true);
            }
        }
        $sheet->getRowDimension(1)->setRowHeight(54);

        foreach ([
            'A' => 24, 'B' => 18, 'C' => 30, 'D' => 18, 'E' => 18, 'F' => 20, 'G' => 14,
        ] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        foreach ($questions as $questionIndex => $question) {
            $column = Coordinate::stringFromColumnIndex(8 + $questionIndex);
            $sheet->getColumnDimension($column)->setWidth(36);
        }
        $sheet->getColumnDimension($registeredAtColumn)->setWidth(23);
        $sheet->getColumnDimension($lastLoginAtColumn)->setWidth(23);

        $writer = new Xls($spreadsheet);
        $filename = 'doctor-responses-'.now('Asia/Kolkata')->format('Y-m-d').'.xls';

        return response()->streamDownload(function () use ($writer, $spreadsheet): void {
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
        ]);
    }

    private function excelSafe(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[=+\-@]/', $value) ? "'".$value : $value;
    }
}
