@extends('layout')

@section('title', 'Programs List')

@section('content')
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Programs List</h1>
        <a href="{{ route('admin.programs.create') }}" class="btn btn-solid theme-primary">Create a New Program</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Code</th>
                <th>Program Name</th>
                <th>College</th>
                <th>Slots</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td>{{ $program->code }}</td>
                    <td>{{ $program->name }}</td>
                    <td>{{ $program->college }}</td>
                    <td>{{ $program->slots }}</td>
                    <td>
                        @if ($program->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
            <td>
                        <div style="display: flex; align-items: center; gap: 4px;">
                        <!-- View Button -->
                        <a href="{{ route('admin.programs.show', $program) }}" class="btn btn-sm btn-outline theme-secondary px-2 py-1">View</a>

                        <!-- Edit Button -->
                        <a href="{{ route('admin.programs.edit', $program) }}" class="btn btn-sm btn-outline theme-primary px-2 py-1">Edit</a>

                        <!-- Delete Form -->
                        <form action="{{ route('admin.programs.destroy', $program) }}" method="post" style="display: inline; margin: 0;" onsubmit="return confirm('Delete {{ $program->code }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline theme-danger px-2 py-1">Delete</button>
                    </form>
                </div>
            </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        No programs yet
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $programs->links() }}
    </div>
    
@endsection