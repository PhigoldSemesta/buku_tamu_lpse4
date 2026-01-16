<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kunjungan Tamu</title>
    <style>
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 11px; 
            color: #333; 
            line-height: 1.5;
        }
        /* Kop Surat - GARIS HITAM SUDAH DIHAPUS */
        .kop-surat {
            width: 100%;
            margin-bottom: 20px;
            padding-bottom: 5px;
        }
        .kop-surat img {
            width: 100%;
            height: auto;
        }
        
        /* Tabel Data */
        table.data-tamu { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        table.data-tamu th { 
            background-color: #059669; 
            color: white; 
            padding: 8px; 
            text-transform: uppercase; 
            border: 1px solid #047857;
        }
        table.data-tamu td { 
            border: 1px solid #e2e8f0; 
            padding: 8px; 
            vertical-align: top;
        }
        .text-center { text-align: center; }
        
        /* Area Tanda Tangan (Sisi Kanan, Teks Rata Kiri) */
        .ttd-container {
            margin-top: 40px;
            width: 100%;
        }
        .ttd-wrapper {
            float: right;
            width: 300px;
            position: relative; 
            text-align: left; /* Teks tetap rata kiri */
        }
        .ttd-jabatan {
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        /* Container TTE agar Menimpa Area Kosong */
        .container-tte {
            position: relative;
            height: 80px; /* Ruang antara jabatan dan nama */
        }
        .tanda-tangan-img {
            position: absolute;
            width: 180px; /* Ukuran tanda tangan */
            top: 0px; 
            left: -20px; /* Geser sedikit agar menimpa teks secara alami */
            z-index: 10;
        }

        .nama-pejabat {
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0;
        }
        .info-nip {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <img src="{{ public_path('images/kop_surat_lpse_karawang.png') }}">
    </div>

    <div style="text-align: center; margin-bottom: 15px;">
        <h3 style="margin: 0; text-transform: uppercase;">Laporan Kunjungan Tamu</h3>
        <p style="font-size: 12px; margin: 0;">
            Periode: <strong>{{ \Carbon\Carbon::parse($tgl_mulai)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($tgl_selesai)->format('d M Y') }}</strong>
        </p>
    </div>

    <table class="data-tamu">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Nama Tamu</th>
                <th width="20%">Instansi</th>
                <th width="25%">Keperluan</th>
                <th width="15%">Bertemu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataTamu as $index => $tamu)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $tamu->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $tamu->nama }}</td>
                <td>{{ $tamu->instansi }}</td>
                <td>{{ $tamu->Keperluan }}</td>
                <td>{{ $tamu->Bertemu }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">Tidak ada data kunjungan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd-container">
        <div class="ttd-wrapper">
            <p style="margin-bottom: 5px;">Karawang, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="ttd-jabatan">
                Kepala Bagian Pengadaan Barang dan Jasa<br>
                Setda Kabupaten Karawang
            </p>

            <div class="container-tte">
                <img src="{{ public_path('images/tanda_tangan_digital_farid19232083.png') }}" class="tanda-tangan-img">
            </div>

            <p class="nama-pejabat">WAHYU E. PRASETYO, ST., MM</p>
            <p class="info-nip">
                Pembina Tk.1<br>
                NIP. 19820315 200604 1 006
            </p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>