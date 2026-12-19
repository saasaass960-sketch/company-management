<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobPositionRequest;
use App\Http\Requests\UpdateJobPositionRequest;
use App\Models\Job;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::withCount('employees');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_salary')) {
            $query->where('basic_salary', '>=', $request->min_salary);
        }

        if ($request->filled('max_salary')) {
            $query->where('basic_salary', '<=', $request->max_salary);
        }

        $jobPositions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.job-positions.index', compact('jobPositions'));
    }

    public function create()
    {
        return view('admin.job-positions.create');
    }

    public function store(StoreJobPositionRequest $request)
    {
        Job::create($request->validated());

        return redirect()
            ->route('admin.job-positions.index')
            ->with('success', 'Job position created successfully.');
    }

    public function show(Job $jobPosition)
    {
        $jobPosition->load('employees.department.branch');

        return view(
            'admin.job-positions.show',
            compact('jobPosition')
        );
    }

    public function edit(Job $jobPosition)
    {
        return view(
            'admin.job-positions.edit',
            compact('jobPosition')
        );
    }

    public function update(
        UpdateJobPositionRequest $request,
        Job $jobPosition
    ) {
        $jobPosition->update($request->validated());

        return redirect()
            ->route('admin.job-positions.index')
            ->with('success', 'Job position updated successfully.');
    }

    public function destroy(Job $jobPosition)
    {
        if ($jobPosition->employees()->exists()) {
            return back()->with(
                'error',
                'This job position cannot be deleted because it has employees.'
            );
        }

        $jobPosition->delete();

        return redirect()
            ->route('admin.job-positions.index')
            ->with('success', 'Job position deleted successfully.');
    }
}
