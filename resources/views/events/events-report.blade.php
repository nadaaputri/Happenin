<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Event</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #222;
            margin: 0;
            padding: 24px;
        }

        .page-header {
            margin-bottom: 16px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
        }

        .page-header p {
            font-size: 13px;
            margin: 4px 0 0;
            color: #555;
        }

        .table-container {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead th {
            background: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #ccc;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb; 
        }

        tbody td {
            padding: 12px;
            vertical-align: top;
        }


        .col-image {
            width: 90px;
        }

        .col-image img {
            width: 70px;
            height: auto;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .col-title {
            width: 240px;
            font-weight: 600;
        }

        .col-desc {
            max-width: 420px;
            color: #444;
            line-height: 1.4;

            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .col-center {
            text-align: center;
            white-space: nowrap;
        }

        .col-location {
            max-width: 220px;
        }
    </style>
</head>

<body>

    <div class="page-header">
        <h1>Daftar Event</h1>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td class="col-image">
                            @if($event->gambar)
                                <img src="{{ public_path('img/' . $event->gambar) }}" style="width:70px;">
                            @else
                                <span style="color:#9ca3af;">No Image</span>
                            @endif
                        </td>

                        <td class="col-title">
                            {{ $event->judul }}
                        </td>

                        <td class="col-desc">
                            {{ $event->deskripsi }}
                        </td>

                        <td class="col-center">
                            {{ $event->category->nama }}
                        </td>

                        <td class="col-center">
                            {{ $event->tanggal_event }}
                        </td>

                        <td class="col-location">
                            {{ $event->lokasi }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:16px; color:#666;">
                            Tidak ada data event
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>

</html>