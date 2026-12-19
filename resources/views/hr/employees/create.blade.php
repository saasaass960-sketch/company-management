
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Add New Employee</h2>

    <a href="{{ route('hr.employees.index') }}" class="btn">
        Back to Employees
    </a>
</div>

<div class="card">
    <form
        action="{{ route('hr.employees.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        @include('hr.employees._form')
    </form>
</div>

@endsection
