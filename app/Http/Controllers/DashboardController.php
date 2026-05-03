<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (in_array($user->role, ['customer', 'courier'])) {
            return redirect()->route('shipments.index');
        }

        if (!in_array($user->role, ['admin', 'manager'])) {
            abort(403, 'Akses ditolak! Hanya Admin dan Manager yang bisa melihat dashboard.');
        }

        $totalShipments = Shipment::count();
        $completedShipments = Shipment::where('status', 'delivered')->count();
        $inTransitShipments = Shipment::whereIn('status', ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'])->count();
        $totalRevenue = Payment::where('payment_status', 'paid')->sum('amount');
        $recentShipments = Shipment::with(['sender', 'receiver'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalShipments',
            'completedShipments',
            'inTransitShipments',
            'totalRevenue',
            'recentShipments'
        ));
    }
}
