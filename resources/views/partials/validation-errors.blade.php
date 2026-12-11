@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Gagal menyimpan data!</strong> Mohon periksa kembali input Anda:
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
