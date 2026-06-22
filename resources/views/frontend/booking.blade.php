@extends('layouts.app')
@section('title', 'Booking Online')

@section('styles')
<style>
.booking-step { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.step-num { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #9B72CF, #C8B6E2); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; flex-shrink: 0; }
.booking-form-card { background: white; border-radius: 24px; padding: 40px; box-shadow: 0 10px 40px rgba(200,182,226,0.3); }
.form-group-booking { margin-bottom: 20px; }
.form-label-booking { font-weight: 600; font-size: 0.875rem; color: #4B5563; margin-bottom: 8px; display: block; }
.form-control-booking {
    width: 100%; padding: 12px 16px; border: 2px solid #EEE7F7;
    border-radius: 12px; font-size: 0.9rem; font-family: 'Poppins', sans-serif;
    transition: all 0.3s; outline: none; background: #FDFAFF;
}
.form-control-booking:focus { border-color: #C8B6E2; box-shadow: 0 0 0 4px rgba(200,182,226,0.15); background: white; }
.upload-area {
    border: 2px dashed #DCC6E0; border-radius: 12px; padding: 30px;
    text-align: center; cursor: pointer; transition: all 0.3s; background: #FDFAFF;
}
.upload-area:hover { border-color: #9B72CF; background: #F8F5FC; }
</style>
@endsection

@section('content')
<section class="py-5 mt-3">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Reservasi Online</span>
            <h1 class="section-title">Booking <span style="color:#9B72CF;">Layanan</span></h1>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Isi form di bawah ini untuk melakukan booking</p>
        </div>

        <div class="row g-5 justify-content-center">
            <!-- Info Sidebar -->
            <div class="col-lg-4" data-aos="fade-right">
                <div style="background:linear-gradient(135deg,#EEE7F7,#DCC6E0);border-radius:24px;padding:35px;position:sticky;top:100px;">
                    <h5 style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:20px;color:#2D2D2D;">
                        Cara Booking
                    </h5>
                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="booking-step"><div class="step-num">1</div><div style="font-size:0.875rem;color:#4B5563;">Isi form booking dengan data yang benar</div></div>
                        <div class="booking-step"><div class="step-num">2</div><div style="font-size:0.875rem;color:#4B5563;">Upload foto referensi jika diperlukan</div></div>
                        <div class="booking-step"><div class="step-num">3</div><div style="font-size:0.875rem;color:#4B5563;">Klik tombol "Booking Sekarang"</div></div>
                        <div class="booking-step"><div class="step-num">4</div><div style="font-size:0.875rem;color:#4B5563;">WhatsApp salon akan terbuka otomatis</div></div>
                        <div class="booking-step"><div class="step-num">5</div><div style="font-size:0.875rem;color:#4B5563;">Tunggu konfirmasi dari tim kami</div></div>
                    </div>
                    <hr style="border-color:rgba(155,114,207,0.2);">
                    <div class="d-flex flex-column gap-3 mt-3">
                        <div class="d-flex gap-3">
                            <i class="bi bi-clock" style="color:#9B72CF;font-size:1.2rem;flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:600;font-size:0.875rem;">Jam Operasional</div>
                                <div style="font-size:0.8rem;color:#6B7280;">{{ $settings['opening_hours'] ?? 'Senin - Sabtu: 08.00 - 20.00' }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-whatsapp" style="color:#25D366;font-size:1.2rem;flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:600;font-size:0.875rem;">WhatsApp</div>
                                <div style="font-size:0.8rem;color:#6B7280;">+{{ $settings['whatsapp'] ?? '62 895-6269-50607' }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-geo-alt" style="color:#9B72CF;font-size:1.2rem;flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:600;font-size:0.875rem;">Lokasi</div>
                                <div style="font-size:0.8rem;color:#6B7280;">{{ $settings['address'] ?? '' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="booking-form-card">
                    <h5 style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:25px;padding-bottom:15px;border-bottom:2px solid #EEE7F7;">
                        Form Booking
                    </h5>
                    <form id="bookingForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-person me-1" style="color:#9B72CF;"></i>Nama Lengkap *</label>
                                    <input type="text" name="customer_name" class="form-control-booking" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-whatsapp me-1" style="color:#25D366;"></i>Nomor WhatsApp *</label>
                                    <input type="text" name="whatsapp" class="form-control-booking" placeholder="Contoh: 08123456789" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-scissors me-1" style="color:#9B72CF;"></i>Pilih Layanan *</label>
                                    <select name="service_id" class="form-control-booking" required id="serviceSelect">
                                        <option value="">-- Pilih Layanan --</option>
                                        @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ request('service') == $service->id ? 'selected' : '' }}>
                                            {{ $service->name }} - {{ $service->formatted_price }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-calendar3 me-1" style="color:#9B72CF;"></i>Tanggal Booking *</label>
                                    <input type="date" name="booking_date" class="form-control-booking" min="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-clock me-1" style="color:#9B72CF;"></i>Jam Booking *</label>
                                    <select name="booking_time" class="form-control-booking" required>
                                        <option value="">-- Pilih Jam --</option>
                                        @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00'] as $time)
                                        <option value="{{ $time }}">{{ $time }} WIB</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-chat-text me-1" style="color:#9B72CF;"></i>Catatan Tambahan</label>
                                    <textarea name="notes" class="form-control-booking" rows="3" placeholder="Tulis catatan tambahan jika ada (opsional)..."></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group-booking">
                                    <label class="form-label-booking"><i class="bi bi-image me-1" style="color:#9B72CF;"></i>Upload Foto Referensi <span style="color:#9B72CF;font-weight:400;">(Opsional)</span></label>
                                    <div class="upload-area" onclick="document.getElementById('refImage').click()">
                                        <input type="file" id="refImage" name="reference_image" accept=".jpg,.jpeg,.png" style="display:none;" onchange="previewImage(this)">
                                        <div id="uploadPlaceholder">
                                            <i class="bi bi-cloud-upload" style="font-size:2.5rem;color:#DCC6E0;"></i>
                                            <p style="margin:10px 0 5px;font-weight:500;color:#4B5563;">Klik untuk upload foto referensi</p>
                                            <p style="font-size:0.8rem;color:#9B72CF;">JPG, JPEG, PNG • Maks. 5 MB</p>
                                            <p style="font-size:0.75rem;color:#9B72CF;">Untuk referensi warna rambut, nail art, makeup, dll</p>
                                        </div>
                                        <img id="imagePreview" src="" style="max-width:200px;max-height:150px;border-radius:12px;display:none;object-fit:cover;" alt="Preview">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" id="submitBtn" class="btn-primary-salon w-100" style="padding:15px;font-size:1rem;">
                                    <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('uploadPlaceholder').style.display = 'none';
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    btn.disabled = true;

    const formData = new FormData(this);

    fetch('{{ route("booking.store") }}', {
        method: 'POST',
        body: formData,
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const booking = data.booking;
            const serviceName = booking.service ? booking.service.name : '';
            const date = new Date(booking.booking_date).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'});
            const msg = `Halo Salon,\n\nSaya ingin melakukan booking.\n\nNama: ${booking.customer_name}\nLayanan: ${serviceName}\nTanggal: ${date}\nJam: ${booking.booking_time}\n\nCatatan:\n${booking.notes || '-'}\n\nSaya juga akan mengirim referensi tambahan jika diperlukan.\n\nTerima kasih.`;

            Swal.fire({
                icon: 'success',
                title: '🎉 Booking Berhasil!',
                html: `<p>Booking Anda telah diterima dengan status <strong>Pending</strong>.</p><p>Anda akan diarahkan ke WhatsApp untuk konfirmasi.</p>`,
                confirmButtonText: 'Buka WhatsApp',
                confirmButtonColor: '#25D366',
                showCancelButton: true,
                cancelButtonText: 'Nanti',
                cancelButtonColor: '#9B72CF',
            }).then(result => {
                if (result.isConfirmed) {
                    window.open(`https://wa.me/${data.whatsapp}?text=${encodeURIComponent(msg)}`, '_blank');
                }
                document.getElementById('bookingForm').reset();
                document.getElementById('imagePreview').style.display = 'none';
                document.getElementById('uploadPlaceholder').style.display = 'block';
            });
        }
    })
    .catch(() => {
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Terjadi kesalahan. Silakan coba lagi.', confirmButtonColor: '#9B72CF' });
    })
    .finally(() => {
        btn.innerHTML = '<i class="bi bi-calendar-check me-2"></i>Booking Sekarang';
        btn.disabled = false;
    });
});
</script>
@endsection
