<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Operasional Logistik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .kop-surat {
            border-bottom: 3px solid #212529;
            padding-bottom: 10px;
            margin-bottom: 3px;
        }

        .kop-surat-divider {
            border-bottom: 1px solid #212529;
            margin-bottom: 16px;
        }

        .report-table {
            border: 1.5px solid #212529 !important;
            border-collapse: collapse !important;
            width: 100%;
        }

        .report-table th,
        .report-table td {
            border: 1.5px solid #212529 !important;
            vertical-align: middle;
        }

        .report-table thead th {
            border-bottom: 2px solid #212529 !important;
            background-color: #e9ecef !important;
            color: #000 !important;
            font-weight: 700;
        }

        .signature-block {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .footer-divider-thin {
            border-top: 1px solid #212529;
            margin-top: 20px;
            margin-bottom: 3px;
        }

        .footer-divider-thick {
            border-top: 3px solid #212529;
        }

        /* Pengaturan khusus tampilan cetak / PDF */
        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm 12mm;
            }

            .no-print {
                display: none !important;
            }

            body {
                background-color: white !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .container-fluid,
            .card-body {
                padding: 0 !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            .report-table {
                font-size: 11px !important;
            }

            .report-table th,
            .report-table td {
                padding: 5px 6px !important;
            }

            .report-table tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body class="bg-light p-4">
    <div class="container-fluid">

        {{-- ===== FILTER PENCARIAN (Disembunyikan saat dicetak) ===== --}}
        <div class="no-print mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold m-0 text-dark">Filter Pencarian Laporan</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('report.print') }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Dari Tanggal</label>
                                <input type="date" class="form-control" name="start_date"
                                    value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">Sampai Tanggal</label>
                                <input type="date" class="form-control" name="end_date"
                                    value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100 fw-semibold">Tampilkan Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== AREA DOKUMEN LAPORAN ===== --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                {{-- Kop Surat Perusahaan --}}
                <div class="kop-surat d-flex align-items-center justify-content-between gap-3">
                    <div style="width: 110px; flex-shrink: 0;">
                        <img src="{{ asset('images/logomikuni.jpeg') }}" alt="Logo PT Mikuni Indonesia"
                            style="width: 100%; height: auto; object-fit: contain;">
                    </div>
                    <div class="text-center flex-grow-1">
                        <h3 class="fw-bold mb-1 text-uppercase text-dark" style="letter-spacing: 0.5px;">PT Mikuni Indonesia</h3>
                        <div class="small text-dark">
                            Kawasan Industri MM2100, Jl. Irian Blok QQ No. 1, Jatiwangi, Cikarang Barat, Kabupaten Bekasi, Jawa Barat 17520
                        </div>
                        <div class="small text-muted">
                            Telp. (021) 89983382
                        </div>
                    </div>
                    <div style="width: 110px; flex-shrink: 0;" aria-hidden="true"></div>
                </div>
                <div class="kop-surat-divider"></div>

                {{-- Header Laporan --}}
                <h5 class="fw-bold mt-3 mb-3 text-dark text-uppercase text-center">
                    Laporan Rekapitulasi Tugas Operasional Logistik
                </h5>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="small text-muted">
                        Dicetak oleh: {{ $user->username }} ({{ strtoupper($user->role) }}) |
                        Tanggal Cetak: {{ date('d-m-Y H:i') }}
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        {{-- Keterangan Rentang Waktu --}}
                        @if(request('start_date') && request('end_date'))
                            <span class="badge bg-light text-dark border border-dark">
                                Periode: {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }} s/d
                                {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}
                            </span>
                        @elseif(request('start_date'))
                            <span class="badge bg-light text-dark border border-dark">
                                Periode: Mulai {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }}
                            </span>
                        @elseif(request('end_date'))
                            <span class="badge bg-light text-dark border border-dark">
                                Periode: Sampai {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="badge bg-light text-dark border border-dark">Periode: Semua Waktu</span>
                        @endif

                        <div class="no-print">
                            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm fw-semibold">
                                Cetak Laporan
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Tabel Data --}}
                @if ($tasks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0 report-table">
                            <thead>
                                <tr>
                                    <th style="width: 4%" class="text-center">No</th>
                                    <th style="width: 10%" class="text-nowrap">No. Tugas</th>
                                    <th style="width: 28%">Rincian Tugas</th>
                                    <th style="width: 9%" class="text-nowrap">Tgl Tugas</th>
                                    <th style="width: 9%" class="text-nowrap">Tgl Mulai</th>
                                    <th style="width: 9%" class="text-nowrap">Tgl Selesai</th>
                                    <th style="width: 8%">Operator</th>
                                    <th style="width: 9%">Status</th>
                                    <th style="width: 14%">Laporan / Kendala</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tasks as $index => $t)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="fw-bold text-primary text-nowrap">{{ $t->task_code }}</td>
                                        <td>
                                            <strong>{{ $t->title }}</strong><br>
                                            <span class="small text-muted">{{ $t->description }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($t->task_date)->format('d-m-Y') }}</td>
                                        <td class="text-nowrap">
                                            {{ $t->started_at ? $t->started_at->format('d-m-Y') : 'Belum dimulai' }}
                                        </td>
                                        <td class="text-nowrap">
                                            {{ ($t->status === 'approved' && $t->completed_at) ? $t->completed_at->format('d-m-Y') : 'Belum selesai' }}
                                        </td>
                                        <td>{{ $t->operator->username ?? '-' }}</td>
                                        <td class="text-nowrap">
                                            @php
                                                $statusLabels = [
                                                    'pending' => 'Menunggu',
                                                    'in_progress' => 'Dikerjakan',
                                                    'waiting_approval' => 'Menunggu Review',
                                                    'approved' => 'Selesai',
                                                    'need_revision' => 'Revisi',
                                                ];
                                                $label = $statusLabels[$t->status] ?? strtoupper($t->status);
                                            @endphp
                                            {{ $label }}
                                        </td>
                                        <td>
                                            <span class="small d-block">{{ $t->operator_report ?? 'Tidak ada' }}</span>
                                            @if ($t->issue_note)
                                                <span class="small text-danger fw-semibold mt-1 d-block">Kendala:
                                                    {{ $t->issue_note }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3 text-muted small">
                        Total Penugasan: <strong>{{ $tasks->count() }}</strong>
                    </div>

                    {{-- Blok Tanda Tangan Leader --}}
                    @php
                        $bulanIndo = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                        ];
                        $now = \Carbon\Carbon::now();
                        $tanggalCetakIndo = $now->format('d') . ' ' . $bulanIndo[(int) $now->format('n')] . ' ' . $now->format('Y');
                    @endphp
                    <div class="signature-block mt-4 pt-2">
                        <div class="d-flex justify-content-end">
                            <div class="text-center small text-dark" style="min-width: 240px;">
                                <div>Bekasi, {{ $tanggalCetakIndo }}</div>
                                <div class="fw-semibold">Leader Departemen Logistik</div>
                                <div style="height: 68px;"></div>
                                <div class="fw-bold text-decoration-underline">(Darmadi)</div>
                            </div>
                        </div>
                        <div class="footer-divider-thin"></div>
                        <div class="footer-divider-thick"></div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <h6 class="text-muted fw-bold">Tidak ada data ditemukan</h6>
                        <span class="small text-muted">Silakan sesuaikan rentang tanggal pada filter pencarian.</span>
                    </div>
                    <div class="footer-divider-thin"></div>
                    <div class="footer-divider-thick"></div>
                @endif
            </div>
        </div>
    </div>
</body>

</html>