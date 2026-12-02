<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Show the upload form.
     */
    public function create()
    {
        return view('documents.create');
    }

    /**
     * Handle the file upload, extract metadata, persist, and redirect to the viewer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'upload' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:25600', // 25 MB (kilobytes)
            ],
        ]);

        $uploaded_file = $validated['upload'];

        // Store on the public disk -> storage/app/public/uploads/...
        $saved_file = Storage::disk('public')->putFile('uploads', $uploaded_file);

        if (!$saved_file) {
            return back()->withErrors(['message' => 'File could not be uploaded.']);
        }

        // Extract image dimensions. Only works on raster images,
        // so fall back gracefully for PDFs.
        $width = null;
        $height = null;
        $dpi = null;

        $real_path = $uploaded_file->getRealPath();

        if (str_starts_with($uploaded_file->getClientMimeType(), 'image/')) {
            $info = getimagesize($real_path);

            if ($info !== false) {
                $width = $info[0];
                $height = $info[1];

                // DPI is only reliably available in JPEG (EXIF/JFIF headers).
                // PNG files store it in a pHYs chunk which getimagesize does
                // not expose; leave null for those.
                if ($uploaded_file->getClientMimeType() === 'image/jpeg') {
                    $exif = @exif_read_data($real_path);

                    if ($exif && isset($exif['XResolution'])) {
                        $dpi = (int) round((float) $exif['XResolution']);
                    }
                }
            }
        }

        // create() returns the model instance with the new row's id populated,
        // which is exactly what we need for the redirect below.
        $document = Document::create([
            'path'          => $saved_file,
            'original_name' => $uploaded_file->getClientOriginalName(),
            'size_bytes'    => $uploaded_file->getSize(),
            'mime'          => $uploaded_file->getClientMimeType(),
            'width'         => $width,
            'height'        => $height,
            'dpi'           => $dpi,
        ]);

        return redirect()->route('documents.show', $document);
    }

    /**
     * Display a stored document with its metadata.
     */
    public function show(Document $document)
    {
        $disk = Storage::disk('public');

        $properties = [
            'Original name' => $document->original_name,
            'File size'     => number_format($document->size_bytes) . ' bytes',
            'MIME type'     => $document->mime,
            'Dimensions'    => $document->width && $document->height
                                ? $document->width . ' x ' . $document->height . ' px'
                                : 'n/a',
            'DPI'           => $document->dpi ?? 'n/a',
            'Stored path'   => $document->path,
        ];

        return view('documents.show', [
            'document'   => $document,
            'file_url'   => $disk->url($document->path),
            'properties' => $properties,
        ]);
    }

    public function options(Request $request, Document $document) {

    }
}
