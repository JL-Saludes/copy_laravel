@extends('layout')

@section('title', 'Apply for admission')

@section('content')
    <h1 class="mb-3">Apply for Admission</h1>
    <p>Please complete the form to submit your application.</p>

    <form method="POST" action="{{ route('applicant.application.store') }}" class="mt-4">
        @csrf

        <div class="mb-3">
            <label for="program_id" class="form-label">Program</label>
            <select id="program_id" name="program_id" class="form-select" required>
                <option value="">Select a program</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>
                        {{ $program->name }} ({{ $program->code }})
                    </option>
                @endforeach
            </select>
            @error('program_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="first_name" class="form-label">First name</label>
                <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="form-control" required>
                @error('first_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="middle_name" class="form-label">Middle name</label>
                <input id="middle_name" name="middle_name" value="{{ old('middle_name') }}" class="form-control">
                @error('middle_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="last_name" class="form-label">Last name</label>
                <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="form-control" required>
                @error('last_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="birth_date" class="form-label">Birth date</label>
                <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}" class="form-control" required>
                @error('birth_date') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="sex" class="form-label">Sex</label>
                <select id="sex" name="sex" class="form-select" required>
                    <option value="">Select</option>
                    <option value="female" @selected(old('sex') === 'female')>Female</option>
                    <option value="male" @selected(old('sex') === 'male')>Male</option>
                </select>
                @error('sex') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="contact_number" class="form-label">Contact number</label>
                <input id="contact_number" name="contact_number" value="{{ old('contact_number') }}" class="form-control" required>
                @error('contact_number') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea id="address" name="address" class="form-control" required>{{ old('address') }}</textarea>
            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="last_school_attended" class="form-label">Last school attended</label>
                <input id="last_school_attended" name="last_school_attended" value="{{ old('last_school_attended') }}" class="form-control" required>
                @error('last_school_attended') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="general_average" class="form-label">General average</label>
                <input id="general_average" type="number" step="0.01" min="75" max="100" name="general_average" value="{{ old('general_average') }}" class="form-control" required>
                @error('general_average') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Submit application</button>
    </form>
@endsection