<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    //
    public function store(Request $request)
    {
        $validated = $request->validate([
            'upload' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:25600',
            ],
        ]);

        $uploaded_file = $validated['upload']; // an UploadedFile instance

        # assigns a hash-based name under uploads/
        if ( !Storage::putFile('uploads', $uploaded_file )) {
            return back()->withErrors(['message' => 'File could not be uploaded.']);
        }
    }
}
