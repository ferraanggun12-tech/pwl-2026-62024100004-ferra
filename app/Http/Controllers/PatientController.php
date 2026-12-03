<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    // Menampilkan data pasien
    public function index(Request $request)
    {
        $query = Patient::query();

        // Pencarian nama atau nomor rekam medis
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_number', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Sorting data
        $allowedSorts = ['name', 'medical_record_number', 'created_at'];

        $sort = in_array($request->sort, $allowedSorts)
            ? $request->sort
            : 'name';

        $direction = $request->direction === 'desc'
            ? 'desc'
            : 'asc';

        $query->orderBy($sort, $direction);

        // Pagination
        $patients = $query->paginate(10)->withQueryString();

        return view('pasien.index', compact('patients'));
    }

    // Form tambah pasien
    public function create()
    {
        return view('pasien.create');
    }

    // Menyimpan data pasien
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => 'required|unique:patients,medical_record_number',
            'name' => 'required|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('patients', 'public');
        }

        Patient::create($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Form edit pasien
    public function edit(Patient $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    // Memperbarui data pasien
    public function update(Request $request, Patient $pasien)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required',
                Rule::unique('patients', 'medical_record_number')
                    ->ignore($pasien->id),
            ],
            'name' => 'required|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $oldPhoto = $pasien->photo;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('patients', 'public');
        }

        $pasien->update($validated);

        // Menghapus foto lama jika foto berhasil diganti
        if (
            $request->hasFile('photo') &&
            $oldPhoto &&
            $oldPhoto !== $pasien->photo
        ) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy(Patient $pasien)
    {
        $photo = $pasien->photo;

        $pasien->delete();

        // Menghapus file foto dari storage
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
