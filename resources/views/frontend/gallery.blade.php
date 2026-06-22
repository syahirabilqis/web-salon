@extends('layouts.app')
@section('title', 'Galeri')

@section('styles')
<style>
.gallery-filter .btn { border-radius: 50px; padding: 8px 20px; font-weight: 500; font-size: 0.875rem; transition: all 0.3s; }
.gallery-filter .btn.active, .gallery-filter .btn:hover {
    background: linear-gradient(135deg, #9B72CF, #C8B6E2); color: white; border-color: transparent;
}
.gallery-item { display: none; }
.gallery-item.show { display: block; }
.gallery-img-wrap { border-radius: 16px; overflow: hidden; aspect-ratio: 1; position: relative; cursor: pointer; }
.gallery-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.gallery-img-wrap:hover img { transform: scale(1.1); }
.gallery-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(transparent 50%, rgba(45,27,105,0.8));
    opacity: 0; transition: opacity 0.3s; display: flex; align-items: flex-end; padding: 15px;
}
.gallery-img-wrap:hover .gallery-overlay { opacity: 1; }
</style>
@endsection

@section('content')
<section class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Portofolio</span>
            <h1 class="section-title">Galeri <span style="color:#9B72CF;">Karya Terbaik</span></h1>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Temukan inspirasi kecantikan dari hasil karya tim profesional kami</p>
        </div>

        <!-- Filter Buttons -->
        <div class="gallery-filter d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up">
            <button class="btn btn-outline-secondary active" onclick="filterGallery('all', this)">Semua</button>
            @foreach($categories as $cat)
            <button class="btn btn-outline-secondary" onclick="filterGallery('{{ Str::slug($cat) }}', this)">{{ $cat }}</button>
            @endforeach
        </div>

        <!-- Gallery Grid -->
        <div class="row g-3" id="galleryGrid">
            @forelse($galleries as $photo)
            <div class="col-lg-3 col-md-4 col-6 gallery-item show" data-category="{{ Str::slug($photo->category) }}" data-aos="zoom-in" data-aos-delay="{{ ($loop->index % 4) * 80 }}">
                <a href="{{ file_exists(public_path('storage/'.$photo->image)) ? asset('storage/'.$photo->image) : '#' }}" class="glightbox" data-gallery="main-gallery" data-description="{{ $photo->category }}">
                    <div class="gallery-img-wrap" style="box-shadow:0 4px 20px rgba(200,182,226,0.3);">
                        @if(file_exists(public_path('storage/'.$photo->image)))
                            <img src="{{ asset('storage/'.$photo->image) }}" alt="{{ $photo->category }}">
                        @else
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,#DCC6E0,#C8B6E2);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-image" style="font-size:2.5rem;color:white;"></i>
                            </div>
                        @endif
                        <div class="gallery-overlay">
                            <div>
                                <div style="color:white;font-weight:600;font-size:0.875rem;">{{ $photo->category }}</div>
                                <div style="color:rgba(255,255,255,0.8);font-size:0.75rem;"><i class="bi bi-zoom-in me-1"></i>Lihat</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-images" style="font-size:4rem;color:#DCC6E0;"></i>
                <h5 class="mt-3 text-muted">Foto galeri segera hadir</h5>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
function filterGallery(cat, btn) {
    document.querySelectorAll('.gallery-filter .btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.gallery-item').forEach(item => {
        if (cat === 'all' || item.dataset.category === cat) {
            item.classList.add('show');
        } else {
            item.classList.remove('show');
        }
    });
}
</script>
@endsection
