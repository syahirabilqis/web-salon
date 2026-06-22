@extends('layouts.admin')
@section('title', 'Kelola Promo')
@section('page-title', 'Kelola Promo')

@section('content')
<div class="content-card">
    <div class="content-card-header">
        <span class="content-card-title"><i class="bi bi-tag me-2" style="color:#9B72CF;"></i>Daftar Promo</span>
        <a href="{{ route('admin.promotions.create') }}" class="btn-salon-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Promo
        </a>
    </div>

    @if($promotions->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-tag" style="font-size:3rem;color:#DCC6E0;"></i>
        <p class="mt-3 text-muted">Belum ada promo. Buat promo pertama!</p>
        <a href="{{ route('admin.promotions.create') }}" class="btn-salon-primary mt-2">Tambah Promo</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-salon table-hover mb-0">
            <thead>
                <tr>
                    <th width="80">Banner</th>
                    <th>Judul Promo</th>
                    <th>Diskon</th>
                    <th>Mulai</th>
                    <th>Berakhir</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($promotions as $promo)
                <tr>
                    <td>
                        @if($promo->banner && file_exists(public_path('storage/'.$promo->banner)))
                            <img src="{{ asset('storage/'.$promo->banner) }}" class="img-preview">
                        @else
                            <div style="width:60px;height:45px;background:linear-gradient(135deg,#9B72CF,#DCC6E0);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-tag-fill" style="color:white;font-size:0.9rem;"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $promo->title }}</div>
                        <div style="font-size:0.78rem;color:#6B7280;">{{ Str::limit($promo->description, 50) }}</div>
                    </td>
                    <td>
                        <span style="background:linear-gradient(135deg,#e05c7d,#f9a8d4);color:white;border-radius:50px;padding:3px 12px;font-size:0.8rem;font-weight:700;">
                            {{ $promo->discount }}%
                        </span>
                    </td>
                    <td style="font-size:0.875rem;">{{ $promo->start_date->format('d M Y') }}</td>
                    <td style="font-size:0.875rem;">{{ $promo->end_date->format('d M Y') }}</td>
                    <td>
                        @if($promo->is_active)
                            <span class="badge" style="background:#D1FAE5;color:#065F46;">Aktif</span>
                        @else
                            <span class="badge" style="background:#F3F4F6;color:#6B7280;">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="btn-salon-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form id="del-promo-{{ $promo->id }}" method="POST"
                                action="{{ route('admin.promotions.destroy', $promo->id) }}" style="display:inline;">
                                @csrf @method('DELETE')
                            </form>
                            <button type="button" class="btn-salon-danger"
                                onclick="confirmDelete('del-promo-{{ $promo->id }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $promotions->links() }}</div>
    @endif
</div>
@endsection
