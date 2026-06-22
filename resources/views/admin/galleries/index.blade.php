@extends('layouts.admin')
@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri')

@section('content')
<div class="row g-4">
    {{-- Upload Form --}}
    <div class="col-lg-4">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title"><i class="bi bi-upload me-2" style="color:#9B72CF;"></i>Upload Foto</span>
            </div>
            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-3" style="background:#FEE2E2;color:#991B1B;font-size:0.85rem;">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Foto <span style="color:#e05c7d;">*</span></label>
                    <input type="file" name="image" id="galleryImgInput" class="form-control form-control-salon"
                        accept="image/jpg,image/jpeg,image/png" required onchange="previewGallery(this)">
                    <div id="galleryPreview" class="mt-2" style="display:none;">
                        <img id="galleryPreviewEl" style="width:100%;border-radius:10px;object-fit:cover;max-height:160px;">
                    </div>
                    <small class="text-muted">Format: JPG, PNG. Maks 2MB.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label">Kategori <span style="color:#e05c7d;">*</span></label>
                    <select name="category" class="form-control form-control-salon" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-salon-primary w-100">
                    <i class="bi bi-upload me-1"></i>Upload Foto
                </button>
            </form>
        </div>
    </div>

    {{-- Gallery Grid --}}
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title"><i class="bi bi-images me-2" style="color:#9B72CF;"></i>Foto Galeri ({{ $galleries->total() }})</span>
            </div>
            @if($galleries->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-images" style="font-size:3rem;color:#DCC6E0;"></i>
                <p class="mt-3 text-muted">Belum ada foto di galeri.</p>
            </div>
            @else
            <div class="row g-3">
                @foreach($galleries as $photo)
                <div class="col-md-4 col-6">
                    <div style="border-radius:12px;overflow:hidden;position:relative;aspect-ratio:1;box-shadow:0 4px 15px rgba(200,182,226,0.25);">
                        @if(file_exists(public_path('storage/'.$photo->image)))
                            <img src="{{ asset('storage/'.$photo->image) }}"
                                style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-image" style="font-size:2rem;color:#C8B6E2;"></i>
                            </div>
                        @endif
                        <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(45,27,105,0.8));padding:10px 8px 8px;">
                            <div style="color:white;font-size:0.75rem;font-weight:500;">{{ $photo->category }}</div>
                        </div>
                        <div style="position:absolute;top:6px;right:6px;display:flex;gap:4px;">
                            <a href="{{ route('admin.galleries.edit', $photo->id) }}"
                                style="background:rgba(255,255,255,0.9);width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9B72CF;font-size:0.8rem;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form id="del-gal-{{ $photo->id }}" method="POST"
                                action="{{ route('admin.galleries.destroy', $photo->id) }}" style="display:inline;">
                                @csrf @method('DELETE')
                            </form>
                            <button type="button" onclick="confirmDelete('del-gal-{{ $photo->id }}')"
                                style="background:rgba(255,255,255,0.9);width:28px;height:28px;border-radius:8px;border:none;display:flex;align-items:center;justify-content:center;color:#e05c7d;font-size:0.8rem;cursor:pointer;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-3">{{ $galleries->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewGallery(input) {
    var preview = document.getElementById('galleryPreview');
    var el = document.getElementById('galleryPreviewEl');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { el.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
