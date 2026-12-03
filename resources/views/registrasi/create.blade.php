
@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 800px;">

    <h2 style="margin-bottom: 20px; font-weight: bold;">
        Form Pendaftaran
    </h2>

    @if (session('error'))
        <div style="color:red; margin-bottom:10px;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <ul style="color:red; margin-bottom:10px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('registrasi.store') }}" method="POST">
        @csrf

        {{-- Pilih Pasien --}}
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">
                Pasien:
            </label>

            <select name="patient_id"
                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;"
                required>

                <option value="">-- Pilih Pasien --</option>

                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                        @selected(old('patient_id') == $patient->id)>
                        {{ $patient->medical_record_number }} - {{ $patient->name }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Pilih Dokter --}}
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">
                Dokter Tujuan:
            </label>

            <select name="doctor_id"
                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;"
                required>

                <option value="">-- Pilih Dokter --</option>

                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}"
                        @selected(old('doctor_id') == $doctor->id)>
                        {{ $doctor->name }} (Poli: {{ $doctor->poli->name ?? '-' }})
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Tanggal Pendaftaran --}}
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">
                Tanggal Pendaftaran:
            </label>

            <input type="date"
                name="registration_date"
                value="{{ old('registration_date', date('Y-m-d')) }}"
                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;"
                required>
        </div>

        {{-- Keluhan --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">
                Keluhan:
            </label>

            <textarea name="complaint"
                rows="3"
                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;"
                placeholder="Tuliskan keluhan pasien...">{{ old('complaint') }}</textarea>
        </div>

        {{-- Tombol --}}
        <div>
            <button type="submit"
                style="background-color: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-right: 10px;">
                Daftarkan
            </button>

            <a href="{{ route('registrasi.index') }}"
                style="color: #6c757d; text-decoration: none; font-weight: bold;">
                Kembali
            </a>
        </div>

    </form>
</div>
@endsection
