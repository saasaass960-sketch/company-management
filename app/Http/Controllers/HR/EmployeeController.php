<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department.branch', 'job']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('employee_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view(
            'hr.employees.index',
            compact('employees', 'departments')
        );
    }

    public function create()
    {
        $departments = Department::with('branch')
            ->orderBy('name')
            ->get();

        $jobs = Job::orderBy('title')->get();

        return view(
            'hr.employees.create',
            compact('departments', 'jobs')
        );
    }

    public function store(StoreEmployeeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')
                ->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()
            ->route('hr.employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load([
            'department.branch',
            'job',
            'documents',
        ]);

        return view('hr.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::with('branch')
            ->orderBy('name')
            ->get();

        $jobs = Job::orderBy('title')->get();

        return view(
            'hr.employees.edit',
            compact('employee', 'departments', 'jobs')
        );
    }

    public function update(
        UpdateEmployeeRequest $request,
        Employee $employee
    ) {
        $data = $request->validated();

        if ($request->hasFile('profile_image')) {
            if ($employee->profile_image) {
                Storage::disk('public')->delete($employee->profile_image);
            }

            $data['profile_image'] = $request->file('profile_image')
                ->store('employees', 'public');
        }

        $employee->update($data);

        return redirect()
            ->route('hr.employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('hr.employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
