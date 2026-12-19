
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Department Details</h2>

    <a href="{{ route('hr.departments.index') }}" class="btn">
        Back to Departments
    </a>
</div>

<div class="card">

    <h3>{{ $department->name }}</h3>

    <p>
        <strong>Branch:</strong>
        {{ $department->branch->name }}
    </p>

    <p>
        <strong>Description:</strong>
        {{ $department->description ?: 'No description' }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ ucfirst($department->status) }}
    </p>

    <a href="{{ route('hr.departments.edit', $department) }}"
       class="btn btn-primary">
        Edit Department
    </a>

</div>

<div class="card">
    <h3>Department Employees</h3>

    <table>
        <thead>
            <tr>
                <th>Employee Number</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->employee_number }}</td>

                    <td>
                        {{ $employee->first_name }}
                        {{ $employee->last_name }}
                    </td>

                    <td>{{ $employee->email }}</td>

                    <td>{{ ucfirst($employee->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No employees in this department.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $employees->links() }}
</div>

@endsection
