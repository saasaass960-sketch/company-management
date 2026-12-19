@extends('layouts.admin')

@section('title', 'Add Branch')

@section('content')

    <h1>Add New Branch</h1>

    <form action="{{ route('admin.branches.store') }}" method="POST">

        @csrf

        @include('admin.branches._form')

        <button type="submit" class="btn btn-success">
            Save Branch
        </button>

        <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

@endsection