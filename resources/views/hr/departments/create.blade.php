
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Create Department</h2>
    <a href="{{ route('hr.departments.index') }}" class="btn">
        Back to Departments
    </a>
</div>

<div class="card">
    <form action="{{ route('hr.departments.store') }}" method="POST">
        @csrf

        @include('hr.departments._form')
    </form>
</div>

@endsection
