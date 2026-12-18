<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Absensi - {{ $period }}</title>
    <style>
        @page {
            margin: 14mm 12mm 18mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 8pt;
            color: #1e293b;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .head td {
            vertical-align: top;
        }

        .logo {
            width: 16mm;
            height: auto;
        }

        .brand {
            font-size: 14pt;
            font-weight: bold;
            color: #1e3a6e;
            margin: 0;
        }

        .sub {
            font-size: 8pt;
            color: #475569;
            margin: 1mm 0 0;
        }

        .addr {
            font-size: 7.5pt;
            color: #94a3b8;
            margin: 1mm 0 0;
        }

        .doc-badge {
            display: inline-block;
            background: #e2e8f0;
            color: #475569;
            font-size: 6.5pt;
            font-weight: bold;
            letter-spacing: .5pt;
            padding: 1mm 3mm;
            border-radius: 1mm;
        }

        .title {
            font-size: 14pt;
            font-weight: bold;
            color: #0f172a;
            margin: 2mm 0 0;
        }

        .period {
            font-size: 8pt;
            font-weight: bold;
            color: #334155;
            margin: 1mm 0 0;
        }

        .divider {
            border: 0;
            border-top: 0.6mm solid #1e3a6e;
            margin: 4mm 0;
        }

        .meta {
            background: #f8fafc;
            border: 0.3mm solid #e2e8f0;
            border-radius: 2mm;
            margin-bottom: 5mm;
        }

        .meta td {
            padding: 3mm 4mm;
            vertical-align: top;
            width: 25%;
        }

        .meta .lbl {
            font-size: 6.5pt;
            font-weight: bold;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .3pt;
        }

        .meta .val {
            font-size: 8pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 1mm;
        }

        .list th {
            background: #1e3a6e;
            color: #fff;
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: .3pt;
            text-align: left;
            padding: 3mm 2.5mm;
        }

        .list td {
            font-size: 7.5pt;
            padding: 3mm 2.5mm;
            border-bottom: 0.3mm solid #e2e8f0;
            vertical-align: middle;
            color: #475569;
        }

        .list tr:nth-child(even) td {
            background: #f8fafc;
        }

        .list .name {
            font-weight: bold;
            color: #0f172a;
        }

        .list .div {
            color: #1e293b;
        }

        .center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            font-size: 6.5pt;
            font-weight: bold;
            padding: 0.8mm 2.5mm;
            border-radius: 3mm;
            border: 0.3mm solid;
            white-space: nowrap;
        }

        .b-wait {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .b-ok {
            background: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .b-ack {
            background: #eef2ff;
            color: #4338ca;
            border-color: #c7d2fe;
        }

        .b-pend {
            background: #f1f5f9;
            color: #475569;
            border-color: #e2e8f0;
        }

        .footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -10mm;
            border-top: 0.3mm solid #e2e8f0;
            padding-top: 2mm;
            font-size: 7pt;
            color: #94a3b8;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <table class="head">
        <tr>
            <td style="width: 60%;">
                <table>
                    <tr>
                        <td style="width: 20mm;">
                            <img src="{{ public_path('BEMP.png') }}" class="logo" alt="Logo">
                        </td>
                        <td>
                            <p class="brand">Bali Exotic Marine Park</p>
                            <p class="sub">Human Resources &amp; Operations Department</p>
                            Jalan Bali Exotik No. 8, Pedungan Denpasar City, Bali – 80222 | Telp: (0361) 723-999
                        </td>
                    </tr>
                </table>
            </td>
            <td style="text-align: right;">
                <span class="doc-badge">OFFICIAL DOCUMENT</span>
                <p class="title">LAPORAN ABSENSI</p>
                <p class="period">Periode: {{ $period }}</p>
            </td>
        </tr>
    </table>

    <hr class="divider">

    {{-- Meta info --}}
    <table class="meta">
        <tr>
            <td>
                <div class="lbl">Bulan &amp; Tahun</div>
                <div class="val">{{ $period }}</div>
            </td>
            <td>
                <div class="lbl">Tanggal Cetak</div>
                <div class="val">{{ $tanggal }} WITA</div>
            </td>
            <td>
                <div class="lbl">Nama Petugas</div>
                <div class="val">{{ $name ?? '-' }}</div>
            </td>
            <td>
                <div class="lbl">Jabatan Petugas</div>
                <div class="val">{{ $position ?? '-' }}</div>
            </td>
        </tr>
    </table>

    {{-- Table --}}
    <table class="list">
        <thead>
            <tr>
                <th class="center" style="width: 5%;">No</th>
                <th style="width: 15%;">Division</th>
                <th style="width: 13%;">Position</th>
                <th style="width: 13%;">Name</th>
                <th style="width: 9%;">Date</th>
                <th style="width: 9%;">Reason</th>
                <th style="width: 12%;">Additional</th>
                <th class="center" style="width: 12%;">Status Approval</th>
                <th class="center" style="width: 12%;">Status Acknowledged</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($absences as $absence)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="div">{{ $absence['division'] ?? '-' }}</td>
                    <td>{{ $absence['position'] ?? '-' }}</td>
                    <td class="name">{{ $absence['name'] ?? 'Unknown employee' }}</td>
                    <td>{{ !empty($absence['date']) ? \Carbon\Carbon::parse($absence['date'])->locale('id')->translatedFormat('d M Y') : '-' }}
                    </td>
                    <td>{{ $absence['reason'] ?? '-' }}</td>
                    <td>{{ $absence['additional'] ?? '-' }}</td>
                    <td class="center">
                        <span
                            class="badge {{ ($absence['approve'] ?? '') === 'Approved' ? 'b-ok' : 'b-wait' }}">{{ $absence['approve'] ?? 'Waiting Approval' }}</span>
                    </td>
                    <td class="center">
                        <span
                            class="badge {{ ($absence['acknowledged'] ?? '') === 'Acknowledged' ? 'b-ack' : 'b-pend' }}">{{ $absence['acknowledged'] ?? 'Waiting Acknowledgement' }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center" style="padding: 8mm;">Tidak ada data absensi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Dokumen ini dicetak secara otomatis oleh sistem ERP Bali Exotic Marine Park.<br>
    </div>
</body>

</html>
