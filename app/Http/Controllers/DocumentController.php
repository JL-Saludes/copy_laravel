<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Application;
use App\Models\ApplicationDocument;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Show the requirements page: the upload table and the submit button.
     */
    public function index(Application $application)
    {
        Gate::authorize('update', $application);

        $application->load(['documents', 'program']);

        $documentTypes = ApplicationDocument::TYPES;

        return view('documents.index', compact('application', 'documentTypes'));
    }

    /**
     * Upload (or replace) one requirement.
     */
    public function store(DocumentRequest $request, Application $application)
    {
        $file = $request->file('document');

        // Replace the old file of the same type, if any.
        $existing = $application->documents()
            ->where('type', $request->type)
            ->first();

        if ($existing) {
            Storage::disk('local')->delete($existing->path);
            $existing->delete();
        }

        // Store the file in storage/app/private/applications/{id}/
        $path = $file->store("applications/{$application->id}", 'local');

        $application->documents()->create([
            'type' => $request->type,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return back()->with(
            'success',
            ApplicationDocument::TYPES[$request->type].' uploaded successfully.'
        );
    }

    public function show(ApplicationDocument $document)
    {
        Gate::authorize('view', $document->application);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($disk->exists($document->path), 404);

        return $disk->response($document->path, $document->original_name);
    }

    public function destroy(ApplicationDocument $document)
    {
        Gate::authorize('update', $document->application);

        Storage::disk('local')->delete($document->path);
        $document->delete();

        return back()->with('success', 'Document removed.');
    }
}
