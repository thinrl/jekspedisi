@extends('layouts.app')

@section('title', 'Dashboard - Jilan Express')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card" style="background: linear-gradient(135deg, #5e72e4, #324cdd);">
            <i class="fas fa-box fa-2x mb-2"></i>
            <h3>{{ number_format($totalShipments) }}</h3>
            <p class="mb-0 opacity-75">Total Pengiriman</p>
        </div>
    </div>
    <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-card" style="background: linear-gradient(135deg, #2dce89, #2aae74);">
            <i class="fas fa-check-circle fa-2x mb-2"></i>
            <h3>{{ number_format($completedShipments) }}</h3>
            <p class="mb-0 opacity-75">Pengiriman Selesai</p>
        </div>
    </div>
    <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-card" style="background: linear-gradient(135deg, #fb6340, #f5365c);">
            <i class="fas fa-truck-moving fa-2x mb-2"></i>
            <h3>{{ number_format($inTransitShipments) }}</h3>
            <p class="mb-0 opacity-75">Dalam Perjalanan</p>
        </div>
    </div>
    <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="400">
        <div class="stat-card" style="background: linear-gradient(135deg, #11cdef, #1171ef);">
            <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p class="mb-0 opacity-75">Total Pendapatan</p>
        </div>
    </div>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="500">
    <div class="col-md-12">
        <div class="card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0" style="color: #5e72e4;">
                    <i class="fas fa-history me-2"></i>Pengiriman Terbaru
                </h5>
                @if(Auth::user()->role == 'admin')
                <a href="{{ route('shipments.create') }}" class="btn btn-primary-custom" style="background: #5e72e4; border: none;">
                    <i class="fas fa-plus me-2"></i>Buat Pengiriman
                </a>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>No Resi</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentShipments as $shipment)
                        <tr>
                            <td class="fw-bold" style="color: #5e72e4;">{{ $shipment->tracking_number }}</td>
                            <td>{{ $shipment->sender->name ?? '-' }}</td>
                            <td>{{ $shipment->receiver->name ?? '-' }}</td>
                            <td>
                                @php
                                    $badgeClass = 'badge-pending';
                                    if($shipment->status == 'delivered') $badgeClass = 'badge-delivered';
                                    elseif(in_array($shipment->status, ['picked_up','in_transit','arrived_at_branch','out_for_delivery'])) $badgeClass = 'badge-transit';
                                @endphp
                                <span class="badge-custom {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $shipment->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-sm btn-outline-primary rounded-pill" style="color: #5e72e4; border-color: #5e72e4;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                Belum ada data pengiriman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
