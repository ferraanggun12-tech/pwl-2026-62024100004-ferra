
@extends('layouts.app')

@section('content')

<div style="padding: 20px;">

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">

        <h2 style="margin: 0; font-weight: bold;">
            Laporan Pendaftaran
        </h2>

    </div>

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Filter Periode --}}
    <form method="GET"
        action="{{ route('laporan.pendaftaran') }}"
        style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: end;">

        {{-- Tanggal Awal --}}
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold; font-size: 14px;">
                Tanggal Awal
            </label>

            <input type="date"
                name="start_date"
                value="{{ request('start_date') }}"
                style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
        </div>

        {{-- Tanggal Akhir --}}
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold; font-size: 14px;">
                Tanggal Akhir
            </label>

            <input type="date"
                name="end_date"
                value="{{ request('end_date') }}"
                style="padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
        </div>

        {{-- Tombol Filter --}}
        <button type="submit"
            style="background-color: #28a745; color: white; border: none; padding: 9px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Filter
        </button>

        {{-- Reset --}}
        <a href="{{ route('laporan.pendaftaran') }}"
            style="background-color: #6c757d; color: white; padding: 9px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">
            Reset
        </a>

    </form>

    {{-- Ringkasan Laporan --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 20px;">

        {{-- Total Pendaftaran --}}
        <div style="background: white; padding: 18px; border-radius: 5px; border: 1px solid #dee2e6;">
            <h5 style="color: #6c757d; margin-bottom: 10px;">
                Total Pendaftaran
            </h5>

            <h3 style="font-weight: bold; margin: 0;">
                {{ $total }}
            </h3>
        </div>

        {{-- Waiting --}}
        <div style="background: white; padding: 18px; border-radius: 5px; border: 1px solid #dee2e6;">
            <h5 style="color: #6c757d; margin-bottom: 10px;">
                Waiting
            </h5>

            <h3 style="font-weight: bold; color: #856404; margin: 0;">
                {{ $waiting }}
            </h3>
        </div>

        {{-- Examined --}}
        <div style="background: white; padding: 18px; border-radius: 5px; border: 1px solid #dee2e6;">
            <h5 style="color: #6c757d; margin-bottom: 10px;">
                Examined
            </h5>

            <h3 style="font-weight: bold; color: #007bff; margin: 0;">
                {{ $inProgress }}
            </h3>
        </div>

        {{-- Finished --}}
        <div style="background: white; padding: 18px; border-radius: 5px; border: 1px solid #dee2e6;">
            <h5 style="color: #6c757d; margin-bottom: 10px;">
                Finished
            </h5>

            <h3 style="font-weight: bold; color: #28a745; margin: 0;">
                {{ $completed }}
            </h3>
        </div>

    </div>

    {{-- Tabel Laporan Pendaftaran --}}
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

                </tr>
            </thead>

            <tbody>

                @forelse ($registrations as $index => $item)

                    <tr style="border-bottom: 1px solid #dee2e6;">

                        {{-- Nomor --}}
                        <td style="padding: 12px;">
                            {{ $index + 1 }}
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
                        <td style="padding: 12px; white-space: nowrap;">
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

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            style="text-align: center; padding: 30px; color: #6c757d; font-style: italic;">

                            Tidak ada data pendaftaran pada periode ini.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Informasi Total Data --}}
    <div style="margin-top: 20px;">

        <p style="font-size: 14px; color: #6c757d; margin-top: 5px;">

            Menampilkan {{ $registrations->count() }}
            data pendaftaran.

            Total data laporan:
            <strong>{{ $total }}</strong>.

        </p>

    </div>

</div>

@endsection
