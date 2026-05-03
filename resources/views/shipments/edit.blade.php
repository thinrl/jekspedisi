@extends('layouts.app')

@section('title', 'Edit Pengiriman - Jilan Express')
@section('page-title', 'Edit Pengiriman')

@section('content')
<div class="row" data-aos="fade-up">
    <div class="col-md-6 mx-auto">
        <div class="card-custom p-4">
            <div class="text-center mb-4">
                <div class="d-inline-block p-3 rounded-circle mb-3" style="background: rgba(94, 114, 228, 0.1);">
                    <i class="fas fa-edit fa-3x" style="color: #5e72e4;"></i>
                </div>
                <h4>Update Status Pengiriman</h4>
                <p class="text-muted">No Resi: <strong style="color: #5e72e4;">{{ $shipment->tracking_number }}</strong></p>
            </div>

            <form action="{{ route('shipments.update', $shipment) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-chart-line me-1"></i> Status Pengiriman
                    </label>
                    <select name="status" class="form-select rounded-pill" required>
                        <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>⏳ Menunggu</option>
                        <option value="picked_up" {{ $shipment->status == 'picked_up' ? 'selected' : '' }}>✋ Barang Dijemput</option>
                        <option value="in_transit" {{ $shipment->status == 'in_transit' ? 'selected' : '' }}>🚚 Dalam Perjalanan</option>
                        <option value="arrived_at_branch" {{ $shipment->status == 'arrived_at_branch' ? 'selected' : '' }}>🏢 Tiba di Cabang</option>
                        <option value="out_for_delivery" {{ $shipment->status == 'out_for_delivery' ? 'selected' : '' }}>🛵 Sedang Dikirim</option>
                        <option value="delivered" {{ $shipment->status == 'delivered' ? 'selected' : '' }}>✅ Telah Diterima</option>
                        <option value="cancelled" {{ $shipment->status == 'cancelled' ? 'selected' : '' }}>❌ Dibatalkan</option>
                    </select>
                </div>

                @if(in_array(Auth::user()->role, ['admin', 'manager']))
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-truck me-1"></i> Assign Kurir
                    </label>
                    <select name="courier_id" class="form-select rounded-pill">
                        <option value="">-- Pilih Kurir --</option>
                        @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}" {{ $shipment->courier_id == $courier->id ? 'selected' : '' }}>
                                <i class="fas fa-user me-1"></i> {{ $courier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="d-flex justify-content-center gap-2 mt-4">
                    <a href="{{ route('shipments.index') }}" class="btn btn-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
