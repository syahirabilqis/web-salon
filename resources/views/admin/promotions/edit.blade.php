@extends('layouts.admin')
@section('title', 'Edit Promo')
@section('page-title', 'Edit Promo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title"><i class="bi bi-pencil me-2" style="color:#9B72CF;"></i>Edit Promo</span>
                <a href="{{ route('admin.promotions.index') }}" class="btn-salon-info">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4" style="background:#FEE2E2;color:#991B1B;">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Judul Promo <span style="color:#e05c7d;">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $promotion->title) }}"
                        class="form-control form-control-salon" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control form-control-salon">{{ old('description', $promotion->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Diskon (%) <span style="color:#e05c7d;">*</span></label>
                    <input type="number" name="discount" value="{{ old('discount', $promotion->discount) }}"
                        class="form-control form-control-salon" min="1" max="100" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Tanggal Mulai <span style="color:#e05c7d;">*</span></label>
                        <input type="date" name="start_date"
                            value="{{ old('start_date', $promotion->start_date?->format('Y-m-d')) }}"
                            class="form-control form-control-salon" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Tanggal Berakhir <span style="color:#e05c7d;">*</span></label>
                        <input type="date" name="end_date"
                            value="{{ old('end_date', $promotion->end_date?->format('Y-m-d')) }}"
                            class="form-control form-control-salon" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Banner Promo</label>
                    @if($promotion->banner && file_exists(public_path('storage/'.$promotion->banner)))
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$promotion->banner) }}"
                            style="max-width:200px;border-radius:10px;box-shadow:0 4px 15px rgba(200,182,226,0.3);">
                        <div style="font-size:0.8rem;color:#6B7280;margin-top:4px;">Banner saat ini</div>
                    </div>
                    @endif
                    <input type="file" name="banner" class="form-control form-control-salon"
                        accept="image/jpg,image/jpeg,image/png" onchange="previewImg(this)">
                    <div id="imgPreview" class="mt-2" style="display:none;">
                        <img id="previewEl" style="max-width:200px;border-radius:10px;">
                    </div>
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti banner. Maks 2MB.</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-salon-primary">
                        <i class="bi bi-check-lg me-1"></i>Perbarui Promo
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
