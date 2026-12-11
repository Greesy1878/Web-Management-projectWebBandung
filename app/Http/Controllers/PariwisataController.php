<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestinationRequest;
use App\Models\Destination;
use RealRashid\SweetAlert\Facades\Alert;

class PariwisataController extends Controller
{
    public function index()
    {
        $destinations = Destination::all();
        return view('pariwisata.index', compact('destinations'));
    }

    public function adminIndex()
    {
        $destinations = Destination::all();
        return view('admin.index', compact('destinations'));
    }

    public function detail($id)
    {
        $destination = Destination::with('reviews')->findOrFail($id);
        return view('pariwisata.detail', compact('destination'));
    }

    public function edit($id)
    {
        $destination = Destination::with('reviews')->findOrFail($id);
        return view('pariwisata.edit', compact('destination'));
    }

    public function store(DestinationRequest $request)
    {
        Destination::create($request->validated());

        Alert::success('Sukses', 'Destinasi berhasil ditambahkan');
        return back();
    }

    public function update(DestinationRequest $request, $id)
    {
        $destination = Destination::findOrFail($id);
        $destination->update($request->validated());

        Alert::success('Berhasil', 'Data destinasi berhasil diperbarui');
        return redirect()->route('admin.index');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->delete();

        Alert::success('Berhasil', 'Data destinasi berhasil dihapus');
        return redirect()->route('admin.index');
    }
}
