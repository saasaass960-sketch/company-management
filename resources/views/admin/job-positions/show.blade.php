
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Job Position Details</h2>

    <a href="{{ route('admin.job-positions.index') }}" class="btn">
        Back to Job Positions
    </a>
</div>

<div class="card">

    <h3>{{ $jobPosition->title }}</h3>

    <p>
        <strong>Description:</strong>
        {{ $jobPosition->description ?: 'No description' }}
    </p>

    <p>
        <strong>Basic Salary:</strong>
        {{ number_format($jobPosition->basic_salary, 2) }}
    </p>

    <a
        href="{{ route('admin.job-positions.edit', $jobPosition) }}"
        class="btn btn-primary"
    >
        Edit Job Position
    </a>

</div>

<div class="card">
    <h3>Employees With This Job Position</h3>

    <table>
        <thead>
            <tr>
                <th>Employee Number</th>
                <th>Name</th>
                <th>Department</th>
                <th>Branch</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jobPosition->employees as $employee)
                <tr>
                    <td>{{ $employee->employee_number }}</td>

                    <td>
                        {{ $employee->first_name }}
                        {{ $employee->last_name }}
                    </td>

                    <td>{{ $employee->department->name }}</td>

                    <td>{{ $employee->department->branch->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
