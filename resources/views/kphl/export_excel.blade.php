<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!--[if gte mso 9]>
    <xml>
        {!! '<' . 'x:ExcelWorkbook>' !!}
            {!! '<' . 'x:ExcelWorksheets>' !!}
                {!! '<' . 'x:ExcelWorksheet>' !!}
                    {!! '<' . 'x:Name>Laporan Realisasi<' . '/x:Name>' !!}
                    {!! '<' . 'x:WorksheetOptions>' !!}
                        {!! '<' . 'x:DisplayGridlines/>' !!}
                    {!! '<' . '/x:WorksheetOptions>' !!}
                {!! '<' . '/x:ExcelWorksheet>' !!}
            {!! '<' . '/x:ExcelWorksheets>' !!}
        {!! '<' . '/x:ExcelWorkbook>' !!}
    </xml>
    <![endif]-->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #000000;
        }
        .data-table {
            border-collapse: collapse;
            font-family: 'Arial', sans-serif;
            font-size: 10pt;
            width: 100%;
        }
        .data-table th {
            border: 0.5pt solid #000000;
            background-color: #e6edd9;
            color: #1a3636;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            height: 32px;
            padding: 5px;
        }
        .data-table td {
            border: 0.5pt solid #000000;
            vertical-align: middle;
            height: 25px;
            padding: 5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    @php
        $isRekap = $meta['is_rekapitulasi'] ?? false;
        $totalCols = 15;
        $centerSpan = $totalCols - 2;
    @endphp

    <!-- KOP HEADER WITH LOGO SUMBAR -->
    <table border="0" style="border-collapse: collapse; border: none; width: 100%;">
        <tr>
            <!-- Left Logo Column (Cols 1-2) -->
            <td colspan="2" rowspan="4" style="border: none; text-align: center; vertical-align: middle; padding: 5px;">
                @if(!empty($meta['logo_base64']))
                    <img src="{{ $meta['logo_base64'] }}" height="75" width="60" alt="Logo Sumbar" />
                @elseif(!empty($meta['logo_url']))
                    <img src="{{ $meta['logo_url'] }}" height="75" width="60" alt="Logo Sumbar" />
                @endif
            </td>
            <!-- Center Kop Text Column -->
            <td colspan="{{ $centerSpan }}" style="border: none; font-family: 'Arial', sans-serif; font-size: 13pt; font-weight: bold; text-align: center; height: 25px; vertical-align: middle;">
                PEMERINTAH PROVINSI SUMATERA BARAT
            </td>
        </tr>
        <tr>
            <td colspan="{{ $centerSpan }}" style="border: none; font-family: 'Arial', sans-serif; font-size: 14pt; font-weight: bold; text-align: center; height: 26px; vertical-align: middle;">
                DINAS KEHUTANAN
            </td>
        </tr>
        <tr>
            <td colspan="{{ $centerSpan }}" style="border: none; font-family: 'Arial', sans-serif; font-size: 12pt; font-weight: bold; text-align: center; height: 24px; vertical-align: middle;">
                UPTD KPHL BUKIT BARISAN
            </td>
        </tr>
        <tr>
            <td colspan="{{ $centerSpan }}" style="border: none; font-family: 'Arial', sans-serif; font-size: 9pt; font-style: italic; text-align: center; height: 20px; vertical-align: middle;">
                Jl. Syahrul No. 1, Padang
            </td>
        </tr>

        <!-- Double Border Line Separator -->
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; border-bottom: 2.5pt double #000000; height: 6px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; height: 8px;"></td>
        </tr>

        <!-- Report Title Row -->
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; font-family: 'Arial', sans-serif; font-size: 13pt; font-weight: bold; text-align: center; text-transform: uppercase; height: 30px; vertical-align: middle;">
                {{ $meta['judul_laporan'] }}
            </td>
        </tr>

        <!-- Double Border Line Separator -->
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; border-bottom: 2.5pt double #000000; height: 6px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; height: 12px;"></td>
        </tr>
    </table>

    <!-- Metadata Table -->
    <table border="0" style="border-collapse: collapse; border: none; width: 100%; font-family: 'Arial', sans-serif; font-size: 10pt;">
        <tr>
            <td style="border: none; font-weight: bold; width: 140px; height: 22px;">Periode</td>
            <td style="border: none; height: 22px;">: {{ $meta['periode'] }}</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none;"></td>
        </tr>
        <tr>
            <td style="border: none; font-weight: bold; height: 22px;">Kelompok Usaha</td>
            <td style="border: none; height: 22px;">: {{ $meta['kelompok_usaha'] }}</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none;"></td>
        </tr>
        <tr>
            <td style="border: none; font-weight: bold; height: 22px;">Produk</td>
            <td style="border: none; height: 22px;">: {{ $meta['produk'] }}</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none;"></td>
        </tr>
        <tr>
            <td style="border: none; font-weight: bold; height: 22px;">Tanggal Cetak</td>
            <td style="border: none; height: 22px;">: {{ $meta['tanggal_cetak'] }}</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; height: 10px;"></td>
        </tr>
    </table>

    <!-- Data Table (Detail Kelompok First, Then Detail Laporan/Produk) -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <!-- Detail Kelompok Usaha First -->
                <th style="width: 220px;">Nama Kelompok Usaha</th>
                <th style="width: 130px;">Jenis Kelompok</th>
                <th style="width: 110px;">Skema</th>
                <th style="width: 140px;">Lembaga</th>
                <th style="width: 160px;">Nama Penyuluh</th>

                <!-- Detail Produk & Pelaporan Next -->
                <th style="width: 160px;">Produk</th>
                <th style="width: 140px;">Total Produksi</th>
                <th style="width: 130px;">Target Tahunan</th>
                <th style="width: 100px;">Jumlah Stup</th>
                <th style="width: 90px;">WNI</th>
                <th style="width: 90px;">WNA</th>
                <th style="width: 120px;">Total Pengunjung</th>
                <th style="width: 140px;">Bukti</th>
                <th style="width: 110px;">{{ $isRekap ? 'Jumlah Laporan' : 'Status' }}</th>
            </tr>
        </thead>
        <tbody>
            @if($isRekap)
                @forelse($rekapData as $index => $rk)
                    @php
                        $rkNama = data_get($rk, 'nama_usaha', '-');
                        $rkJenis = data_get($rk, 'jenis_kelompok', data_get($rk, 'jenis_kelompok_binaan', '-'));
                        $rkSkema = data_get($rk, 'skema', '-');
                        $rkLembaga = data_get($rk, 'lembaga', '-');
                        $rkPenyuluh = data_get($rk, 'penyuluh', '-');
                        $rkProduk = data_get($rk, 'produk', '-');
                        $rkSatuan = data_get($rk, 'satuan', 'pcs');
                        $rkProd = (float)data_get($rk, 'total_produksi', 0);
                        $rkTarget = (float)data_get($rk, 'target_tahunan', 0);
                        $rkStup = (float)data_get($rk, 'total_stup', 0);
                        $rkWni = (float)data_get($rk, 'total_wni', 0);
                        $rkWna = (float)data_get($rk, 'total_wna', 0);
                        $rkPengunjung = (float)data_get($rk, 'total_pengunjung', 0);
                        $rkBukti = (int)data_get($rk, 'bukti_count', 0);
                        $rkJmlLap = (int)data_get($rk, 'jumlah_laporan', 0);

                        $satuanDisplay = (strtolower($rkSatuan) === 'm3') ? 'm³' : $rkSatuan;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $rkNama }}</td>
                        <td class="text-center">{{ $rkJenis }}</td>
                        <td class="text-center">{{ $rkSkema }}</td>
                        <td>{{ $rkLembaga }}</td>
                        <td>{{ $rkPenyuluh }}</td>

                        <td>{{ $rkProduk }}</td>
                        <td class="text-right">
                            {{ $rkProd > 0 ? number_format($rkProd, 0, ',', '.') . ' ' . $satuanDisplay : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $rkTarget > 0 ? number_format($rkTarget, 0, ',', '.') . ' ' . $satuanDisplay : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $rkStup > 0 ? number_format($rkStup, 0, ',', '.') . ' Stup' : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $rkWni > 0 ? number_format($rkWni, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $rkWna > 0 ? number_format($rkWna, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right">
                            {{ $rkPengunjung > 0 ? number_format($rkPengunjung, 0, ',', '.') . ' Orang' : '-' }}
                        </td>
                        <td class="text-center">
                            {{ $rkBukti > 0 ? $rkBukti . ' Foto Bukti' : '-' }}
                        </td>
                        <td class="text-center">{{ $rkJmlLap }} Laporan</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $totalCols }}" class="text-center" style="padding: 15px; color: #888;">
                            Tidak ada data rekapitulasi untuk periode/filter ini.
                        </td>
                    </tr>
                @endforelse
            @else
                @forelse($laporans as $index => $lap)
                    @php
                        $ku = $lap->kelompokUsaha;
                        $namaUsaha = $ku->nama_usaha ?? '-';
                        $jenisKelompok = $ku->jenis_kelompok_binaan ?? '-';
                        $skema = $ku->skema ?? '-';
                        $lembaga = $ku->lembaga->nama_lembaga ?? '-';
                        $namaPenyuluh = $ku->penyuluh->user->nama ?? '-';

                        $namaProduk = $lap->subProduk && $lap->subProduk->nama_sub_produk
                            ? ($lap->subProduk->produk->nama_produk ?? '') . ' (' . $lap->subProduk->nama_sub_produk . ')'
                            : ($lap->subProduk->produk->nama_produk ?? '-');

                        $satuan = $lap->subProduk->produk->satuan ?? ($lap->subProduk->satuan ?? 'pcs');

                        $produksiVal = ($lap->jumlah_produksi ?? 0) > 0 ? number_format($lap->jumlah_produksi, 0, ',', '.') . ' ' . $satuan : '-';
                        $targetVal = ($lap->target_laporan ?? 0) > 0 ? number_format($lap->target_laporan, 0, ',', '.') . ' ' . $satuan : '-';
                        $stupVal = ($lap->jumlah_stup ?? 0) > 0 ? number_format($lap->jumlah_stup, 0, ',', '.') . ' Stup' : '-';
                        $wniVal = ($lap->jumlah_wni ?? 0) > 0 ? number_format($lap->jumlah_wni, 0, ',', '.') : '-';
                        $wnaVal = ($lap->jumlah_wna ?? 0) > 0 ? number_format($lap->jumlah_wna, 0, ',', '.') : '-';
                        $totalPengunjung = ($lap->jumlah_wni ?? 0) + ($lap->jumlah_wna ?? 0);
                        $pengunjungVal = $totalPengunjung > 0 ? number_format($totalPengunjung, 0, ',', '.') . ' Orang' : '-';

                        $buktiCount = $lap->buktis ? $lap->buktis->count() : 0;
                        $buktiText = $buktiCount > 0 ? $buktiCount . ' Foto Bukti' : '-';

                        if ($lap->status_validasi_seksi === 'divalidasi') {
                            $status = 'Valid';
                        } elseif ($lap->status_validasi_seksi === 'ditolak' || $lap->status_verifikasi_penyuluh === 'ditolak') {
                            $status = 'Ditolak';
                        } elseif ($lap->status_verifikasi_penyuluh === 'diverifikasi') {
                            $status = 'Diverifikasi';
                        } else {
                            $status = 'Pending';
                        }
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $namaUsaha }}</td>
                        <td class="text-center">{{ $jenisKelompok }}</td>
                        <td class="text-center">{{ $skema }}</td>
                        <td>{{ $lembaga }}</td>
                        <td>{{ $namaPenyuluh }}</td>

                        <td>{{ $namaProduk }}</td>
                        <td class="text-right">{{ $produksiVal }}</td>
                        <td class="text-right">{{ $targetVal }}</td>
                        <td class="text-right">{{ $stupVal }}</td>
                        <td class="text-right">{{ $wniVal }}</td>
                        <td class="text-right">{{ $wnaVal }}</td>
                        <td class="text-right">{{ $pengunjungVal }}</td>
                        <td class="text-center">{{ $buktiText }}</td>
                        <td class="text-center">{{ $status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $totalCols }}" class="text-center" style="padding: 15px; color: #888;">
                            Tidak ada data laporan untuk periode/filter ini.
                        </td>
                    </tr>
                @endforelse
            @endif
        </tbody>
    </table>

    <!-- Signature Section inside data table grid so gridlines are preserved on empty spaces -->
    <table class="data-table" style="margin-top: 15px;">
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; text-align: center; height: 25px; font-weight: bold;">
                Padang, {{ $meta['tanggal_cetak'] }}
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; text-align: center; height: 25px; font-weight: bold;">
                Mengetahui,
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; text-align: center; height: 25px; font-weight: bold;">
                Kepala UPTD KPHL Bukit Barisan
            </td>
        </tr>
        <!-- Empty Space Rows with Gridlines for Signature -->
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; height: 25px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; height: 25px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; height: 25px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; text-align: center; height: 25px; font-weight: bold;">
                ( ........................................................ )
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 4 }}" style="border: 0.5pt solid #000000; height: 25px;"></td>
            <td colspan="4" style="border: 0.5pt solid #000000; text-align: center; height: 25px;">
                NIP. ....................................................
            </td>
        </tr>
    </table>
</body>
</html>
