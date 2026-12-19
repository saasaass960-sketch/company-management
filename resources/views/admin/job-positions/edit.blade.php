
@extends('layouts.admin')

@section('content')

<div class="page-header">
    <h2>Edit Job Position</h2>

    <a href="{{ route('admin.job-positions.index') }}" class="btn">
        Back to Job Positions
    </a>
</div>

<div class="card">
    <form
        action="{{ route('admin.job-positions.update', $jobPosition) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        @include('admin.job-positions._form')
    </form>
</div>

@endsection
