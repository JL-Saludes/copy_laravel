@extends('layout')

@section('title', 'Apply for Admission')

@section('content')
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="d-flex gap-2">
        <a href="{{ url('/admin/programs') }}" class="btn btn-primary">Manage Programs</a>
        <a href="{{ url('/admin/programs/create') }}" class="btn btn-success">Add New Program</a>
    </div>
@endsection