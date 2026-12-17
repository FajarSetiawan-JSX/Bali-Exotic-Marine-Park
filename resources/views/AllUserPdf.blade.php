<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Lembar Data All Karyawan</title>
        <style>
            @page {
                size: a4 landscape;
                margin: 8mm 10mm 12mm;
            }

            body {
                margin: 0;
                font-family: Helvetica, Arial, sans-serif;
                font-size: 6.5pt;
                color: #1e293b;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            .mono {
                font-family: Courier, monospace;
            }

            .muted {
                color: #64748b;
            }

            .b {
                font-weight: bold;
            }

            .head td {
                vertical-align: top;
                padding-bottom: 6pt;
                border-bottom: 1.5pt solid #1e3a8a;
            }

            .title {
                margin-top: 8pt;
                background: #f1f5f9;
                border-left: 3pt solid #1e3a8a;
            }

            .title td {
                padding: 6pt 8pt;
            }

            .sec {
                margin-top: 10pt;
                font-size: 8pt;
                font-weight: bold;
                color: #1e3a8a;
            }

            .grid {
                margin-top: 4pt;
                border: 0.5pt solid #cbd5e1;
            }

            .grid th {
                background: #1e3a8a;
                color: #fff;
                font-size: 5.5pt;
                text-align: left;
                padding: 5pt;
                border-right: 0.5pt solid #3b5bb5;
            }

            .grid td {
                padding: 5pt;
                vertical-align: top;
                border-bottom: 0.5pt solid #e2e8f0;
                border-right: 0.5pt solid #e2e8f0;
                line-height: 1.5;
            }

            .grid tr {
                page-break-inside: avoid;
            }

            .nm {
                font-size: 7.5pt;
                font-weight: bold;
            }

            .kontrak {
                background: #eef2ff;
                border-right: 0 !important;
            }

            .kn {
                font-size: 6.5pt;
                font-weight: bold;
                color: #1e3a8a;
            }

            .badge {
                float: right;
                background: #dcfce7;
                color: #15803d;
                font-size: 5pt;
                font-weight: bold;
                padding: 1pt 4pt;
                border-radius: 3pt;
            }

            .foot {
                position: fixed;
                bottom: -6mm;
                left: 0;
                right: 0;
                border-top: 0.5pt solid #cbd5e1;
                padding-top: 3pt;
                font-size: 5.5pt;
                color: #94a3b8;
            }

            .pg:after {
                content: "Halaman " counter(page) " dari " counter(pages);
            }
        </style>
    </head>

    <body>
        <div class="foot">
            <table>
                <tr>
                    <td>BEMP-ERP-SISTEM &bull; DOC: HR-USR/2026 &bull; Dokumen rahasia, hanya untuk keperluan internal
                        perusahaan.</td>
                    <td align="right">Dicetak: {{ $tanggal }} | <span class="pg"></span></td>
                </tr>
            </table>
        </div>

        {{-- HEADER --}}
        <table class="head">
            <tr>
                <td width="40"><img src="{{ public_path('BEMP.png') }}" style="width:30pt; height:30pt;"></td>
                <td style="padding-left:6pt;">
                    <div class="b" style="font-size:12pt; color:#1e3a8a;">BALI EXOTIC MARINE PARK</div>
                    <div class="muted" style="font-size:5.5pt; letter-spacing:1pt; margin-top:2pt;">LIFE WITH EXOTIC</div>
                    <div class="muted" style="font-size:5.5pt; margin-top:2pt;">Jalan Bali Exotik No. 8, Pedungan Denpasar
                        City, Bali – 80222 | Telp: (0361) 723-999</div>
                </td>
                <td width="130" align="right">
                    <div style="font-size:5.5pt; color:#94a3b8; letter-spacing:1pt;">FORM HRD SISTEM</div>
                    <div class="b mono" style="font-size:7pt; color:#1e3a8a;">BEMP-ERP-SISTEM</div>
                </td>
            </tr>
        </table>

        {{-- JUDUL --}}
        <table class="title">
            <tr>
                <td>
                    <div class="b" style="font-size:10pt; color:#0f172a;">LEMBAR DATA ALL KARYAWAN &amp; KONTRAK AKTIF
                        SAAT INI</div>
                    <div class="muted" style="font-size:5.5pt; margin-top:2pt;">Employee Master Record &amp; Active
                        Contract Summary (Landscape Format)</div>
                </td>
                <td align="right" valign="bottom" style="font-size:5.5pt; color:#475569;">
                    Tanggal Cetak: <b>{{ $tanggal }}</b> &nbsp;|&nbsp; Dicetak Oleh: <b>{{ $by }}</b>
                </td>
            </tr>
        </table>

        {{-- SECTION --}}
        <table class="sec">
            <tr>
                <td>1. REKAPITULASI DATA SELURUH KARYAWAN &amp; 1 KONTRAK AKTIF TERKINI</td>
                <td align="right" style="font-size:5.5pt; color:#1e293b;">TOTAL: {{ $total }} KARYAWAN</td>
            </tr>
        </table>
        <div class="muted" style="font-size:5.5pt; font-style:italic; margin-top:1pt;">
            Seluruh data pokok user aktif beserta 1 kontrak kerja yang sedang berjalan saat ini (nama kontrak, tanggal
            mulai, tanggal berakhir, dan durasi).
        </div>

        {{-- TABEL --}}
        <table class="grid">
            <thead>
                <tr>
                    <th width="3%" align="center">NO</th>
                    <th width="20%">IDENTITAS KARYAWAN</th>
                    <th width="15%">DIVISI &amp; JABATAN</th>
                    <th width="22%">KONTAK &amp; DOMISILI</th>
                    <th width="16%">BPJS &amp; REKENING</th>
                    <th width="24%">KONTRAK AKTIF SAAT INI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td align="center">{{ $index + 1 }}</td>
                        <td>
                            <div class="nm">{{ $user['name'] }}</div>
                            <div class="mono b" style="font-size:6pt;">NIK: {{ $user['nik'] }}</div>
                            <div class="muted" style="font-size:5.5pt;">TTL: {{ $user['ttl'] }} | JK: {{ $user['jk'] }} | Agama: {{ $user['religion'] }}</div>
                        </td>
                        <td>
                            <div class="b">{{ $user['division'] }}</div>
                            <div class="muted">Jabatan: {{ $user['position'] }}</div>
                            <div class="muted">Status TK: {{ $user['status'] }}</div>
                        </td>
                        <td class="muted">
                            <div class="b mono" style="color:#1e293b;">HP/WA: {{ $user['phone'] }}</div>
                            <div>Email: {{ $user['email'] }}</div>
                            <div>Darurat: {{ $user['emergency'] }}</div>
                            <div>Domisili: {{ $user['address'] }}</div>
                        </td>
                        <td class="muted">
                            <div>BPJS TK: {{ $user['bpjsker'] }}</div>
                            <div>BPJS Kes: {{ $user['bpjskes'] }}</div>
                            <div>Rekening: {{ $user['bank'] }}</div>
                        </td>
                        <td class="kontrak">
                            <div class="kn">{{ $user['contract_name'] }}</div>
                            <div class="mono b" style="margin-top:2pt;">Start: {{ $user['contract_in'] }} | End: {{ $user['contract_exp'] }}</div>
                            <div class="muted" style="margin-top:2pt;"><span class="badge">{{ $user['contract_status'] }}</span>Durasi: {{ $user['contract_duration'] }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" align="center">Tidak ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
</html>
