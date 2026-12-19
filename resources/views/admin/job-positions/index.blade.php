
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Job Positions Management</h2>

    <a href="{{ route('admin.job-positions.create') }}"
       class="btn btn-primary">
        + Add Job Position
    </a>
</div>

<div class="card">

    <form method="GET"
          action="{{ route('admin.job-positions.index') }}"
          class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Search job title..."
            value="{{ request('search') }}"
        >

        <input
            type="number"
            name="min_salary"
            placeholder="Minimum salary"
            min="0"
            value="{{ request('min_salary') }}"
        >

        <input
            type="number"
            name="max_salary"
            placeholder="Maximum salary"
            min="0"
            value="{{ request('max_salary') }}"
        >

        <button type="submit" class="btn btn-primary">
            Filter
        </button>

        <a href="{{ route('admin.job-positions.index') }}" class="btn">
            Reset
        </a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Job Title</th>
                    <th>Basic Salary</th>
                    <th>Employees</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($jobPositions as $jobPosition)
                    <tr>
                        <td>
                            {{ $jobPositions->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $jobPosition->title }}</td>

                        <td>
                            {{ number_format($jobPosition->basic_salary, 2) }}
                        </td>

                        <td>{{ $jobPosition->employees_count }}</td>

                        <td>
                            <a
                                href="{{ route('admin.job-positions.show', $jobPosition) }}"
                                class="btn btn-sm"
                            >
                                View
                            </a>

                            <a
                                href="{{ route('admin.job-positions.edit', $jobPosition) }}"
                                class="btn btn-sm"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.job-positions.destroy', $jobPosition) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this job position?')"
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
                        <td colspan="5">No job positions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $jobPositions->links() }}

</div>

@endsection
