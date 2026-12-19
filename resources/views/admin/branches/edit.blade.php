@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('content')

    <h1>Edit Branch</h1>

    <form action="{{ route('admin.branches.update', $branch) }}" method="POST">

        @csrf
        @method('PUT')

        @include('admin.branches._form')

        <button type="submit" class="btn btn-success">
            Update Branch
        </button>

        <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

@endsection