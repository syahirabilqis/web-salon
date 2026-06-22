@extends('layouts.admin')
@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title"><i class="bi bi-pencil me-2" style="color:#9B72CF;"></i>Edit Layanan</span>
                <a href="{{ route('admin.services.index') }}" class="btn-salon-info">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4" style="background:#FEE2E2;color:#991B1B;">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Layanan <span style="color:#e05c7d;">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $service->name) }}"
                        class="form-control form-control-salon" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="4" class="form-control form-control-salon">{{ old('description', $service->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp) <span style="color:#e05c7d;">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $service->price) }}"
                        class="form-control form-control-salon" min="0" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Foto Layanan</label>
                    @if($service->image && file_exists(public_path('storage/'.$service->image)))
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$service->image) }}"
                            style="max-width:160px;border-radius:10px;box-shadow:0 4px 15px rgba(200,182,226,0.3);">
                        <div style="font-size:0.8rem;color:#6B7280;margin-top:4px;">Foto saat ini</div>
                    </div>
                    @endif
                    <input type="file" name="image" class="form-control form-control-salon"
                        accept="image/jpg,image/jpeg,image/png" onchange="previewImg(this)">
                    <div id="imgPreview" class="mt-2" style="display:none;">
                        <img id="previewEl" style="max-width:160px;border-radius:10px;">
                    </div>
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Maks 2MB.</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-salon-primary">
                        <i class="bi bi-check-lg me-1"></i>Perbarui Layanan
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn-salon-info">Batal</a>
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
