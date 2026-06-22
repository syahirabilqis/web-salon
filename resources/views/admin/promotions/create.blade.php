@extends('layouts.admin')
@section('title', 'Tambah Promo')
@section('page-title', 'Tambah Promo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title"><i class="bi bi-plus-circle me-2" style="color:#9B72CF;"></i>Tambah Promo Baru</span>
                <a href="{{ route('admin.promotions.index') }}" class="btn-salon-info">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4" style="background:#FEE2E2;color:#991B1B;">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('admin.promotions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul Promo <span style="color:#e05c7d;">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="form-control form-control-salon" placeholder="Contoh: Diskon Spesial Lebaran" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control form-control-salon"
                        placeholder="Deskripsi promo...">{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Diskon (%) <span style="color:#e05c7d;">*</span></label>
                    <input type="number" name="discount" value="{{ old('discount') }}"
                        class="form-control form-control-salon" placeholder="20" min="1" max="100" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Tanggal Mulai <span style="color:#e05c7d;">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}"
                            class="form-control form-control-salon" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Tanggal Berakhir <span style="color:#e05c7d;">*</span></label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}"
                            class="form-control form-control-salon" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Banner Promo</label>
                    <input type="file" name="banner" class="form-control form-control-salon"
                        accept="image/jpg,image/jpeg,image/png" onchange="previewImg(this)">
                    <div id="imgPreview" class="mt-2" style="display:none;">
                        <img id="previewEl" style="max-width:200px;border-radius:10px;">
                    </div>
                    <small class="text-muted">Format: JPG, PNG. Maks 2MB.</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-salon-primary">
                        <i class="bi bi-check-lg me-1"></i>Simpan Promo
                    </button>
                    <a href="{{ route('admin.promotions.index') }}" class="btn-salon-info">Batal</a>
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
