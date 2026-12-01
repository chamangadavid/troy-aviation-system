<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MyTroyAviation\Aircrafts;
use App\Models\MyTroyAviation\AircraftDocuments;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AircraftDocumentsController extends Controller
{
    /**
     * Allowed aircraft document categories.
     */
    private const DOCUMENT_TYPES = [
        'Certificate of Registration',
        'Certificate of Airworthiness',
        'Aircraft Insurance',
        'Radio Station Licence',
        'Noise Certificate',
        'Maintenance Records',
        'Aircraft Inspection Reports',
        'Import / Export Documents',
        'Operating Licence / Permits',
        'Other Documents',
    ];

    /**
     * Storage disk for private aircraft documents.
     */
    private const STORAGE_DISK = 'local';

    /**
     * Upload a new aircraft document.
     */
    public function store(Request $request, Aircrafts $aircraft)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'document_type' => [
                'required',
                'string',
                Rule::in(self::DOCUMENT_TYPES),
            ],

            'document_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'issuing_authority' => [
                'nullable',
                'string',
                'max:255',
            ],

            'issue_date' => [
                'nullable',
                'date',
            ],

            'expiry_date' => [
                'nullable',
                'date',
                'after_or_equal:issue_date',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'document_file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $file = $request->file('document_file');

        // Generate a random storage filename.
        $extension = strtolower($file->getClientOriginalExtension());

        $fileName = Str::uuid() . '.' . $extension;

        // Store privately, grouped by aircraft.
        $filePath = $file->storeAs(
            'aircraft-documents/' . $aircraft->id,
            $fileName,
            self::STORAGE_DISK
        );

        if (!$filePath) {
            return back()->withErrors([
                'document_file' => 'The document could not be stored. Please try again.',
            ]);
        }

        try {
            AircraftDocuments::create([
                'aircraft_id' => $aircraft->id,
                'title' => $validated['title'],
                'document_type' => $validated['document_type'],
                'document_number' => $validated['document_number'] ?? null,
                'issuing_authority' => $validated['issuing_authority'] ?? null,
                'issue_date' => $validated['issue_date'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'description' => $validated['description'] ?? null,

                'file_path' => $filePath,
                'original_file_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),

                'uploaded_by' => $request->user()->id,
            ]);
        } catch (\Throwable $exception) {
            // Remove the uploaded file if database insertion fails.
            Storage::disk(self::STORAGE_DISK)->delete($filePath);

            report($exception);

            return back()->withErrors([
                'document_file' => 'Unable to save the document record. Please try again.',
            ]);
        }

        return back()->with('success', 'Aircraft document uploaded successfully.');
    }

    public function view(Aircrafts $aircraft, AircraftDocuments $document)
    {
        $this->ensureDocumentBelongsToAircraft($aircraft, $document);

        $disk = Storage::disk(self::STORAGE_DISK);

        abort_unless(
            $disk->exists($document->file_path),
            404,
            'Document file not found.'
        );

        $path = $disk->path($document->file_path);

        return response()->file($path, [
            'Content-Type' => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' .
                addcslashes($document->original_file_name, '"\\') . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function download(Aircrafts $aircraft, AircraftDocuments $document)
    {
        $this->ensureDocumentBelongsToAircraft($aircraft, $document);

        $disk = Storage::disk(self::STORAGE_DISK);

        abort_unless(
            $disk->exists($document->file_path),
            404,
            'Document file not found.'
        );

        return $disk->download(
            $document->file_path,
            $document->original_file_name
        );
    }

    public function destroy(Aircrafts $aircraft, AircraftDocuments $document)
    {
        $this->ensureDocumentBelongsToAircraft($aircraft, $document);

        $disk = Storage::disk(self::STORAGE_DISK);

        DB::transaction(function () use ($document) {
            $document->delete();
        });

        // Delete the physical file after deleting its database record.
        if ($disk->exists($document->file_path)) {
            $deleted = $disk->delete($document->file_path);

            if (!$deleted) {
                report(new \RuntimeException(
                    'Could not delete aircraft document file: ' . $document->file_path
                ));

                return back()->with(
                    'warning',
                    'The document record was deleted, but its stored file could not be removed.'
                );
            }
        }

        return back()->with('success', 'Aircraft document deleted successfully.');
    }
    private function ensureDocumentBelongsToAircraft(Aircrafts $aircraft, AircraftDocuments $document): void 
    {
        abort_unless(
            (int) $document->aircraft_id === (int) $aircraft->id,
            404,
            'Document not found for this aircraft.'
        );
    }


/**
 * Display all documents belonging to an aircraft.
 */
public function index(Aircrafts $aircraft): Response
{
    $documents = $aircraft->documents()
        ->with('uploader:id,name')
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $statistics = [
        'total' => $aircraft->documents()->count(),

        'expired' => $aircraft->documents()
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->count(),

        'expiring_soon' => $aircraft->documents()
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays(30)->toDateString())
            ->count(),

        'without_expiry' => $aircraft->documents()
            ->whereNull('expiry_date')
            ->count(),
    ];

    return Inertia::render(
        'MyTroy-Aviation/Products/Aircrafts/Documents/Index',
        [
            'aircraft' => $aircraft,
            'documents' => $documents,
            'statistics' => $statistics,

            'documentTypes' => [
                'Certificate of Registration',
                'Certificate of Airworthiness',
                'Aircraft Insurance',
                'Radio Station Licence',
                'Noise Certificate',
                'Maintenance Records',
                'Aircraft Inspection Reports',
                'Import / Export Documents',
                'Operating Licence / Permits',
                'Other Documents',
            ],
        ]
    );
}


}
