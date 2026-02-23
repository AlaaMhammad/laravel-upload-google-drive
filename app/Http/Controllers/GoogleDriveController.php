<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DriveFile;

class GoogleDriveController extends Controller
{
    public function index()
    {
        return view('file-upload');
    }

    /**
     * Function: uploadFileToDrive
     * Description: to upload file into Google Drive
     */
    public function uploadFileToDrive(Request $request)
    {

        $request->validate([
            'file' => 'required|max:10240', // Max file size of 10MB
        ]);

        // Store the file in Google Drive
        $filePath = $request->file('file')->store('uploads',  'google');
        flash()->success('File uploaded and saved into the database successfully!');
        return back();
    }
}
