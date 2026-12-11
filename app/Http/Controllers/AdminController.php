<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestinationRequest;
use App\Models\Destination;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function index()
    {
        $destinations = Destination::all();
        return view('admin.index', compact('destinations'));
    }

    public function detail($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admin.detail', compact('destination'));
    }

    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admin.edit', compact('destination'));
    }

    public function store(DestinationRequest $request)
    {
        Destination::create($request->validated());

        Alert::success('Success', 'Berhasil menambahkan objek wisata');
        return back();
    }

    public function update(DestinationRequest $request, $id)
    {
        $destination = Destination::findOrFail($id);
        $destination->update($request->validated());

        Alert::success('Berhasil', 'Data objek wisata berhasil diperbarui');
        return redirect()->route('admin.index');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->delete();

        Alert::success('Berhasil', 'Data objek wisata berhasil dihapus');
        return redirect()->route('admin.index');
    }
}
