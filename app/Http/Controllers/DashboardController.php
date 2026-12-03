<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung seluruh pasien
        $totalPatients = Patient::count();

        // Menghitung dokter yang aktif
        $activeDoctors = Doctor::where('is_active', true)->count();

        // Menghitung pendaftaran hari ini
        $todayRegistrations = Registration::whereDate(
            'registration_date',
            today()
        )->count();

        // Menghitung pendaftaran dengan status Waiting
        $waiting = Registration::whereDate('registration_date', today())
            ->where('status', 'waiting')
            ->count();

        // Menghitung pendaftaran dengan status Examined
        $inProgress = Registration::whereDate('registration_date', today())
            ->where('status', 'in_progress')
            ->count();

        // Menghitung pendaftaran dengan status Finished
        $completed = Registration::whereDate('registration_date', today())
            ->where('status', 'completed')
            ->count();

        // Mengambil lima data pendaftaran terbaru
        // Menggunakan relationship pasien, dokter, poli, dan antrean
        $latestRegistrations = Registration::with([
            'patient',
            'doctor.poli',
            'queue'
        ])
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Mengirim data ke halaman dashboard
        return view('dashboard', compact(
            'totalPatients',
            'activeDoctors',
            'todayRegistrations',
            'waiting',
            'inProgress',
            'completed',
            'latestRegistrations'
        ));
    }
}
