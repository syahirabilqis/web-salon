@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('page-title', 'Pengaturan Website')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title">
                    <i class="bi bi-gear me-2" style="color:#9B72CF;"></i>Pengaturan Website Salon
                </span>
            </div>

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4" style="background:#FEE2E2;color:#991B1B;">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf @method('PUT')

                <div style="background:#F8F5FC;border-radius:14px;padding:20px;margin-bottom:24px;">
                    <div style="font-size:0.8rem;font-weight:600;color:#9B72CF;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:16px;">
                        <i class="bi bi-shop me-1"></i>Informasi Salon
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Salon <span style="color:#e05c7d;">*</span></label>
                        <input type="text" name="salon_name" value="{{ old('salon_name', $settings['salon_name'] ?? 'Salon') }}"
                            class="form-control form-control-salon" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" rows="2" class="form-control form-control-salon"
                            placeholder="Alamat lengkap salon...">{{ old('address', $settings['address'] ?? '') }}</textarea>
                    </div>
                </div>

                <div style="background:#F8F5FC;border-radius:14px;padding:20px;margin-bottom:24px;">
                    <div style="font-size:0.8rem;font-weight:600;color:#9B72CF;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:16px;">
                        <i class="bi bi-telephone me-1"></i>Kontak
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp <span style="color:#e05c7d;">*</span></label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="text" name="whatsapp"
                                value="{{ old('whatsapp', $settings['whatsapp'] ?? '62895626950607') }}"
                                class="form-control form-control-salon" required
                                placeholder="62895626950607 (format internasional, tanpa +)">
                        </div>
                        <small class="text-muted">Format: 628xxxxxxxxxx (tanpa tanda + atau spasi)</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $settings['email'] ?? '') }}"
                            class="form-control form-control-salon" placeholder="info@namasalon.com">
                    </div>
                </div>

                <div style="background:#F8F5FC;border-radius:14px;padding:20px;margin-bottom:24px;">
                    <div style="font-size:0.8rem;font-weight:600;color:#9B72CF;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:16px;">
                        <i class="bi bi-clock me-1"></i>Operasional
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="opening_hours"
                            value="{{ old('opening_hours', $settings['opening_hours'] ?? '') }}"
                            class="form-control form-control-salon"
                            placeholder="Contoh: Senin - Minggu, 08.00 - 20.00 WIB">
                    </div>
                </div>

                <div style="background:#F8F5FC;border-radius:14px;padding:20px;margin-bottom:24px;">
                    <div style="font-size:0.8rem;font-weight:600;color:#9B72CF;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:16px;">
                        <i class="bi bi-geo-alt me-1"></i>Google Maps
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Embed URL Google Maps</label>
                        <textarea name="google_maps" rows="3" class="form-control form-control-salon"
                            placeholder="https://www.google.com/maps/embed?pb=...">{{ old('google_maps', $settings['google_maps'] ?? '') }}</textarea>
                        <small class="text-muted">Salin URL dari Google Maps &rarr; Bagikan &rarr; Sematkan Peta &rarr; salin bagian src="..."</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-salon-primary">
                        <i class="bi bi-check-lg me-1"></i>Simpan Pengaturan
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn-salon-info">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
