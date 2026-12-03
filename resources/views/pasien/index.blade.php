
@extends('layouts.app')

@section('content')

<div style="width: 100%; padding: 5px 0 25px;">

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">

        <h2 style="margin: 0; font-size: 24px; font-weight: bold;">
            Data Pasien
        </h2>

        <a href="{{ route('pasien.create') }}"
            style="background-color: #007bff; color: white; padding: 9px 16px; text-decoration: none; border-radius: 5px; font-weight: bold; white-space: nowrap;">
            + Tambah Pasien
        </a>

    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 12px; margin-bottom: 15px; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Search, Filter dan Sorting --}}
    <form method="GET"
        action="{{ route('pasien.index') }}"
        style="background: #f8f9fa; padding: 15px; margin-bottom: 0; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">

        {{-- Pencarian --}}
        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama / No. RM..."
            style="padding: 9px 12px; border: 1px solid #ced4da; border-radius: 5px; flex: 1; min-width: 180px;">

        {{-- Filter Gender --}}
        <select name="gender"
            style="padding: 9px 12px; border: 1px solid #ced4da; border-radius: 5px;">

            <option value="">-- Semua Gender --</option>

            <option value="L" {{ request('gender') == 'L' ? 'selected' : '' }}>
                Laki-laki (L)
            </option>

            <option value="P" {{ request('gender') == 'P' ? 'selected' : '' }}>
                Perempuan (P)
            </option>

        </select>

        {{-- Sorting --}}
        <select name="sort"
            style="padding: 9px 12px; border: 1px solid #ced4da; border-radius: 5px;">

            <option value="name" {{ request('sort', 'name') == 'name' ? 'selected' : '' }}>
                Urut: Nama
            </option>

            <option value="medical_record_number" {{ request('sort') == 'medical_record_number' ? 'selected' : '' }}>
                Urut: No. RM
            </option>

            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>
                Urut: Tanggal Input
            </option>

        </select>

        {{-- Arah Sorting --}}
        <select name="direction"
            style="padding: 9px 12px; border: 1px solid #ced4da; border-radius: 5px;">

            <option value="asc" {{ request('direction', 'asc') == 'asc' ? 'selected' : '' }}>
                A-Z (Asc)
            </option>

            <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>
                Z-A (Desc)
            </option>

        </select>

        {{-- Tombol Filter --}}
        <button type="submit"
            style="background-color: #28a745; color: white; border: none; padding: 9px 17px; border-radius: 5px; cursor: pointer; font-weight: bold;">
            Filter
        </button>

        {{-- Tombol Reset --}}
        <a href="{{ route('pasien.index') }}"
            style="background-color: #6c757d; color: white; padding: 9px 17px; text-decoration: none; border-radius: 5px; font-weight: bold;">
            Reset
        </a>

    </form>

    {{-- Tabel Data Pasien --}}
    <div style="width: 100%; overflow-x: auto; background: white;">

        <table style="width: 100%; min-width: 1100px; table-layout: fixed; border-collapse: collapse; background: white;">

            {{-- Pengaturan Lebar Kolom --}}
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 9%;">
                <col style="width: 9%;">
                <col style="width: 8%;">
                <col style="width: 13%;">
                <col style="width: 9%;">
                <col style="width: 13%;">
                <col style="width: 15%;">
                <col style="width: 20%;">
            </colgroup>

            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">

                    <th style="padding: 13px 10px; text-align: left;">No.</th>

                    <th style="padding: 13px 10px; text-align: left;">No. RM</th>

                    <th style="padding: 13px 10px; text-align: left;">Nama</th>

                    <th style="padding: 13px 10px; text-align: left;">Gender</th>

                    <th style="padding: 13px 10px; text-align: left;">Tanggal Lahir</th>

                    <th style="padding: 13px 10px; text-align: left;">Alamat</th>

                    <th style="padding: 13px 10px; text-align: left;">Telepon</th>

                    <th style="padding: 13px 10px; text-align: center;">Foto</th>

                    <th style="padding: 13px 10px; text-align: center;">Aksi</th>

                </tr>
            </thead>

            <tbody>

                @forelse ($patients as $index => $patient)

                    <tr style="border-bottom: 1px solid #dee2e6;">

                        {{-- Nomor --}}
                        <td style="padding: 13px 10px;">
                            {{ $patients->firstItem() + $index }}
                        </td>

                        {{-- Nomor Rekam Medis --}}
                        <td style="padding: 13px 10px; overflow-wrap: anywhere;">
                            {{ $patient->medical_record_number }}
                        </td>

                        {{-- Nama --}}
                        <td style="padding: 13px 10px; overflow-wrap: anywhere;">
                            {{ $patient->name }}
                        </td>

                        {{-- Gender --}}
                        <td style="padding: 13px 10px;">
                            {{ $patient->gender }}
                        </td>

                        {{-- Tanggal Lahir --}}
                        <td style="padding: 13px 10px; white-space: nowrap;">
                            {{ $patient->birth_date }}
                        </td>

                        {{-- Alamat --}}
                        <td style="padding: 13px 10px; overflow-wrap: anywhere;">
                            {{ $patient->address ?? '-' }}
                        </td>

                        {{-- Telepon --}}
                        <td style="padding: 13px 10px; overflow-wrap: anywhere;">
                            {{ $patient->phone ?? '-' }}
                        </td>

                        {{-- Foto --}}
                        <td style="padding: 10px; text-align: center;">

                            @if ($patient->photo)

                                <img src="{{ asset('storage/' . $patient->photo) }}"
                                    alt="Foto {{ $patient->name }}"
                                    style="width: 55px; height: 55px; object-fit: cover; border-radius: 5px;">

                            @else

                                <span style="color: #6c757d; font-size: 13px;">
                                    Belum ada foto
                                </span>

                            @endif

                        </td>

                        {{-- Aksi --}}
                        <td style="padding: 13px 10px; text-align: center; white-space: nowrap;">

                            <a href="{{ route('pasien.edit', $patient->id) }}"
                                style="color: #ffc107; text-decoration: none; font-weight: bold; margin-right: 8px;">
                                Edit
                            </a>

                            <form action="{{ route('pasien.destroy', $patient->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background: none; border: none; color: #dc3545; cursor: pointer; font-weight: bold;">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9"
                            style="text-align: center; padding: 25px; color: #6c757d;">
                            Data pasien tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination dan Informasi Data --}}
    <div style="padding: 15px 0;">

        {{ $patients->links() }}

        <p style="font-size: 14px; color: #6c757d; margin-top: 8px;">
            Menampilkan {{ $patients->count() }}
            dari {{ $patients->total() }} data pasien.
        </p>

    </div>

</div>

@endsection
