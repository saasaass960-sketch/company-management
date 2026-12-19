
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Employee Details</h2>

    <a href="{{ route('hr.employees.index') }}" class="btn">
        Back to Employees
    </a>
</div>

<div class="card">

    @if ($employee->profile_image)
        <img
            src="{{ asset('storage/' . $employee->profile_image) }}"
            alt="Employee"
            width="130"
        >
    @endif

    <h3>
        {{ $employee->first_name }}
        {{ $employee->last_name }}
    </h3>

    <p><strong>Employee Number:</strong> {{ $employee->employee_number }}</p>
    <p><strong>Email:</strong> {{ $employee->email }}</p>
    <p><strong>Phone:</strong> {{ $employee->phone ?: 'Not provided' }}</p>
    <p><strong>Address:</strong> {{ $employee->address ?: 'Not provided' }}</p>

    <p>
        <strong>Date of Birth:</strong>
        {{ $employee->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}
    </p>

    <p><strong>Gender:</strong> {{ $employee->gender ? ucfirst($employee->gender) : 'Not provided' }}</p>
    <p><strong>Hire Date:</strong> {{ $employee->hire_date->format('Y-m-d') }}</p>

    <hr>

    <p><strong>Branch:</strong> {{ $employee->department->branch->name }}</p>
    <p><strong>Department:</strong> {{ $employee->department->name }}</p>
    <p><strong>Job Position:</strong> {{ $employee->job->title }}</p>
    <p><strong>Basic Salary:</strong> {{ number_format($employee->basic_salary, 2) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($employee->status) }}</p>

    <a
        href="{{ route('hr.employees.edit', $employee) }}"
        class="btn btn-primary"
    >
        Edit Employee
    </a>

</div>

<div class="card">
    <h3>Employee Documents</h3>

    <form
        action="{{ route('hr.employees.documents.store', $employee) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="form-group">
            <label for="document_name">Document Name</label>

            <input
                type="text"
                name="document_name"
                id="document_name"
                value="{{ old('document_name') }}"
                placeholder="Example: Employment Contract"
                required
            >

            @error('document_name')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="document_type">Document Type</label>

            <select name="document_type" id="document_type">
                <option value="">Select Type</option>

                <option value="Contract" @selected(old('document_type') == 'Contract')>
                    Contract
                </option>

                <option value="ID" @selected(old('document_type') == 'ID')>
                    ID
                </option>

                <option value="Certificate" @selected(old('document_type') == 'Certificate')>
                    Certificate
                </option>

                <option value="Experience" @selected(old('document_type') == 'Experience')>
                    Experience
                </option>

                <option value="Other" @selected(old('document_type') == 'Other')>
                    Other
                </option>
            </select>

            @error('document_type')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="document_file">Choose File</label>

            <input
                type="file"
                name="document_file"
                id="document_file"
                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                required
            >

            @error('document_file')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Upload Document
        </button>
    </form>

    <hr>

    <h3>Uploaded Documents</h3>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Document Name</th>
                    <th>Type</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($employee->documents as $document)
                    <tr>
                        <td>{{ $document->document_name }}</td>

                        <td>{{ $document->document_type ?: 'Other' }}</td>

                        <td>{{ $document->created_at->format('Y-m-d') }}</td>

                        <td>
                            <a
                                href="{{ route('hr.employees.documents.download', [$employee, $document]) }}"
                                class="btn btn-sm"
                            >
                                Download
                            </a>

                            <form
                                action="{{ route('hr.employees.documents.destroy', [$employee, $document]) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this document?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No documents uploaded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


@endsection
