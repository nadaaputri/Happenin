<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Events - E-EVENT</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 40px;
            color: #333;
            background-color: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #4F46E5;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #4F46E5;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .meta-info {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            background-color: #F3F4F6;
            padding: 15px 20px;
            border-radius: 8px;
        }

        .meta-info div {
            flex: 1;
        }

        .meta-info strong {
            color: #4F46E5;
            font-size: 16px;
        }

        .meta-info p {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #4F46E5;
            color: white;
        }

        th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid #E5E7EB;
        }

        tbody tr:nth-child(even) {
            background-color: #F9FAFB;
        }

        tbody tr:hover {
            background-color: #F3F4F6;
        }

        td {
            padding: 12px;
            font-size: 13px;
        }

        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            background-color: #EEF2FF;
            color: #4F46E5;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #E5E7EB;
            padding-top: 20px;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        @media print {
            body {
                padding: 20px;
            }

            .header {
                margin-bottom: 20px;
                padding-bottom: 10px;
            }

            tbody tr:hover {
                background-color: transparent;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>E-EVENT</h1>
        <p>Laporan Daftar Events</p>
    </div>

    <div class="meta-info">
        <div>
            <strong>Total Events</strong>
            <p>{{ $events->count() }} Events</p>
        </div>
        <div>
            <strong>Tanggal Cetak</strong>
            <p>{{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB</p>
        </div>
        <div>
            <strong>Dicetak Oleh</strong>
            <p>{{ Auth::user()->nama ?? 'Admin' }}</p>
        </div>
    </div>

    @if($events->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 25%">Judul Event</th>
                    <th style="width: 15%">Tanggal</th>
                    <th style="width: 25%">Lokasi</th>
                    <th style="width: 15%">Kategori</th>
                    <th style="width: 15%">Penyelenggara</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $index => $event)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $event->judul }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y') }}</td>
                        <td>{{ $event->lokasi }}</td>
                        <td>
                            <span class="category-badge">
                                {{ $event->category->nama ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td>{{ $event->user->nama ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            Tidak ada data event yang tersedia
        </div>
    @endif

    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh sistem E-EVENT</p>
        <p>&copy; {{ date('Y') }} E-EVENT. All rights reserved.</p>
    </div>


</body>
</html>
