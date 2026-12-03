<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Queue;                          // TAMBAHAN P11
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;             // TAMBAHAN P11

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        // UBAH P11: tambah relasi 'queue' agar nomor antrean bisa ditampilkan
        $query = Registration::with(['patient', 'doctor.poli', 'queue']);

        // 1. Search berdasarkan nama pasien
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('patient', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // 2. Filter berdasarkan dokter
        if ($request->has('doctor_id') && $request->doctor_id != '') {
            $query->where('doctor_id', $request->doctor_id);
        }

        // 3. Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 4. Sorting tanggal terbaru/terlama
        $sortDirection = $request->sort === 'oldest' ? 'asc' : 'desc';
        $query->orderBy('registration_date', $sortDirection);

        // 5. Pagination 10 data per halaman dengan withQueryString()
        $registrations = $query->paginate(10)->withQueryString();
        $doctors = Doctor::all();

        return view('registrasi.index', compact('registrations', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::all();

        // UBAH P11: hanya dokter aktif yang bisa dipilih
        $doctors = Doctor::with('poli')->where('is_active', true)->get();

        return view('registrasi.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        // UBAH P11: 'status' dihapus dari validasi, status ditentukan aplikasi
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'registration_date' => 'required|date',
            'complaint' => 'nullable|string',
        ]);

        // TAMBAHAN P11: business rule, dokter harus aktif
        $doctor = Doctor::findOrFail($validated['doctor_id']);

        if (! $doctor->is_active) {
            return back()
                ->withErrors(['doctor_id' => 'Dokter sedang tidak aktif.'])
                ->withInput();
        }

        // TAMBAHAN P11: Registration + Queue dalam satu transaction
        try {
            DB::transaction(function () use ($validated) {
                $registration = Registration::create([
                    'patient_id'        => $validated['patient_id'],
                    'doctor_id'         => $validated['doctor_id'],
                    'registration_date' => $validated['registration_date'],
                    'complaint'         => $validated['complaint'] ?? null,
                    'status'            => 'waiting',
                ]);
  
                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_number'    => $this->nextQueueNumber(),
                    'status'          => 'waiting',
                ]);
            });

            return redirect()->route('registrasi.index')->with('success', 'Data pendaftaran berhasil ditambahkan.');

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Pendaftaran gagal diproses.')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $registration = Registration::findOrFail($id);
        $patients = Patient::all();

        // UBAH P11: dokter aktif, plus dokter yang sudah terpilih pada data ini
        $doctors = Doctor::with('poli')
            ->where('is_active', true)
            ->orWhere('id', $registration->doctor_id)
            ->get();

        return view('registrasi.edit', compact('registration', 'patients', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        // UBAH P11: 'status' dihapus dari validasi, status hanya berubah lewat aksi Mulai/Selesai
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'registration_date' => 'required|date',
            'complaint' => 'nullable|string',
        ]);

        $registration = Registration::findOrFail($id);

        // TAMBAHAN P11: jika dokter diganti, dokter baru harus aktif
        if ((int) $validated['doctor_id'] !== (int) $registration->doctor_id) {
            $doctor = Doctor::findOrFail($validated['doctor_id']);

            if (! $doctor->is_active) {
                return back()
                    ->withErrors(['doctor_id' => 'Dokter sedang tidak aktif.'])
                    ->withInput();
            }
        }

        $registration->update($validated);

        return redirect()->route('registrasi.index')->with('success', 'Data pendaftaran berhasil diubah.');
    }

    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();

        return redirect()->route('registrasi.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    // TAMBAHAN P11: aksi waiting -> in_progress
    public function start(Registration $registration)
    {
        if ($registration->status !== 'waiting') {
            abort(422, 'Pendaftaran tidak dapat mulai diperiksa.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'in_progress']);
            $registration->queue?->update(['status' => 'in_progress']);
        });

        return back()->with('success', 'Pemeriksaan dimulai.');
    }

    // TAMBAHAN P11: aksi in_progress -> completed
    public function complete(Registration $registration)
    {
        if ($registration->status !== 'in_progress') {
            abort(422, 'Pendaftaran tidak dapat diselesaikan.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'completed']);
            $registration->queue?->update(['status' => 'completed']);
        });

        return back()->with('success', 'Pemeriksaan selesai.');
    }

    // TAMBAHAN P11: nomor antrean ditentukan aplikasi
    private function nextQueueNumber(): int
    {
        $lastNumber = Queue::whereDate('created_at', today())->max('queue_number');

        return ($lastNumber ?? 0) + 1;
    }
}