@extends('layout')

@section('title', 'Application Documents')

@section('content')
    <h1 class="mb-3">Application Documents</h1>

    <a href="{{ route('applicant.documents.create') }}" class="btn btn-primary mb-3">Upload a document</a>

    @if ($documents->isEmpty())
        <p>No documents have been uploaded.</p>
    @else
        <ul class="list-group">
            @foreach ($documents as $document)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $document->label() }} — {{ $document->original_name }}</span>
                    <span class="d-flex gap-2">
                        <a href="{{ route('applicant.documents.show', $document) }}" class="btn btn-sm btn-outline-primary">Download</a>
                        <a href="{{ route('applicant.documents.edit', $document) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="POST" action="{{ route('applicant.documents.destroy', $document) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
