<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Branch;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::with('branch')
            ->withCount('employees');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $departments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $branches = Branch::orderBy('name')->get();

        return view(
            'hr.departments.index',
            compact('departments', 'branches')
        );
    }

    public function create()
    {
        $branches = Branch::orderBy('name')->get();

        return view('hr.departments.create', compact('branches'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()
            ->route('hr.departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load('branch');

        $employees = $department->employees()
            ->latest()
            ->paginate(10);

        return view(
            'hr.departments.show',
            compact('department', 'employees')
        );
    }

    public function edit(Department $department)
    {
        $branches = Branch::orderBy('name')->get();

        return view(
            'hr.departments.edit',
            compact('department', 'branches')
        );
    }

    public function update(
        UpdateDepartmentRequest $request,
        Department $department
    ) {
        $department->update($request->validated());

        return redirect()
            ->route('hr.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->withTrashed()->exists()) {
            return back()->with(
                'error',
                'This department cannot be deleted because it has employees.'
            );
        }

        $department->delete();

        return redirect()
            ->route('hr.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
