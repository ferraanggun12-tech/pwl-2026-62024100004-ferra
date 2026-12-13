<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        // eager loading Poli (ketentuan 9)
        $query = Doctor::with('poli');

        // search nama / kode dokter (ketentuan 12)
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('doctor_code', 'like', "%{$search}%");
            });
        }

        // filter poli (ketentuan 13)
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // pagination maksimal 10 (ketentuan 14)
        return DoctorResource::collection(
            $query->orderBy('name')->paginate(10)->withQueryString()
        )->additional(['success' => true]);
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('poli');

        return (new DoctorResource($doctor))
            ->additional(['success' => true]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_code'    => ['required', 'string', 'max:50', 'unique:doctors,doctor_code'],
            'name'           => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:20'],
            'is_active'      => ['sometimes', 'boolean'],
            'poli_id'        => ['required', 'exists:' . Poli::class . ',id'],
        ]);

        $doctor = Doctor::create($validated);
        $doctor->load('poli');

        return (new DoctorResource($doctor))
            ->additional([
                'success' => true,
                'message' => 'Dokter berhasil dibuat.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'doctor_code'    => [
                'required', 'string', 'max:50',
                Rule::unique('doctors', 'doctor_code')->ignore($doctor->id),
            ],
            'name'           => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:20'],
            'is_active'      => ['sometimes', 'boolean'],
            'poli_id'        => ['required', 'exists:' . Poli::class . ',id'],
        ]);

        $doctor->update($validated);
        $doctor->load('poli');

        return (new DoctorResource($doctor))
            ->additional([
                'success' => true,
                'message' => 'Dokter berhasil diperbarui.',
            ]);
    }

    public function destroy(Doctor $doctor)
    {
        // aturan project: dokter yang sudah dipakai pendaftaran tidak boleh dihapus
        if (Registration::where('doctor_id', $doctor->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Dokter tidak dapat dihapus karena sudah dipakai pada pendaftaran.',
            ], 422);
        }

        $doctor->delete();

        return response()->json(null, 204);
    }
}