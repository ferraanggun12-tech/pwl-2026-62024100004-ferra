<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use App\Models\Registration;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_number', 'like', "%{$search}%");
            });
        }

        return PatientResource::collection(
            $query->orderBy('name')->paginate(10)->withQueryString()
        )->additional(['success' => true]);
    }

    public function show(Patient $patient)
    {
        return (new PatientResource($patient))
            ->additional(['success' => true]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => ['required', 'unique:patients,medical_record_number'],
            'name'       => ['required', 'max:255'],
            'gender'     => ['required', 'in:L,P'],
            'birth_date' => ['required', 'date'],
            'address'    => ['nullable', 'string'],
            'phone'      => ['nullable', 'max:20'],
        ]);

        $patient = Patient::create($validated);

        return (new PatientResource($patient))
            ->additional([
                'success' => true,
                'message' => 'Pasien berhasil dibuat.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name'       => ['required', 'max:255'],
            'gender'     => ['required', 'in:L,P'],
            'birth_date' => ['required', 'date'],
            'address'    => ['nullable', 'string'],
            'phone'      => ['nullable', 'max:20'],
        ]);

        $patient->update($validated);

        return (new PatientResource($patient))
            ->additional([
                'success' => true,
                'message' => 'Pasien berhasil diperbarui.',
            ]);
    }

    public function destroy(Patient $patient)
    {
        if (Registration::where('patient_id', $patient->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Pasien tidak dapat dihapus karena sudah memiliki pendaftaran.',
            ], 422);
        }

        $patient->delete();

        return response()->json(null, 204);
    }
}