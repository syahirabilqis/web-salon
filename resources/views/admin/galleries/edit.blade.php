@extends('layouts.admin')
@section('title', 'Edit Foto Galeri')
@section('page-title', 'Edit Foto Galeri')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title"><i class="bi bi-pencil me-2" style="color:#9B72CF;"></i>Edit Foto Galeri</span>
                <a href="{{ route('admin.galleries.index') }}" class="btn-salon-info">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4" style="background:#FEE2E2;color:#991B1B;">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>
                    @if($gallery->image && file_exists(public_path('storage/'.$gallery->image)))
                        <div>
                            <img src="{{ asset('storage/'.$gallery->image) }}"
                                style="width:100%;max-height:200px;object-fit:cover;border-radius:12px;box-shadow:0 4px 15px rgba(200,182,226,0.3);">
                        </div>
                    @else
                        <div style="height:120px;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-image" style="font-size:2.5rem;color:#C8B6E2;"></i>
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (opsional)</label>
                    <input type="file" name="image" class="form-control form-control-salon"
                        accept="image/jpg,image/jpeg,image/png" onchange="previewImg(this)">
                    <div id="imgPreview" class="mt-2" style="display:none;">
                        <img id="previewEl" style="width:100%;max-height:160px;object-fit:cover;border-radius:10px;">
                    </div>
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Maks 2MB.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Kategori <span style="color:#e05c7d;">*</span></label>
                    <select name="category" class="form-control form-control-salon" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $gallery->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-salon-primary">
                        <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.galleries.index') }}" class="btn-salon-info">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImg(input) {
    var preview = document.getElementById('imgPreview');
    var el = document.getElementById('previewEl');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { el.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
