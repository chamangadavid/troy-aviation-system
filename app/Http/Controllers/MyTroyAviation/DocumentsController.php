<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\MyTroyAviation\Document;
use App\Models\MyTroyAviation\DocumentFolder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class DocumentsController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | DOCUMENT REPOSITORY INDEX
    |--------------------------------------------------------------------------
    */

    public function documentIndex()
    {
        $folders = DocumentFolder::with('creator:id,name')
            ->withCount('documents')
            ->orderBy('name')
            ->get();

        return Inertia::render('MyTroy-Aviation/Documents/Index', [
            'folders' => $folders,
            'currentFolder' => null,
            'documents' => [],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE FOLDER
    |--------------------------------------------------------------------------
    */

    public function storeFolder(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:document_folders,name',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DocumentFolder::create([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return back()->with(
            'success',
            'Folder created successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RENAME FOLDER
    |--------------------------------------------------------------------------
    */

    public function renameFolder(Request $request, $id)
    {
        $folder = DocumentFolder::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('document_folders', 'name')
                    ->ignore($folder->id),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $folder->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with(
            'success',
            'Folder renamed successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE FOLDER AND ITS CONTENTS
    |--------------------------------------------------------------------------
    */

    public function deleteFolder($id)
    {
        $folder = DocumentFolder::findOrFail($id);

        $folderId = $folder->id;

        DB::transaction(function () use ($folder) {

            // Deletes associated document database records
            // through the cascade foreign key.
            $folder->delete();

        });

        // Delete the actual uploaded files and directory.
        Storage::disk('local')->deleteDirectory(
            "document-repository/{$folderId}"
        );

        return redirect()
            ->route('troy-aviation.documents.index')
            ->with(
                'success',
                'Folder and all its documents deleted successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | OPEN FOLDER
    |--------------------------------------------------------------------------
    */

    public function openFolder($id)
    {
        $folder = DocumentFolder::with('creator:id,name')
            ->withCount('documents')
            ->findOrFail($id);

        $folders = DocumentFolder::withCount('documents')
            ->orderBy('name')
            ->get();

        $documents = $folder->documents()
            ->with('uploader:id,name')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('MyTroy-Aviation/Documents/Index', [
            'folders' => $folders,
            'currentFolder' => $folder,
            'documents' => $documents,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPLOAD DOCUMENTS
    |--------------------------------------------------------------------------
    */

    public function uploadDocument(Request $request, $folderId)
    {
        $folder = DocumentFolder::findOrFail($folderId);

        $validated = $request->validate([

            'documents' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'documents.*' => [
                'required',
                'file',
                'max:20480',

                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png',
            ],

        ], [

            'documents.required' =>
                'Please select at least one document.',

            'documents.*.max' =>
                'Each document must not exceed 20MB.',

            'documents.*.mimes' =>
                'Unsupported document format.',

        ]);

        foreach ($validated['documents'] as $file) {

            // Store documents securely on Laravel's private local disk.
            $filePath = $file->store(
                "document-repository/{$folder->id}",
                'local'
            );

            Document::create([

                'document_folder_id' => $folder->id,

                'name' => $file->getClientOriginalName(),

                'original_name' => $file->getClientOriginalName(),

                'file_path' => $filePath,

                'mime_type' => $file->getMimeType(),

                'file_size' => $file->getSize(),

                'uploaded_by' => Auth::id(),

            ]);
        }

        return back()->with(
            'success',
            'Documents uploaded successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD DOCUMENT
    |--------------------------------------------------------------------------
    */

    public function downloadDocument($id)
    {
        $document = Document::findOrFail($id);

        $disk = Storage::disk('local');

        // Confirm that the physical file exists.
        abort_unless(
            $disk->exists($document->file_path),
            404,
            'The requested document could not be found.'
        );

        return $disk->download(
            $document->file_path,
            $document->original_name
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE INDIVIDUAL DOCUMENT
    |--------------------------------------------------------------------------
    */

    public function deleteDocument($id)
    {
        $document = Document::findOrFail($id);

        $folderId = $document->document_folder_id;

        // Delete the physical file.
        Storage::disk('local')->delete(
            $document->file_path
        );

        // Delete the database record.
        $document->delete();

        return back()->with(
            'success',
            'Document deleted successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PUBLIC DOCUMENT REPOSITORY
    |--------------------------------------------------------------------------
    */

    /**
     * Fetch all document folders.
     */
    public function publicFolders()
    {
        $folders = DocumentFolder::query()
            ->withCount('documents')
            ->orderBy('name', 'asc')
            ->get([
                'id',
                'name',
                'description',
                'created_at',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Document folders retrieved successfully.',
            'folders' => $folders,
        ]);
    }


    /**
     * Fetch documents inside a folder.
     */

    public function publicFolderDocuments($id)
    {
        $folder = DocumentFolder::findOrFail($id);

        $documents = $folder->documents()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($document) {

                return [
                    'id' => $document->id,
                    'name' => $document->original_name,
                    'original_name' => $document->original_name,
                    'description' => $document->description,

                    'file_type' => pathinfo(
                        $document->original_name,
                        PATHINFO_EXTENSION
                    ),

                    'file_size' => $document->file_size,
                    'mime_type' => $document->mime_type,
                    'created_at' => $document->created_at,
                    'updated_at' => $document->updated_at,

                    'download_url' => route(
                        'public.documents.download',
                        $document->id
                    ),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Folder documents retrieved successfully.',

            'folder' => [
                'id' => $folder->id,
                'name' => $folder->name,
                'description' => $folder->description,
            ],

            'documents' => $documents,
        ]);
    }

    public function downloadPublicDocument($id)
    {
        $document = Document::findOrFail($id);

        $filePath = $document->file_path;

        abort_if(!$filePath, 404, 'Document file path is missing.');

        // Check public storage first
        if (Storage::disk('public')->exists($filePath)) {
            $disk = Storage::disk('public');
        }
        // Check local storage next
        elseif (Storage::disk('local')->exists($filePath)) {
            $disk = Storage::disk('local');
        }
        else {
            return response()->json([
                'success' => false,
                'message' => 'Document file not found on either storage disk.',
                'file_path' => $filePath,
            ], 404);
        }

        $fileName = $document->original_name
            ?: basename($filePath);

        return $disk->download(
            $filePath,
            $fileName,
            [
                'Content-Type' => $document->mime_type
                    ?: 'application/octet-stream',
            ]
        );
    }






}
