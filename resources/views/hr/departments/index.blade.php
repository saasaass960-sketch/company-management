
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Departments Management</h2>

    <a href="{{ route('hr.departments.create') }}" class="btn btn-primary">
        + Add Department
    </a>
</div>

<div class="card">

    <form method="GET" action="{{ route('hr.departments.index') }}"
          class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Search department..."
            value="{{ request('search') }}"
        >

        <select name="branch_id">
            <option value="">All Branches</option>

            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}"
                    @selected(request('branch_id') == $branch->id)>
                    {{ $branch->name }}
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

        <a href="{{ route('hr.departments.index') }}" class="btn">
            Reset
        </a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Department</th>
                    <th>Branch</th>
                    <th>Employees</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td>{{ $departments->firstItem() + $loop->index }}</td>

                        <td>{{ $department->name }}</td>

                        <td>{{ $department->branch->name }}</td>

                        <td>{{ $department->employees_count }}</td>

                        <td>
                            <span class="badge {{ $department->status == 'active' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($department->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('hr.departments.show', $department) }}"
                               class="btn btn-sm">
                                View
                            </a>

                            <a href="{{ route('hr.departments.edit', $department) }}"
                               class="btn btn-sm">
                                Edit
                            </a>

                            <form
                                action="{{ route('hr.departments.destroy', $department) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this department?')"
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
                        <td colspan="6">No departments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $departments->links() }}

</div>

@endsection
