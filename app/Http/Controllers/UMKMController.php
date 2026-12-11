<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestinationRequest;
use App\Models\UmkmDestination;
use RealRashid\SweetAlert\Facades\Alert;

class UMKMController extends Controller
{
    public function index()
    {
        $umkmdestinations = UmkmDestination::all();
        return view('umkm.index', compact('umkmdestinations'));
    }

    public function adminIndex()
    {
        $umkmdestinations = UmkmDestination::all();
        return view('admin.umkm', compact('umkmdestinations'));
    }

    public function detail($id)
    {
        $umkmdestination = UmkmDestination::with('umkm_reviews')->findOrFail($id);
        return view('umkm.detail', compact('umkmdestination'));
    }

    public function edit($id)
    {
        $umkmdestination = UmkmDestination::with('umkm_reviews')->findOrFail($id);
        return view('umkm.edit', compact('umkmdestination'));
    }

    public function store(DestinationRequest $request)
    {
        UmkmDestination::create($request->validated());

        Alert::success('Success', 'Berhasil menambahkan destinasi UMKM');
        return back();
    }

    public function update(DestinationRequest $request, $id)
    {
        $umkm = UmkmDestination::findOrFail($id);
        $umkm->update($request->validated());

        Alert::success('Berhasil', 'Data UMKM berhasil diperbarui');
        return redirect()->route('umkm.index');
    }

    public function destroy($id)
    {
        $umkm = UmkmDestination::findOrFail($id);
        $umkm->delete();

        Alert::success('Berhasil', 'Data UMKM berhasil dihapus');
        return redirect()->route('umkm.index');
    }
}
