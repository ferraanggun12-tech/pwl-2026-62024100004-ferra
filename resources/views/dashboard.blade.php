
@extends('layouts.app')

@push('styles')
<style>
    .dashboard-page {
        width: 100%;
        padding: 5px 0 25px;
    }

    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h2 {
        font-size: 27px;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 7px;
    }

    .dashboard-header p {
        font-size: 15px;
        color: #6c757d;
    }

    /* Statistik Dashboard */
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin: 20px 0 30px;
    }

    .stat-card {
        background: #fff;
        padding: 22px 20px;
        border-radius: 5px;
        border-left: 5px solid;
        box-shadow: 0 2px 6px rgba(0,0,0,.07);
        min-height: 125px;
    }

    .stat-title {
        font-size: 15px;
        font-weight: 600;
        color: #555;
        margin-bottom: 10px;
    }

    .stat-number {
        font-size: 29px;
        font-weight: bold;
        color: #343a40;
    }

    .stat-description {
        font-size: 12px;
        color: #6c757d;
        margin-top: 8px;
        margin-bottom: 0;
    }

    .stat-blue {
        border-left-color: #007bff;
    }

    .stat-green {
        border-left-color: #28a745;
    }

    .stat-cyan {
        border-left-color: #17a2b8;
    }

    .stat-yellow {
        border-left-color: #ffc107;
    }

    /* Tabel Pendaftaran */
    .dashboard-table-card {
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 2px 6px rgba(0,0,0,.07);
        overflow: hidden;
    }

    .dashboard-table-header {
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .dashboard-table-header h3 {
        font-size: 19px;
        font-weight: bold;
        color: #343a40;
        margin-bottom: 5px;
    }

    .dashboard-table-header p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    .dashboard-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        margin: 0;
    }

    .dashboard-table th {
        background: #f8f9fa;
        color: #343a40;
        padding: 14px 15px;
        text-align: left;
        border-bottom: 2px solid #dee2e6;
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 14px 15px;
        color: #495057;
        border-bottom: 1px solid #dee2e6;
    }

    .dashboard-table tbody tr:hover {
        background: #f8f9fa;
    }

    /* Status Pendaftaran */
    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }

    .status-waiting {
        background: #fff3cd;
        color: #856404;
    }

    .status-examined {
        background: #cce5ff;
        color: #004085;
    }

    .status-finished {
        background: #d4edda;
        color: #155724;
    }

    /* Data Kosong */
    .empty-data {
        text-align: center;
        padding: 25px !important;
        color: #6c757d;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-page">

    {{-- Header Dashboard --}}
    <div class="dashboard-header">

        <h2>Dashboard Klinik</h2>

        <p>
            Ringkasan informasi dan aktivitas klinik hari ini.
        </p>

    </div>

    {{-- Statistik Dashboard --}}
    <div class="dashboard-stats">

        {{-- Total Pasien --}}
        <div class="stat-card stat-blue">

            <div class="stat-title">
                Total Pasien
            </div>

            <div class="stat-number">
                {{ $totalPatients }}
            </div>

            <p class="stat-description">
                Mengetahui jumlah seluruh pasien yang terdaftar di klinik.
            </p>

        </div>

        {{-- Dokter Aktif --}}
        <div class="stat-card stat-green">

            <div class="stat-title">
                Dokter Aktif
            </div>

            <div class="stat-number">
                {{ $activeDoctors }}
            </div>

            <p class="stat-description">
                Mengetahui jumlah dokter yang berstatus aktif.
            </p>

        </div>

        {{-- Pendaftaran Hari Ini --}}
        <div class="stat-card stat-cyan">

            <div class="stat-title">
                Pendaftaran Hari Ini
            </div>

            <div class="stat-number">
                {{ $todayRegistrations }}
            </div>

            <p class="stat-description">
                Memantau jumlah pasien yang mendaftar pada hari ini.
            </p>

        </div>

        {{-- Waiting --}}
        <div class="stat-card stat-yellow">

            <div class="stat-title">
                Waiting
            </div>

            <div class="stat-number">
                {{ $waiting }}
            </div>

            <p class="stat-description">
                Mengetahui jumlah pasien yang masih menunggu pemeriksaan hari ini.
            </p>

        </div>

        {{-- Examined --}}
        <div class="stat-card stat-blue">

            <div class="stat-title">
                Examined
            </div>

            <div class="stat-number">
                {{ $inProgress }}
            </div>

            <p class="stat-description">
                Mengetahui jumlah pasien yang sedang menjalani pemeriksaan hari ini.
            </p>

        </div>

        {{-- Finished --}}
        <div class="stat-card stat-green">

            <div class="stat-title">
                Finished
            </div>

            <div class="stat-number">
                {{ $completed }}
            </div>

            <p class="stat-description">
                Mengetahui jumlah pemeriksaan yang telah selesai hari ini.
            </p>

        </div>

    </div>

    {{-- Tabel Lima Pendaftaran Terbaru --}}
    <div class="dashboard-table-card">

        <div class="dashboard-table-header">

            <h3>
                Lima Pendaftaran Terbaru
            </h3>

            <p>
                Menampilkan lima data pendaftaran pasien terbaru.
            </p>

        </div>

        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">

                <thead>
                    <tr>

                        <th>No.</th>

                        <th>No. Antrean</th>

                        <th>Nama Pasien</th>

                        <th>Dokter Tujuan</th>

                        <th>Tanggal Daftar</th>

                        <th>Status</th>

                    </tr>
                </thead>

                <tbody>

                    @forelse ($latestRegistrations as $index => $item)

                        <tr>

                            {{-- Nomor --}}
                            <td>
                                {{ $index + 1 }}
                            </td>

                            {{-- Nomor Antrean --}}
                            <td style="font-weight: bold;">
                                {{ $item->queue->queue_number ?? '-' }}
                            </td>

                            {{-- Nama Pasien --}}
                            <td>
                                {{ $item->patient->name ?? '-' }}
                            </td>

                            {{-- Dokter Tujuan --}}
                            <td>
                                {{ $item->doctor->name ?? '-' }}
                                (Poli: {{ $item->doctor->poli->name ?? '-' }})
                            </td>

                            {{-- Tanggal Pendaftaran --}}
                            <td style="white-space: nowrap;">
                                {{ $item->registration_date }}
                            </td>

                            {{-- Status --}}
                            <td>

                                @if ($item->status === 'waiting')

                                    <span class="status-badge status-waiting">
                                        Waiting
                                    </span>

                                @elseif ($item->status === 'in_progress')

                                    <span class="status-badge status-examined">
                                        Examined
                                    </span>

                                @elseif ($item->status === 'completed')

                                    <span class="status-badge status-finished">
                                        Finished
                                    </span>

                                @else

                                    {{ ucfirst($item->status) }}

                                @endif

                            </td>

                        </tr>

                    @empty

                        {{-- Pesan Jika Belum Ada Data --}}
                        <tr>

                            <td colspan="6" class="empty-data">

                                Belum ada data pendaftaran.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
