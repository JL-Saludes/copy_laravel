@extends('layout')

@section('title', $document ? 'Edit Document' : 'Upload Document')

@section('content')
    <h1 class="mb-3">{{ $document ? 'Edit Document' : 'Upload Document' }}</h1>

    <form
        method="POST"
        action="{{ $document ? route('applicant.documents.update', $document) : route('applicant.documents.store') }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($document)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="type" class="form-label">Document type</label>
            <select id="type" name="type" class="form-select" required>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $document?->type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">File (PDF, JPG, JPEG, or PNG; max 5 MB)</label>
            <input id="file" type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" @required(! $document)>
            @error('file') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save document</button>
        <a href="{{ route('applicant.documents.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
