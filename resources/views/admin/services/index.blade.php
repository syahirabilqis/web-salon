@extends('layouts.admin')
@section('title', 'Kelola Layanan')
@section('page-title', 'Kelola Layanan')

@section('content')
<div class="content-card">
    <div class="content-card-header">
        <span class="content-card-title"><i class="bi bi-scissors me-2" style="color:#9B72CF;"></i>Daftar Layanan</span>
        <a href="{{ route('admin.services.create') }}" class="btn-salon-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
        </a>
    </div>

    @if($services->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-scissors" style="font-size:3rem;color:#DCC6E0;"></i>
        <p class="mt-3 text-muted">Belum ada layanan. Tambahkan layanan pertama!</p>
        <a href="{{ route('admin.services.create') }}" class="btn-salon-primary mt-2">Tambah Layanan</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-salon table-hover mb-0">
            <thead>
                <tr>
                    <th width="60">Foto</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>
                        @if($service->image && file_exists(public_path('storage/'.$service->image)))
                            <img src="{{ asset('storage/'.$service->image) }}" class="img-preview">
                        @else
                            <div style="width:60px;height:45px;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-scissors" style="color:#C8B6E2;"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $service->name }}</div>
                    </td>
                    <td>
                        <span style="font-size:0.8rem;color:#6B7280;">{{ Str::limit($service->description, 60) }}</span>
                    </td>
                    <td>
                        <span style="font-weight:600;color:#9B72CF;">{{ $service->formatted_price }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn-salon-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form id="del-svc-{{ $service->id }}" method="POST"
                                action="{{ route('admin.services.destroy', $service->id) }}" style="display:inline;">
                                @csrf @method('DELETE')
                            </form>
                            <button type="button" class="btn-salon-danger"
                                onclick="confirmDelete('del-svc-{{ $service->id }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $services->links() }}</div>
    @endif
</div>
@endsection
