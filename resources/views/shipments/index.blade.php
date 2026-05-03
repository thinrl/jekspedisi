@extends('layouts.app')

@section('title', 'Daftar Pengiriman - Jilan Express')
@section('page-title', 'Manajemen Pengiriman')

@section('content')
<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <h5 class="mb-2 mb-md-0" style="color: #5e72e4;">
                    <i class="fas fa-box me-2"></i>Semua Pengiriman
                </h5>
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 250px;">
                        <input type="text" id="searchInput" class="form-control rounded-pill" placeholder="Cari no resi...">
                        <button class="btn btn-primary-custom rounded-pill ms-2" onclick="searchShipment()">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    @if(in_array(Auth::user()->role, ['admin', 'customer']))
                    <a href="{{ route('shipments.create') }}" class="btn btn-primary-custom">
                        <i class="fas fa-plus me-2"></i>Buat Pengiriman
                    </a>
                    @endif
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-custom" id="shipmentsTable">
                    <thead>
                        <tr>
                            <th><i class="fas fa-barcode me-1"></i> No Resi</th>
                            <th><i class="fas fa-user me-1"></i> Pengirim</th>
                            <th><i class="fas fa-user me-1"></i> Penerima</th>
                            <th><i class="fas fa-weight-hanging me-1"></i> Berat</th>
                            <th><i class="fas fa-money-bill me-1"></i> Total</th>
                            <th><i class="fas fa-chart-line me-1"></i> Status</th>
                            <th><i class="fas fa-calendar me-1"></i> Tanggal</th>
                            <th><i class="fas fa-cog me-1"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                        <tr>
                            <td class="fw-bold" style="color: #5e72e4;">{{ $shipment->tracking_number }}</td>
                            <td>{{ $shipment->sender->name ?? '-' }}</td>
                            <td>{{ $shipment->receiver->name ?? '-' }}</td>
                            <td>{{ $shipment->total_weight }} kg</td>
                            <td>Rp {{ number_format($shipment->total_price, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $statusConfig = [
                                        'pending' => ['class' => 'badge-pending', 'icon' => 'fa-clock', 'text' => 'Menunggu'],
                                        'picked_up' => ['class' => 'badge-transit', 'icon' => 'fa-hand-peace', 'text' => 'Dijemput'],
                                        'in_transit' => ['class' => 'badge-transit', 'icon' => 'fa-truck', 'text' => 'Perjalanan'],
                                        'arrived_at_branch' => ['class' => 'badge-transit', 'icon' => 'fa-flag-checkered', 'text' => 'Tiba di Cabang'],
                                        'out_for_delivery' => ['class' => 'badge-transit', 'icon' => 'fa-motorcycle', 'text' => 'Dikirim'],
                                        'delivered' => ['class' => 'badge-delivered', 'icon' => 'fa-check-circle', 'text' => 'Selesai'],
                                        'cancelled' => ['class' => 'badge-pending', 'icon' => 'fa-times-circle', 'text' => 'Dibatalkan']
                                    ];
                                    $config = $statusConfig[$shipment->status] ?? $statusConfig['pending'];
                                @endphp
                                <span class="badge-custom {{ $config['class'] }}">
                                    <i class="fas {{ $config['icon'] }} me-1"></i>
                                    {{ $config['text'] }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($shipment->shipment_date)->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if(in_array(Auth::user()->role, ['admin', 'manager', 'courier']))
                                        @if(Auth::user()->role == 'courier' && $shipment->courier_id != Auth::user()->id)
                                            <!-- Kurir tidak bisa edit punya orang lain -->
                                        @else
                                            <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-sm btn-outline-primary rounded-pill" title="Edit" style="color: #5e72e4; border-color: #5e72e4;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                    @endif
                                    @if(Auth::user()->role == 'admin')
                                        <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" class="d-inline ms-1"
                                              onsubmit="return confirm('Yakin ingin menghapus pengiriman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                Belum ada data pengiriman
                                @if(in_array(Auth::user()->role, ['admin', 'customer']))
                                    <div class="mt-3">
                                        <a href="{{ route('shipments.create') }}" class="btn btn-primary-custom">
                                            <i class="fas fa-plus me-2"></i>Buat Pengiriman Pertama
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </table>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function searchShipment() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let rows = document.querySelectorAll('#shipmentsTable tbody tr');

        rows.forEach(row => {
            let trackingNumber = row.cells[0]?.innerText.toLowerCase() || '';
            if (trackingNumber.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    document.getElementById('searchInput')?.addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            searchShipment();
        }
    });
</script>
@endpush
@endsection
