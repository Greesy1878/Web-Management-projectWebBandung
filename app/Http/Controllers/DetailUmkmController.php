<?php

namespace App\Http\Controllers;

use App\Models\UmkmReview;
use App\Services\BlobStorageService;
use Illuminate\Http\Request;

class DetailUmkmController extends Controller
{
    public function index(Request $request)
    {
        return view('umkm.store');
    }

    public function store(Request $request, BlobStorageService $blobStorage)
    {


        $data = $request->validate([
            'name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:255',
            'media' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'required|email|max:255',
            'umkmdestination_id' => 'required|integer|exists:umkm_destinations,id',
        ]);
        $file = $request->file('media');
        if ($file) {
            $data['media_path'] = $blobStorage->upload($file, 'uploads', 'public_uploads');
        } else {
            $data['media_path'] = null;
        }

        // Simpan data ke database atau lakukan proses lain sesuai kebutuhan
        UmkmReview::create($data);
        return redirect()->back();
    }
}
