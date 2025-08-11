<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Doctor::query();
        
        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $doctors = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.doctors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email',
            'info1' => 'nullable|string',
            'info2' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,unsubscribed',
        ]);

        Doctor::create($validated);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctors.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctors.edit', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $doctor = Doctor::findOrFail($id);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email,' . $id,
            'info1' => 'nullable|string',
            'info2' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,unsubscribed',
        ]);

        $doctor->update($validated);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor deleted successfully!');
    }

    /**
     * Import doctors from Excel file
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Remove header row
            $headers = array_shift($rows);
            
            // Validate headers
            $expectedHeaders = ['first_name', 'last_name', 'email', 'info1', 'info2', 'notes'];
            $headerMap = [];
            
            foreach ($expectedHeaders as $expected) {
                $found = false;
                foreach ($headers as $index => $header) {
                    if (strtolower(trim($header)) === $expected) {
                        $headerMap[$expected] = $index;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    return back()->withErrors(['excel_file' => "Missing required column: {$expected}"]);
                }
            }

            $imported = 0;
            $errors = [];
            $rowNumber = 2; // Start from row 2 (after header)

            DB::beginTransaction();

            foreach ($rows as $row) {
                if (empty(array_filter($row))) continue; // Skip empty rows

                $data = [
                    'first_name' => trim($row[$headerMap['first_name']] ?? ''),
                    'last_name' => trim($row[$headerMap['last_name']] ?? ''),
                    'email' => trim($row[$headerMap['email']] ?? ''),
                    'info1' => trim($row[$headerMap['info1']] ?? ''),
                    'info2' => trim($row[$headerMap['info2']] ?? ''),
                    'notes' => trim($row[$headerMap['notes']] ?? ''),
                    'status' => 'active',
                ];

                // Validate row data
                $validator = Validator::make($data, [/* 
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255', */
                    'email' => 'required|email|unique:doctors,email',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Row {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    $rowNumber++;
                    continue;
                }

                try {
                    Doctor::create($data);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                }

                $rowNumber++;
            }

            DB::commit();

            $message = "Successfully imported {$imported} doctors.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode('; ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " and " . (count($errors) - 5) . " more errors.";
                }
            }

            return redirect()->route('admin.doctors.index')
                ->with('success', $message)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['excel_file' => 'Error importing file: ' . $e->getMessage()]);
        }
    }

    /**
     * Export doctors to Excel
     */
    public function export(Request $request)
    {
        $query = Doctor::query();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $doctors = $query->orderBy('created_at', 'desc')->get();

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $headers = ['ID', 'First Name', 'Last Name', 'Email', 'Info 1', 'Info 2', 'Notes', 'Status', 'Created At'];
        foreach ($headers as $index => $header) {
            $sheet->setCellValue(chr(65 + $index) . '1', $header);
        }

        // Add data
        $row = 2;
        foreach ($doctors as $doctor) {
            $sheet->setCellValue('A' . $row, $doctor->id);
            $sheet->setCellValue('B' . $row, $doctor->first_name);
            $sheet->setCellValue('C' . $row, $doctor->last_name);
            $sheet->setCellValue('D' . $row, $doctor->email);
            $sheet->setCellValue('E' . $row, $doctor->info1);
            $sheet->setCellValue('F' . $row, $doctor->info2);
            $sheet->setCellValue('G' . $row, $doctor->notes);
            $sheet->setCellValue('H' . $row, $doctor->status);
            $sheet->setCellValue('I' . $row, $doctor->created_at->format('Y-m-d H:i:s'));
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Create the Excel file
        $writer = new Xlsx($spreadsheet);
        
        // Generate filename with timestamp
        $filename = 'doctors_export_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        // Set headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Save file to output
        $writer->save('php://output');
        exit;
    }

    /**
     * Bulk update doctor status
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'doctor_ids' => 'required|array',
            'doctor_ids.*' => 'exists:doctors,id',
            'status' => 'required|in:active,inactive,unsubscribed',
        ]);

        Doctor::whereIn('id', $request->doctor_ids)
            ->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Doctors updated successfully!'
        ]);
    }
}
