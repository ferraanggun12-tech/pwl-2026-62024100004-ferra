<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationReportController extends Controller
{
    public function index(Request $request)
    {
        // Validasi tanggal
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date'
            ],
        ]);

        // Mengambil data pendaftaran dan relasinya
        $query = Registration::with([
            'patient',
            'doctor',
            'queue'
        ]);

        // Filter tanggal awal
        if (!empty($validated['start_date'])) {
            $query->whereDate(
                'registration_date',
                '>=',
                $validated['start_date']
            );
        }

        // Filter tanggal akhir
        if (!empty($validated['end_date'])) {
            $query->whereDate(
                'registration_date',
                '<=',
                $validated['end_date']
            );
        }

        // Mengurutkan data berdasarkan tanggal
        $registrations = $query
            ->orderBy('registration_date', 'desc')
            ->get();

        // Menghitung ringkasan laporan
        $total = $registrations->count();

        $waiting = $registrations
            ->where('status', 'waiting')
            ->count();

        $inProgress = $registrations
            ->where('status', 'in_progress')
            ->count();

        $completed = $registrations
            ->where('status', 'completed')
            ->count();

        return view('laporan.pendaftaran', compact(
            'registrations',
            'total',
            'waiting',
            'inProgress',
            'completed'
        ));
    }
}
