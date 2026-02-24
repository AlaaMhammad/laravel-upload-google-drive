<?php

namespace App\Http\Controllers;

use App\Services\GoogleDriveService;
use Illuminate\Http\Request;

class GoogleDriveController extends Controller
{

    public function __construct(public GoogleDriveService $googleDriveService)
    {
    }

    public function index()
    {
        $this->googleDriveService->getAccessToken();
        return view('file-upload');
    }

    /**
     * Function: uploadFileToDrive
     * Description: to upload file into Google Drive
     */
    public function uploadFileToDrive(Request $request)
    {
        // Set the access token for the Google Drive client
        config(['filesystems.disks.google.accessToken' => $this->googleDriveService->getAccessToken()]);

        $request->validate([
            'file' => 'required|max:10240', // Max file size of 10MB
        ]);

        // Store the file in Google Drive
        $filePath = $request->file('file')->store('',  'google');
        flash()->success('File uploaded and saved into the Google Drive successfully!');
        return back();
    }
}
