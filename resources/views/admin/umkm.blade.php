@extends('layouts.admin')

@section('content')
    <div class="d-sm-flex align-items-center flex-column justify-content-between mb-4">
        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('umkm.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="container mt-4">
                            <h3 class="text-secondary mb-4">UMKM</h3>
                            @include('partials.validation-errors')
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Title -->
                                    <div class="form-group">
                                        <label for="title">Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title"
                                            value="{{ old('title') }}" placeholder="Enter title">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="lokasi">Location <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" name="lokasi" id="lokasi"
                                            value="{{ old('lokasi') }}" placeholder="Enter location/address">
                                        @error('lokasi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Service -->
                                    <div class="form-group">
                                        <label for="service">Service <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('service') is-invalid @enderror" name="service" id="service" placeholder="Enter services">{{ old('service') }}</textarea>
                                        @error('service')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="map">Google Map Coordinates <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('map') is-invalid @enderror" name="map" id="map" placeholder="Latitude, Longitude">{{ old('map') }}</textarea>
                                        @error('map')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Content <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('content') is-invalid @enderror" name="content" id="content" rows="3" placeholder="Enter content">{{ old('content') }}</textarea>
                                        @error('content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image">Main Image URL <span class="text-danger">*</span></label>
                                        <input type="url" class="form-control @error('image') is-invalid @enderror" name="image" id="image"
                                            value="{{ old('image') }}" placeholder="https://example.com/image.jpg">
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="imageberita">News Image URL <span class="text-danger">*</span></label>
                                        <input type="url" class="form-control @error('imageberita') is-invalid @enderror" name="imageberita" id="imageberita"
                                            value="{{ old('imageberita') }}" placeholder="https://example.com/news-image.jpg">
                                        @error('imageberita')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="imagedestination">Destination Image URL <span class="text-danger">*</span></label>
                                        <input type="url" class="form-control @error('imagedestination') is-invalid @enderror" name="imagedestination"
                                            id="imagedestination" value="{{ old('imagedestination') }}" placeholder="https://example.com/destination.jpg">
                                        @error('imagedestination')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- TABLE LIST UMKM --}}
        <div class="container mt-5">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Service</th>
                        <th>Map</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($umkmdestinations as $umkmdestination)
                        <tr>
                            <td>{{ $umkmdestination->id }}</td>
                            <td>{{ $umkmdestination->title }}</td>
                            <td>{{ $umkmdestination->image }}</td>
                            <td>{{ $umkmdestination->lokasi }}</td>
                            <td>
                                <a href="{{ route('umkm.edit', parameters: $umkmdestination->id) }}"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('umkm.destroy', $umkmdestination->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
