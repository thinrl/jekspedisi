<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentTracking;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    // Halaman form tracking
    public function index()
    {
        return view('tracking.index');
    }

    // Proses pencarian tracking (LENGKAP dengan data tracking untuk map)
    public function search(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|string'
        ]);

        // Cari shipment beserta relasinya
        $shipment = Shipment::with([
            'originBranch',
            'destinationBranch',
            'courier',
            'sender',
            'receiver'
        ])->where('tracking_number', $request->tracking_number)->first();

        // Jika shipment ditemukan, ambil data trackings-nya
        $trackings = collect(); // default kosong
        if ($shipment) {
            $trackings = ShipmentTracking::where('shipment_id', $shipment->id)
                ->orderBy('tracked_at', 'desc') // terbaru di atas
                ->get();
        }

        return view('tracking.index', compact('shipment', 'trackings'));
    }

    // API untuk mobile / AJAX (AMbil data tracking dalam format JSON)
    public function track($trackingNumber)
    {
        $shipment = Shipment::with([
            'originBranch',
            'destinationBranch',
            'courier',
            'sender',
            'receiver'
        ])->where('tracking_number', $trackingNumber)->first();

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'No Resi tidak ditemukan'
            ], 404);
        }

        // Ambil semua tracking history
        $trackings = ShipmentTracking::where('shipment_id', $shipment->id)
            ->orderBy('tracked_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'shipment' => $shipment,
                'trackings' => $trackings
            ]
        ]);
    }

    // API untuk mendapatkan lokasi terbaru (untuk map realtime)
    public function getLatestLocation($trackingNumber)
    {
        $shipment = Shipment::where('tracking_number', $trackingNumber)->first();

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Resi tidak ditemukan'
            ]);
        }

        $latestTracking = ShipmentTracking::where('shipment_id', $shipment->id)
            ->orderBy('tracked_at', 'desc')
            ->first();

        if (!$latestTracking) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada data tracking'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'latitude' => $latestTracking->latitude,
                'longitude' => $latestTracking->longitude,
                'location' => $latestTracking->location,
                'status' => $latestTracking->status,
                'description' => $latestTracking->description,
                'tracked_at' => $latestTracking->tracked_at
            ]
        ]);
    }
}
