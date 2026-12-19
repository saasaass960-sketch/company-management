
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Create Job Position</h2>

    <a href="{{ route('admin.job-positions.index') }}" class="btn">
        Back to Job Positions
    </a>
</div>

<div class="card">
    <form action="{{ route('admin.job-positions.store') }}" method="POST">
        @csrf

        @include('admin.job-positions._form')
    </form>
</div>

@endsection
