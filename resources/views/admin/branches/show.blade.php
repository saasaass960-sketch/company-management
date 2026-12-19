@extends('layouts.admin')

@section('title', 'Branch Details')

@section('content')

    <h1>Branch Details</h1>

    <table>

        <tr>
            <th>Branch Name</th>
            <td>{{ $branch->name }}</td>
        </tr>

        <tr>
            <th>Address</th>
            <td>{{ $branch->address ?? '-' }}</td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>{{ $branch->phone ?? '-' }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $branch->email ?? '-' }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ ucfirst($branch->status) }}</td>
        </tr>

        <tr>
            <th>Departments Count</th>
            <td>{{ $branch->departments->count() }}</td>
        </tr>

    </table>

    <br>

    <h2>Departments</h2>

    @forelse($branch->departments as $department)

        <p>
            {{ $department->name }}
            — {{ ucfirst($department->status) }}
        </p>

    @empty

        <p>No departments in this branch.</p>

    @endforelse

    <br>

    <a href="{{ route('admin.branches.edit', $branch) }}"
       class="btn btn-success">
        Edit Branch
    </a>

    <a href="{{ route('admin.branches.index') }}"
       class="btn btn-secondary">
        Back
    </a>

@endsection