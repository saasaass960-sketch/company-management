@extends('layouts.admin')

@section('title', 'Branches')

@section('content')

    <h1>Branches Management</h1>

    <a href="{{ route('admin.branches.create') }}" class="btn">
        + Add New Branch
    </a>

    <br><br>

    <form action="{{ route('admin.branches.index') }}"
          method="GET"
          class="filter-form">

        <div class="form-group">
            <label>Search Branch</label>

            <input
                type="text"
                name="search"
                placeholder="Search by branch name..."
                value="{{ request('search') }}"
            >
        </div>

        <div class="form-group">
            <label>Status</label>

            <select name="status">
                <option value="">All Statuses</option>

                <option value="active"
                    @selected(request('status') === 'active')>
                    Active
                </option>

                <option value="inactive"
                    @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>
        </div>

        <div class="actions">
            <button type="submit" class="btn">
                Filter
            </button>

            <a href="{{ route('admin.branches.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>#</th>
                    <th>Branch Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Departments</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($branches as $branch)

                    <tr>
                        <td>{{ $branches->firstItem() + $loop->index }}</td>

                        <td>{{ $branch->name }}</td>

                        <td>{{ $branch->phone ?? '-' }}</td>

                        <td>{{ $branch->email ?? '-' }}</td>

                        <td>{{ $branch->departments_count }}</td>

                        <td>
                            <span class="badge {{ $branch->status === 'active' ? 'active-badge' : 'inactive-badge' }}">
                                {{ ucfirst($branch->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('admin.branches.show', $branch) }}"
                                   class="btn">
                                    View
                                </a>

                                <a href="{{ route('admin.branches.edit', $branch) }}"
                                   class="btn btn-success">
                                    Edit
                                </a>

                                <form action="{{ route('admin.branches.destroy', $branch) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this branch?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align: center;">
                            No branches found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $branches->links() }}
    </div>

@endsection