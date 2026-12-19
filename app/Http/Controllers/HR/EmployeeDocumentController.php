<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeDocumentRequest;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function store(
        StoreEmployeeDocumentRequest $request,
        Employee $employee
    ) {
        $filePath = $request->file('document_file')
            ->store('employee-documents/' . $employee->id, 'local');

        $employee->documents()->create([
            'document_name' => $request->validated('document_name'),
            'document_type' => $request->validated('document_type'),
            'file_path' => $filePath,
        ]);

        return redirect()
            ->route('hr.employees.show', $employee)
            ->with('success', 'Document uploaded successfully.');
    }

    public function download(
        Employee $employee,
        EmployeeDocument $document
    ) {
        if ($document->employee_id !== $employee->id) {
            abort(404);
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->document_name
        );
    }

    public function destroy(
        Employee $employee,
        EmployeeDocument $document
    ) {
        if ($document->employee_id !== $employee->id) {
            abort(404);
        }

        Storage::disk('local')->delete($document->file_path);

        $document->delete();

        return redirect()
            ->route('hr.employees.show', $employee)
            ->with('success', 'Document deleted successfully.');
    }
}
