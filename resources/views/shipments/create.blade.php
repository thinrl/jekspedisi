@extends('layouts.app')

@section('title', 'Buat Pengiriman - Jilan Express')
@section('page-title', 'Buat Pengiriman Baru')

@section('content')
<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card-custom p-4">
            <form action="{{ route('shipments.store') }}" method="POST" enctype="multipart/form-data" id="shipmentForm">
                @csrf

                <div class="row">
                    <div class="col-md-6" data-aos="fade-right" data-aos-delay="100">
                        <div class="card rounded-4 border-0 shadow-sm mb-4">
                            <div class="card-header rounded-4 rounded-bottom-0" style="background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%); color: white;">
                                <i class="fas fa-user me-2"></i> Data Pengirim
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="sender_name" class="form-control rounded-pill" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="sender_phone" class="form-control rounded-pill" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="sender_email" class="form-control rounded-pill" value="{{ Auth::user()->role == 'customer' ? Auth::user()->email : '' }}" {{ Auth::user()->role == 'customer' ? 'readonly' : '' }}>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                                    <textarea name="sender_address" class="form-control rounded-4" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
                        <div class="card rounded-4 border-0 shadow-sm mb-4">
                            <div class="card-header rounded-4 rounded-bottom-0" style="background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%); color: white;">
                                <i class="fas fa-user me-2"></i> Data Penerima
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="receiver_name" class="form-control rounded-pill" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="receiver_phone" class="form-control rounded-pill" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="receiver_email" class="form-control rounded-pill">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                                    <textarea name="receiver_address" class="form-control rounded-4" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card rounded-4 border-0 shadow-sm mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-header rounded-4 rounded-bottom-0" style="background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%); color: white;">
                        <i class="fas fa-truck me-2"></i> Detail Pengiriman
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Kota Asal <span class="text-danger">*</span></label>
                                <select name="origin_branch_id" id="origin_branch_id" class="form-select rounded-pill" required>
                                    <option value="">Pilih Kota Asal</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->city }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Kota Tujuan <span class="text-danger">*</span></label>
                                <select name="destination_branch_id" id="destination_branch_id" class="form-select rounded-pill" required>
                                    <option value="">Pilih Kota Tujuan</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->city }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-semibold">Berat (kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" name="total_weight" id="weight" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-semibold">Pilih Tarif</label>
                                <select name="rate_id" id="rate_id" class="form-select rounded-pill" required>
                                    <option value="">Pilih Rute</option>
                                    @foreach($rates as $rate)
                                        <option value="{{ $rate->id }}" data-price="{{ $rate->price_per_kg }}">
                                            {{ $rate->origin_city }} → {{ $rate->destination_city }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-semibold">Total Harga</label>
                                <input type="text" id="total_price" class="form-control rounded-pill bg-light" readonly>
                            </div>
                        </div>

                        <div class="row">
                            @if(Auth::user()->role == 'admin')
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Assign Kurir (Opsional)</label>
                                <select name="courier_id" class="form-select rounded-pill">
                                    <option value="">-- Pilih Kurir --</option>
                                    @foreach($couriers as $courier)
                                        <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Foto Barang</label>
                                <input type="file" name="photo" class="form-control rounded-pill" accept="image/*">
                                <small class="text-muted">Upload foto barang (opsional)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2" data-aos="fade-up" data-aos-delay="400">
                    <a href="{{ route('shipments.index') }}" class="btn btn-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-save me-2"></i>Simpan Pengiriman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $('#rate_id, #weight').on('change', function() {
        let price = $('#rate_id option:selected').data('price') || 0;
        let weight = $('#weight').val() || 0;
        let total = price * weight;
        $('#total_price').val('Rp ' + total.toLocaleString('id-ID'));
        $('<input>').attr({type:'hidden', name:'total_price', value:total}).appendTo('#shipmentForm');
    });
</script>
@endpush
@endsection
