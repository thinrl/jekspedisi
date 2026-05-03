<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Rate;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    // Menampilkan daftar pengiriman sesuai role login.
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'courier') {
            $shipments = Shipment::with(['sender', 'receiver'])
                        ->where('courier_id', $user->id)
                        ->latest()
                        ->get();
        } elseif ($user->role == 'customer') {
            $shipments = Shipment::with(['sender', 'receiver'])
                        ->whereHas('sender', fn ($query) => $query->where('email', $user->email))
                        ->orWhereHas('receiver', fn ($query) => $query->where('email', $user->email))
                        ->latest()
                        ->get();
        } else {
            $shipments = Shipment::with(['sender', 'receiver'])->latest()->get();
        }

        return view('shipments.index', compact('shipments'));
    }

    // Menampilkan form tambah (CREATE) - ADMIN & CUSTOMER
    public function create()
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'customer'])) {
            abort(403, 'Akses ditolak! Hanya Admin dan Customer yang bisa membuat pengiriman.');
        }

        $branches = Branch::all();
        $rates = Rate::all();
        $couriers = User::where('role', 'courier')->get();

        return view('shipments.create', compact('branches', 'rates', 'couriers'));
    }

    // Menyimpan data baru (STORE) - ADMIN & CUSTOMER
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'customer'])) {
            abort(403, 'Akses ditolak! Hanya Admin dan Customer yang bisa membuat pengiriman.');
        }

        $request->validate([
            'sender_name' => 'required',
            'sender_phone' => 'required',
            'sender_address' => 'required',
            'sender_email' => 'nullable|email',
            'receiver_name' => 'required',
            'receiver_phone' => 'required',
            'receiver_address' => 'required',
            'receiver_email' => 'nullable|email',
            'origin_branch_id' => 'required',
            'destination_branch_id' => 'required',
            'total_weight' => 'required|numeric',
            'total_price' => 'required|numeric',
            'rate_id' => 'required',
        ]);

        $senderEmail = $user->role == 'customer'
            ? $user->email
            : ($request->sender_email ?: 'sender_' . Str::uuid() . '@temp.com');

        $sender = Customer::updateOrCreate([
            'email' => $senderEmail,
        ], [
            'name' => $request->sender_name,
            'phone' => $request->sender_phone,
            'address' => $request->sender_address,
            'password' => bcrypt('password'),
            'city' => Branch::find($request->origin_branch_id)->city ?? '',
        ]);

        $receiverEmail = $request->receiver_email ?: 'receiver_' . Str::uuid() . '@temp.com';

        $receiver = Customer::updateOrCreate([
            'email' => $receiverEmail,
        ], [
            'name' => $request->receiver_name,
            'phone' => $request->receiver_phone,
            'address' => $request->receiver_address,
            'password' => bcrypt('password'),
            'city' => Branch::find($request->destination_branch_id)->city ?? '',
        ]);

        // Upload foto
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('shipments', 'public');
        }

        // Buat tracking number unik
        $trackingNumber = 'EXP-' . strtoupper(Str::random(8));

        // Buat shipment
        $shipment = Shipment::create([
            'tracking_number' => $trackingNumber,
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'origin_branch_id' => $request->origin_branch_id,
            'destination_branch_id' => $request->destination_branch_id,
            'courier_id' => $user->role == 'admin' ? ($request->courier_id ?? null) : null,
            'rate_id' => $request->rate_id,
            'total_weight' => $request->total_weight,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'shipment_date' => now(),
            'photo' => $photoPath,
        ]);

        // Buat payment record
        Payment::create([
            'shipment_id' => $shipment->id,
            'amount' => $request->total_price,
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'payment_date' => null,
        ]);

        return redirect()->route('shipments.index')->with('success', 'Pengiriman berhasil dibuat! No Resi: ' . $trackingNumber);
    }

    // Menampilkan detail (SHOW) - sesuai role login.
    public function show(Shipment $shipment)
    {
        $user = Auth::user();

        if ($user->role == 'courier' && $shipment->courier_id != $user->id) {
            abort(403, 'Akses ditolak! Anda hanya bisa melihat pengiriman yang ditugaskan kepada Anda.');
        }

        if ($user->role == 'customer' && !in_array($user->email, [
            $shipment->sender->email ?? null,
            $shipment->receiver->email ?? null,
        ])) {
            abort(403, 'Akses ditolak! Anda hanya bisa melihat pengiriman milik Anda.');
        }

        $shipment->load(['sender', 'receiver', 'originBranch', 'destinationBranch', 'courier', 'payment']);
        return view('shipments.show', compact('shipment'));
    }

    // Menampilkan form edit (EDIT) - ADMIN, MANAGER, COURIER (tugas sendiri)
    public function edit(Shipment $shipment)
    {
        $user = Auth::user();

        if ($user->role == 'courier') {
            if ($shipment->courier_id != $user->id) {
                abort(403, 'Akses ditolak! Anda hanya bisa mengupdate pengiriman yang ditugaskan kepada Anda.');
            }
        }

        if (!in_array($user->role, ['admin', 'manager', 'courier'])) {
            abort(403, 'Akses ditolak!');
        }

        $couriers = User::where('role', 'courier')->get();
        return view('shipments.edit', compact('shipment', 'couriers'));
    }

    // Update data (UPDATE) - ADMIN, MANAGER, COURIER (tugas sendiri)
    public function update(Request $request, Shipment $shipment)
    {
        $user = Auth::user();

        if ($user->role == 'courier') {
            if ($shipment->courier_id != $user->id) {
                abort(403, 'Akses ditolak! Anda hanya bisa mengupdate pengiriman yang ditugaskan kepada Anda.');
            }
        }

        if (!in_array($user->role, ['admin', 'manager', 'courier'])) {
            abort(403, 'Akses ditolak!');
        }

        $request->validate([
            'status' => 'required',
            'courier_id' => 'nullable',
        ]);

        $data = [
            'status' => $request->status,
        ];

        if (in_array($user->role, ['admin', 'manager'])) {
            $data['courier_id'] = $request->courier_id;
        }

        $shipment->update($data);

        // Jika status delivered, update payment
        if ($request->status == 'delivered') {
            if ($shipment->payment) {
                $shipment->payment()->update([
                    'payment_status' => 'paid',
                    'payment_date' => now(),
                ]);
            }
        }

        return redirect()->route('shipments.index')->with('success', 'Pengiriman berhasil diupdate!');
    }

    // Hapus data (DESTROY) - HANYA ADMIN
    public function destroy(Shipment $shipment)
    {
        $user = Auth::user();

        if ($user->role != 'admin') {
            abort(403, 'Akses ditolak! Hanya Admin yang bisa menghapus pengiriman.');
        }

        if ($shipment->payment) {
            $shipment->payment->delete();
        }

        if ($shipment->items) {
            $shipment->items()->delete();
        }

        if ($shipment->trackings) {
            $shipment->trackings()->delete();
        }

        $shipment->delete();

        return redirect()->route('shipments.index')->with('success', 'Pengiriman dihapus!');
    }
}
