
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Edit Department</h2>
    <a href="{{ route('hr.departments.index') }}" class="btn">
        Back to Departments
    </a>
</div>

<div class="card">
    <form
        action="{{ route('hr.departments.update', $department) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        @include('hr.departments._form')
    </form>
</div>

@endsection
