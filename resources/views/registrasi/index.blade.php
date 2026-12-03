
@extends('layouts.app')

@section('content')
<div style="padding: 20px;">

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0; font-weight: bold;">Data Pendaftaran</h2>

        <a href="{{ route('registrasi.create') }}"
            style="background-color: #007bff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold;">
            + Tambah Pendaftaran
        </a>
    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan Error --}}
    @if (session('error'))
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Pencarian, Filter, dan Sorting --}}
    <form method="GET" action="{{ route('registrasi.index') }}"
        style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama pasien..."
            style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px; flex: 1; min-width: 180px;">

        {{-- Filter Dokter --}}
        <select name="doctor_id"
            style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">

            <option value="">-- Semua Dokter --</option>

            @foreach ($doctors as $doc)
                <option value="{{ $doc->id }}"
                    {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>
                    {{ $doc->name }}
                </option>
            @endforeach

        </select>

        {{-- Filter Status --}}
        <select name="status"
            style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">

            <option value="">-- Semua Status --</option>

            <option value="waiting"
                {{ request('status') == 'waiting' ? 'selected' : '' }}>
                Waiting
            </option>

            <option value="in_progress"
                {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                Examined
            </option>

            <option value="completed"
                {{ request('status') == 'completed' ? 'selected' : '' }}>
                Finished
            </option>

        </select>

        {{-- Sorting --}}
        <select name="sort"
            style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">

            <option value="latest"
                {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                Terbaru
            </option>

            <option value="oldest"
                {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                Terlama
            </option>

        </select>

        <button type="submit"
            style="background-color: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Filter
        </button>

        <a href="{{ route('registrasi.index') }}"
            style="background-color: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Reset
        </a>

    </form>

    {{-- Tabel Data Pendaftaran --}}
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">

            <thead>
                <tr style="border-bottom: 2px solid #dee2e6; text-align: left; background: #f8f9fa;">
                    <th style="padding: 12px;">No.</th>
                    <th style="padding: 12px;">No. Antrean</th>
                    <th style="padding: 12px;">Nama Pasien</th>
                    <th style="padding: 12px;">Dokter Tujuan</th>
                    <th style="padding: 12px;">Tanggal Daftar</th>
                    <th style="padding: 12px;">Keluhan</th>
                    <th style="padding: 12px;">Status</th>
                    <th style="padding: 12px;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($registrations as $index => $item)

                    <tr style="border-bottom: 1px solid #dee2e6;">

                        {{-- Nomor Urut --}}
                        <td style="padding: 12px;">
                            {{ $registrations->firstItem() + $index }}
                        </td>

                        {{-- Nomor Antrean --}}
                        <td style="padding: 12px; font-weight: bold;">
                            {{ $item->queue->queue_number ?? '-' }}
                        </td>

                        {{-- Nama Pasien --}}
                        <td style="padding: 12px;">
                            {{ $item->patient->name ?? '-' }}
                        </td>

                        {{-- Dokter dan Poli --}}
                        <td style="padding: 12px;">
                            {{ $item->doctor->name ?? '-' }}
                            (Poli: {{ $item->doctor->poli->name ?? '-' }})
                        </td>

                        {{-- Tanggal Pendaftaran --}}
                        <td style="padding: 12px;">
                            {{ $item->registration_date }}
                        </td>

                        {{-- Keluhan --}}
                        <td style="padding: 12px;">
                            {{ $item->complaint ?? '-' }}
                        </td>

                        {{-- Status --}}
                        <td style="padding: 12px;">

                            @if ($item->status === 'waiting')
                                <span style="color: #856404; font-weight: bold;">
                                    Waiting
                                </span>

                            @elseif ($item->status === 'in_progress')
                                <span style="color: #007bff; font-weight: bold;">
                                    Examined
                                </span>

                            @elseif ($item->status === 'completed')
                                <span style="color: #28a745; font-weight: bold;">
                                    Finished
                                </span>

                            @else
                                {{ ucfirst($item->status) }}
                            @endif

                        </td>

                        {{-- Aksi --}}
                        <td style="padding: 12px; white-space: nowrap;">

                            {{-- Mulai Pemeriksaan --}}
                            @if ($item->status === 'waiting')

                                <form action="{{ route('registrasi.start', $item) }}"
                                    method="POST" style="display: inline;">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        style="background-color: #007bff; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; margin-bottom: 5px;">
                                        Mulai Pemeriksaan
                                    </button>

                                </form>

                            {{-- Selesaikan Pemeriksaan --}}
                            @elseif ($item->status === 'in_progress')

                                <form action="{{ route('registrasi.complete', $item) }}"
                                    method="POST" style="display: inline;">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        style="background-color: #28a745; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; margin-bottom: 5px;">
                                        Selesaikan Pemeriksaan
                                    </button>

                                </form>

                            @endif

                            <br>

                            {{-- Edit --}}
                            <a href="{{ route('registrasi.edit', $item->id) }}"
                                style="color: #ffc107; text-decoration: none; margin-right: 10px; font-weight: bold;">
                                Edit
                            </a>

                            {{-- Hapus --}}
                            <form action="{{ route('registrasi.destroy', $item->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data pendaftaran ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background: none; border: none; color: #dc3545; cursor: pointer; font-weight: bold; padding: 0;">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8"
                            style="text-align: center; padding: 30px; color: #6c757d; font-style: italic;">
                            Data pendaftaran tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div style="margin-top: 20px;">

        {{ $registrations->links() }}

        <p style="font-size: 14px; color: #6c757d; margin-top: 5px;">
            Menampilkan {{ $registrations->count() }}
            dari {{ $registrations->total() }} data pendaftaran.
        </p>

    </div>

</div>
@endsection
