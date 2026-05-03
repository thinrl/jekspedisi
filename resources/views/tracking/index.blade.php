<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Paket - Jilan Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #172b4d 0%, #5e72e4 100%);
            min-height: 100vh;
        }
        .tracking-card {
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .tracking-header {
            background: linear-gradient(135deg, #172b4d 0%, #5e72e4 100%);
            padding: 40px;
            text-align: center;
            color: white;
        }
        .btn-track {
            background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-track:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(94, 114, 228, 0.4);
        }
        .timeline-step {
            text-align: center;
            position: relative;
        }
        .step-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: #5e72e4;
            transition: all 0.3s;
        }
        .step-icon.active {
            background: #5e72e4;
            color: white;
            box-shadow: 0 0 0 10px rgba(94, 114, 228, 0.2);
        }
        .step-icon.completed {
            background: #2dce89;
            color: white;
        }
        .step-text {
            font-size: 12px;
            color: #666;
        }
        .step-text.active {
            color: #5e72e4;
            font-weight: bold;
        }
        #trackingMap {
            height: 400px;
            border-radius: 15px;
            z-index: 1;
        }
        .info-card {
            background: #f8f9fe;
            border-radius: 15px;
            padding: 15px;
            margin-top: 15px;
        }
        .live-badge {
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { opacity: 0.6; }
            70% { opacity: 1; }
            100% { opacity: 0.6; }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="tracking-card">
                    <div class="tracking-header">
                        <i class="fas fa-truck-fast fa-3x mb-3"></i>
                        <h2>Lacak Pengiriman Anda</h2>
                        <p>Masukkan nomor resi untuk melacak paket secara real-time</p>
                    </div>

                    <div class="p-4">
                        <form method="GET" action="{{ route('tracking.search') }}" id="trackingForm">
                            <div class="input-group mb-4">
                                <input type="text" name="tracking_number" class="form-control form-control-lg rounded-pill"
                                       placeholder="Contoh: EXP-ABC12345" value="{{ request('tracking_number') }}" required>
                                <button type="submit" class="btn btn-track rounded-pill px-4 ms-2">
                                    <i class="fas fa-search me-2"></i>Lacak
                                </button>
                            </div>
                        </form>

                        @if(isset($shipment) && $shipment)
                        <div class="mt-4">
                            <!-- Alert Info -->
                            <div class="alert" style="background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%); color: white; border: none; border-radius: 15px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-barcode fa-2x me-3"></i>
                                        <strong>No Resi:</strong> {{ $shipment->tracking_number }}
                                    </div>
                                    <div>
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <span id="liveStatus" class="live-badge">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- MAP Container -->
                            <div id="trackingMap"></div>

                            <!-- Info Lokasi Terkini -->
                            <div class="info-card" id="locationInfo">
                                <div class="row">
                                    <div class="col-md-6">
                                        <i class="fas fa-map-pin me-2" style="color: #5e72e4;"></i>
                                        <strong>Lokasi Terkini:</strong>
                                        <span id="currentLocation">Memuat data...</span>
                                    </div>
                                    <div class="col-md-6">
                                        <i class="fas fa-clock me-2" style="color: #5e72e4;"></i>
                                        <strong>Waktu Update:</strong>
                                        <span id="updateTime">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline Steps -->
                            <div class="mt-4">
                                <h6 class="mb-3" style="color: #5e72e4;">
                                    <i class="fas fa-chart-line me-2"></i>Status Pengiriman
                                </h6>
                                <div class="row text-center">
                                    @php
                                        $steps = [
                                            'pending' => ['icon' => 'fa-clock', 'label' => 'Menunggu'],
                                            'picked_up' => ['icon' => 'fa-hand-peace', 'label' => 'Dijemput'],
                                            'in_transit' => ['icon' => 'fa-truck', 'label' => 'Dalam Perjalanan'],
                                            'arrived_at_branch' => ['icon' => 'fa-flag-checkered', 'label' => 'Tiba di Cabang'],
                                            'out_for_delivery' => ['icon' => 'fa-motorcycle', 'label' => 'Sedang Dikirim'],
                                            'delivered' => ['icon' => 'fa-home', 'label' => 'Telah Diterima']
                                        ];
                                        $currentIndex = array_search($shipment->status, array_keys($steps));
                                        if ($currentIndex === false) $currentIndex = -1;
                                    @endphp

                                    @foreach($steps as $key => $step)
                                    <div class="col-2 text-center" style="width: 16.6%;">
                                        <div class="step-icon
                                            @if($currentIndex >= $loop->index) completed
                                            @elseif($currentIndex == $loop->index - 1) active
                                            @endif">
                                            <i class="fas {{ $step['icon'] }}"></i>
                                        </div>
                                        <div class="step-text @if($currentIndex >= $loop->index) active @endif">
                                            {{ $step['label'] }}
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Detail Pengiriman -->
                            <div class="card mt-4 rounded-4 border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 style="color: #5e72e4;">
                                        <i class="fas fa-info-circle me-2"></i>Detail Pengiriman
                                    </h6>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-building me-1"></i> Dari:</strong>
                                                {{ $shipment->originBranch->city ?? '-' }}</p>
                                            <p><strong><i class="fas fa-flag-checkered me-1"></i> Ke:</strong>
                                                {{ $shipment->destinationBranch->city ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-truck me-1"></i> Kurir:</strong>
                                                {{ $shipment->courier->name ?? 'Belum ditugaskan' }}</p>
                                            <p><strong><i class="fas fa-weight-hanging me-1"></i> Berat:</strong>
                                                {{ $shipment->total_weight ?? '-' }} kg</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Riwayat Tracking -->
                            @if(isset($trackings) && $trackings->count() > 0)
                            <div class="card mt-4 rounded-4 border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 style="color: #5e72e4;">
                                        <i class="fas fa-history me-2"></i>Riwayat Pelacakan
                                    </h6>
                                    <hr>
                                    <div class="timeline">
                                        @foreach($trackings as $track)
                                        <div class="d-flex mb-3">
                                            <div class="me-3 text-center" style="min-width: 80px;">
                                                <span class="badge" style="background: #5e72e4;">
                                                    {{ \Carbon\Carbon::parse($track->tracked_at)->format('H:i') }}
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y') }}
                                                </small>
                                            </div>
                                            <div>
                                                <i class="fas fa-map-marker-alt me-2" style="color: #5e72e4;"></i>
                                                <strong>{{ $track->location }}</strong>
                                                <p class="mb-0 text-muted small">{{ $track->description }}</p>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @elseif(request('tracking_number'))
                        <div class="alert alert-danger rounded-4 text-center">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                            No Resi tidak ditemukan. Silahkan cek kembali.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @if(isset($shipment) && $shipment && isset($trackings) && $trackings->count() > 0)
    <script>
        // Data tracking dari server
        const trackings = @json($trackings);
        const shipmentStatus = '{{ $shipment->status }}';

        let map;
        let marker;
        let currentIndex = 0;

        // Koordinat default (Indonesia)
        const defaultLat = -6.2088;
        const defaultLng = 106.8456;

        // Inisialisasi Map
        function initMap() {
            // Cari tracking terbaru yang punya koordinat
            let lastValidTracking = trackings.find(t => t.latitude && t.longitude);
            let startLat = lastValidTracking ? parseFloat(lastValidTracking.latitude) : defaultLat;
            let startLng = lastValidTracking ? parseFloat(lastValidTracking.longitude) : defaultLng;

            map = L.map('trackingMap').setView([startLat, startLng], 13);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 19,
                minZoom: 3
            }).addTo(map);

            // Custom icon untuk marker
            const truckIcon = L.divIcon({
                html: '<i class="fas fa-truck" style="font-size: 30px; color: #5e72e4; text-shadow: 0 0 5px white;"></i>',
                iconSize: [30, 30],
                className: 'truck-marker'
            });

            // Tambah marker jika ada koordinat
            if (lastValidTracking) {
                marker = L.marker([startLat, startLng], { icon: truckIcon }).addTo(map);
                marker.bindPopup(`
                    <b>📍 Lokasi Terkini</b><br>
                    ${lastValidTracking.location}<br>
                    <small>Status: ${lastValidTracking.status}</small>
                `).openPopup();
            }

            // Gambar rute jika ada minimal 2 titik dengan koordinat
            const pointsWithCoords = trackings.filter(t => t.latitude && t.longitude);
            if (pointsWithCoords.length >= 2) {
                const latlngs = pointsWithCoords.map(t => [parseFloat(t.latitude), parseFloat(t.longitude)]);
                const routeLine = L.polyline(latlngs, {
                    color: '#5e72e4',
                    weight: 4,
                    opacity: 0.7,
                    dashArray: '5, 10'
                }).addTo(map);

                // Fit map ke route
                map.fitBounds(routeLine.getBounds());
            }
        }

        // Update informasi lokasi di card
        function updateLocationInfo() {
            const latestTracking = trackings[0];
            if (latestTracking) {
                document.getElementById('currentLocation').innerHTML =
                    `<i class="fas fa-map-marker-alt me-1" style="color: #e74c3c;"></i> ${latestTracking.location || 'Tidak tersedia'}`;
                document.getElementById('updateTime').innerHTML =
                    new Date(latestTracking.tracked_at).toLocaleString('id-ID');
            }
        }

        // Animasi marker bergerak (jika ada multiple points)
        function animateMarker() {
            const pointsWithCoords = trackings.filter(t => t.latitude && t.longitude).reverse();
            if (pointsWithCoords.length < 2) return;

            let step = 0;
            const truckIcon = L.divIcon({
                html: '<i class="fas fa-truck" style="font-size: 30px; color: #5e72e4;"></i>',
                iconSize: [30, 30],
                className: 'truck-marker'
            });

            function moveToNext() {
                if (step < pointsWithCoords.length) {
                    const point = pointsWithCoords[step];
                    const lat = parseFloat(point.latitude);
                    const lng = parseFloat(point.longitude);

                    if (marker) marker.remove();
                    marker = L.marker([lat, lng], { icon: truckIcon }).addTo(map);
                    marker.bindPopup(`
                        <b>📍 ${point.location}</b><br>
                        <small>${new Date(point.tracked_at).toLocaleString('id-ID')}</small>
                    `);
                    map.setView([lat, lng], 15);
                    step++;
                    setTimeout(moveToNext, 2000);
                }
            }
            moveToNext();
        }

        // Jalankan semua
        document.addEventListener('DOMContentLoaded', function() {
            initMap();
            updateLocationInfo();

            // Jika status sudah delivered, tampilkan animasi
            if (shipmentStatus === 'delivered') {
                setTimeout(() => {
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success rounded-4 mt-3 text-center';
                    alertDiv.innerHTML = '<i class="fas fa-check-circle fa-2x mb-2 d-block"></i>✅ Paket telah sampai tujuan! Terima kasih telah menggunakan Jilan Express.';
                    document.querySelector('.mt-4').prepend(alertDiv);
                }, 500);
            }
        });
    </script>
    @elseif(isset($shipment) && $shipment)
    <script>
        // Jika tidak ada data tracking (masih pending)
        document.addEventListener('DOMContentLoaded', function() {
            const map = L.map('trackingMap').setView([-6.2088, 106.8456], 13);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap & copy; CARTO'
            }).addTo(map);

            document.getElementById('currentLocation').innerHTML = 'Menunggu update lokasi dari kurir...';
            document.getElementById('updateTime').innerHTML = '-';
        });
    </script>
    @endif
</body>
</html>
