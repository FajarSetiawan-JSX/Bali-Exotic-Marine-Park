<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal Kerja Karyawan</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 8mm 10mm;
        }

        body {
            margin: 0;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 7pt;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .muted {
            color: #64748b;
        }

        .bold {
            font-weight: bold;
        }

        .header td {
            vertical-align: top;
            padding-bottom: 6pt;
            border-bottom: 1.5pt solid #1e3a8a;
        }

        .company-name {
            font-size: 12pt;
            color: #1e3a8a;
        }

        .title {
            margin-top: 8pt;
            background: #f1f5f9;
            border-left: 3pt solid #1e3a8a;
        }

        .title td {
            padding: 6pt 8pt;
        }

        .schedule {
            margin-top: 10pt;
            border: 0.5pt solid #cbd5e1;
        }

        .schedule th {
            padding: 5pt;
            color: #fff;
            background: #1e3a8a;
            font-size: 6pt;
            text-align: left;
            border-right: 0.5pt solid #3b5bb5;
        }

        .schedule td {
            padding: 5pt;
            border-right: 0.5pt solid #e2e8f0;
            border-bottom: 0.5pt solid #e2e8f0;
            line-height: 1.4;
            vertical-align: middle;
        }

        .schedule tr {
            page-break-inside: avoid;
        }

        .date-start td {
            border-top: 1pt solid #1e3a8a;
        }

        .number {
            text-align: center;
        }

        .employee-name {
            font-weight: bold;
            color: #0f172a;
        }
    </style>
</head>

<body>
    <table class="header">
        <tr>
            <td width="40">
                <img src="{{ public_path('BEMP.png') }}" alt="Logo Bali Exotic Marine Park"
                    style="width:30pt; height:30pt;">
            </td>
            <td style="padding-left:6pt;">
                <div class="bold company-name">BALI EXOTIC MARINE PARK</div>
                <div class="muted" style="font-size:5.5pt; letter-spacing:1pt; margin-top:2pt;">LIFE WITH EXOTIC</div>
                <div class="muted" style="font-size:5.5pt; margin-top:2pt;">
                    Jalan Bali Exotik No. 8, Pedungan Denpasar City, Bali – 80222 | Telp: (0361) 723-999
                </div>
            </td>
            <td width="130" align="right">
                <div class="muted" style="font-size:5.5pt; letter-spacing:1pt;">FORM HRD SISTEM</div>
                <div class="bold" style="font-size:7pt; color:#1e3a8a; font-family:Courier, monospace;">
                    BEMP-ERP-SISTEM
                </div>
            </td>
        </tr>
    </table>

    <table class="title">
        <tr>
            <td>
                <div class="bold" style="font-size:10pt; color:#0f172a;">EFFECTIVE SCHEDULE</div>
                <div class="muted" style="font-size:5.5pt; margin-top:2pt;">
                    Laporan ini merupakan jadwal yang telah disetujui dan berlaku untuk periode yang ditentukan.
                </div>
            </td>
            <td align="right" valign="bottom" style="font-size:5.5pt; color:#475569;">
                PERIODE LAPORAN: &nbsp;<b>{{ $periode }}</b><br>
                Tanggal Cetak: <b>{{ $tanggal }}</b> &nbsp;|&nbsp; Dicetak Oleh: <b>{{ $by }}</b>
            </td>
        </tr>
    </table>

    <table class="schedule">
        <thead>
            <tr>
                <th width="5%" class="number">NO</th>
                <th width="12%">TANGGAL</th>
                <th width="17%">JAM KERJA</th>
                <th width="24%">NAMA</th>
                <th width="25%">JABATAN</th>
                <th width="17%">DIVISI</th>
            </tr>
        </thead>
        <tbody>
            @php($number = 0)
            @forelse ($result as $day)
                @if ($day['schedules']->isEmpty())
                    @php($number++)
                    <tr class="date-start">
                        <td class="number">{{ $number }}</td>
                        <td>{{ $day['date'] }}</td>
                        <td colspan="4" class="muted">Tidak ada jadwal.</td>
                    </tr>
                @else
                    @foreach ($day['schedules'] as $scheduleIndex => $schedule)
                        @php($number++)
                        <tr class="{{ $scheduleIndex === 0 ? 'date-start' : '' }}">
                            <td class="number">{{ $number }}</td>
                            <td>{{ $scheduleIndex === 0 ? $day['date'] : '' }}</td>
                            <td>{{ $schedule['work'] }}</td>
                            <td class="employee-name">{{ $schedule['name'] }}</td>
                            <td>{{ $schedule['position'] }}</td>
                            <td>{{ $schedule['division'] }}</td>
                        </tr>
                    @endforeach
                @endif
            @empty
                <tr>
                    <td colspan="6" align="center" class="muted">Tidak ada jadwal untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>