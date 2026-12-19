
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Employees Management</h2>

    <a href="{{ route('hr.employees.create') }}" class="btn btn-primary">
        + Add Employee
    </a>
</div>

<div class="card">

    <form method="GET"
          action="{{ route('hr.employees.index') }}"
          class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Search by name, number or email..."
            value="{{ request('search') }}"
        >

        <select name="department_id">
            <option value="">All Departments</option>

            @foreach ($departments as $department)
                <option
                    value="{{ $department->id }}"
                    @selected(request('department_id') == $department->id)
                >
                    {{ $department->name }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">All Statuses</option>
            <option value="active" @selected(request('status') == 'active')>
                Active
            </option>
            <option value="inactive" @selected(request('status') == 'inactive')>
                Inactive
            </option>
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>

        <a href="{{ route('hr.employees.index') }}" class="btn">Reset</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee Number</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Job</th>
                    <th>Basic Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>{{ $employees->firstItem() + $loop->index }}</td>

                        <td>{{ $employee->employee_number }}</td>

                        <td>
                            {{ $employee->first_name }}
                            {{ $employee->last_name }}
                        </td>

                        <td>{{ $employee->department->name }}</td>

                        <td>{{ $employee->job->title }}</td>

                        <td>{{ number_format($employee->basic_salary, 2) }}</td>

                        <td>
                            <span class="badge {{ $employee->status == 'active' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('hr.employees.show', $employee) }}"
                                class="btn btn-sm"
                            >
                                View
                            </a>

                            <a
                                href="{{ route('hr.employees.edit', $employee) }}"
                                class="btn btn-sm"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('hr.employees.destroy', $employee) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this employee?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $employees->links() }}

</div>

@endsection
