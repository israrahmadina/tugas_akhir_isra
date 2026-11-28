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
                    {!! '<' . 'x:Name>Laporan Produksi<' . '/x:Name>' !!}
                    {!! '<' . 'x:WorksheetOptions>' !!}
                        {!! '<' . 'x:DisplayGridlines/>' !!}
                        {!! '<' . 'x:Print>' !!}
                            {!! '<' . 'x:PaperSizeIndex>9<' . '/x:PaperSizeIndex>' !!}
                        {!! '<' . '/x:Print>' !!}
                        {!! '<' . 'x:PageSetup>' !!}
                            {!! '<' . 'x:Layout x:Orientation="Landscape"/>' !!}
                        {!! '<' . '/x:PageSetup>' !!}
                    {!! '<' . '/x:WorksheetOptions>' !!}
                {!! '<' . '/x:ExcelWorksheet>' !!}
            {!! '<' . '/x:ExcelWorksheets>' !!}
        {!! '<' . '/x:ExcelWorkbook>' !!}
    </xml>
    <![endif]-->
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
        }
        body, table, td, th, div, span, p {
            font-family: 'Times New Roman', Times, serif !important;
            color: #000000;
        }
        .data-table {
            border-collapse: collapse;
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 10pt;
            width: 100%;
        }
        .data-table th {
            border: 0.5pt solid #000000;
            background-color: #ffffff;
            color: #000000;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            height: 32px;
            padding: 6px 8px;
        }
        .data-table td {
            border: 0.5pt solid #000000;
            vertical-align: middle;
            height: 26px;
            padding: 6px 8px;
            font-family: 'Times New Roman', Times, serif !important;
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
        $logoSpan = 2;
        $centerSpan = $totalCols - $logoSpan;
    @endphp

    <!-- KOP HEADER WITH LOGO SUMBAR -->
    <table border="0" style="border-collapse: collapse; border: none; width: 100%; font-family: 'Times New Roman', Times, serif;">
        <tr>
            <!-- Logo Column (Cols 1-2) -->
            <td colspan="2" rowspan="4" style="border: none; text-align: center; vertical-align: middle; padding: 5px;">
                @if(!empty($meta['logo_cid']))
                    <img src="{{ $meta['logo_cid'] }}" height="85" width="70" alt="Logo Sumbar" />
                @elseif(!empty($meta['logo_url']))
                    <img src="{{ $meta['logo_url'] }}" height="85" width="70" alt="Logo Sumbar" />
                @elseif(!empty($meta['logo_base64']))
                    <img src="{{ $meta['logo_base64'] }}" height="85" width="70" alt="Logo Sumbar" />
                @endif
            </td>

            <!-- Center Kop Text Column (Cols 3-15) -->
            <td colspan="13" style="border: none; font-family: 'Times New Roman', Times, serif; font-size: 14pt; font-weight: bold; text-align: center; height: 24px; vertical-align: middle;">
                PEMERINTAH PROVINSI SUMATERA BARAT
            </td>
        </tr>
        <tr>
            <td colspan="13" style="border: none; font-family: 'Times New Roman', Times, serif; font-size: 18pt; font-weight: bold; text-align: center; height: 30px; vertical-align: middle;">
                DINAS KEHUTANAN
            </td>
        </tr>
        <tr>
            <td colspan="13" style="border: none; font-family: 'Times New Roman', Times, serif; font-size: 10pt; text-align: center; height: 20px; vertical-align: middle;">
                Jl. Raden Saleh No. 8 A Padang Telp. (0751) 7052725 - 7054414 Fax. (0751) 7059511
            </td>
        </tr>
        <tr>
            <td colspan="13" style="border: none; font-family: 'Times New Roman', Times, serif; font-size: 10pt; text-align: center; height: 20px; vertical-align: middle;">
                Website : http://dishut.sumbarprov.go.id Email : dishut@sumbarprov.go.id Kotak Pos 100
            </td>
        </tr>

        <!-- Double Border Line Separator -->
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; border-bottom: 3pt double #000000; height: 6px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; height: 10px;"></td>
        </tr>

        <!-- Report Title Row -->
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; font-family: 'Times New Roman', Times, serif; font-size: 13pt; font-weight: bold; text-align: center; text-transform: uppercase; height: 30px; vertical-align: middle;">
                {{ $meta['judul_laporan'] }}
            </td>
        </tr>

        <!-- Double Border Line Separator -->
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; border-bottom: 2.5pt double #000000; height: 6px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; height: 14px;"></td>
        </tr>
    </table>

    <!-- Metadata Table -->
    <table border="0" style="border-collapse: collapse; border: none; width: 100%; font-family: 'Times New Roman', Times, serif; font-size: 10pt;">
        <tr>
            <td colspan="2" style="border: none; font-weight: bold; height: 22px;">Periode</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none; height: 22px;">: {{ $meta['periode'] }}</td>
        </tr>
        @if(($meta['jenis_laporan_mode'] ?? 'per_kelompok') !== 'per_produk')
        <tr>
            <td colspan="2" style="border: none; font-weight: bold; height: 22px;">Kelompok Binaan</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none; height: 22px;">: {{ $meta['kelompok_usaha'] }}</td>
        </tr>
        @endif
        <tr>
            <td colspan="2" style="border: none; font-weight: bold; height: 22px;">Produk</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none; height: 22px;">: {{ $meta['produk'] }}</td>
        </tr>
        <tr>
            <td colspan="2" style="border: none; font-weight: bold; height: 22px;">Tanggal Cetak</td>
            <td colspan="{{ $totalCols - 2 }}" style="border: none; height: 22px;">: {{ $meta['tanggal_cetak'] }}</td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols }}" style="border: none; height: 12px;"></td>
        </tr>
    </table>

    <!-- Data Table -->
    <table class="data-table">
        <col style="width: 45px;" />
        <col style="width: 340px;" />
        <col style="width: 130px;" />
        <col style="width: 90px;" />
        <col style="width: 150px;" />
        <col style="width: 170px;" />
        <col style="width: 170px;" />
        <col style="width: 130px;" />
        <col style="width: 130px;" />
        <col style="width: 110px;" />
        <col style="width: 80px;" />
        <col style="width: 80px;" />
        <col style="width: 130px;" />
        <col style="width: 110px;" />
        <col style="width: 120px;" />
        <thead>
            <tr>
                <th style="width: 45px;">No</th>
                <!-- Detail Kelompok Binaan First -->
                <th style="width: 340px; min-width: 340px;">Nama Kelompok Binaan</th>
                <th style="width: 130px;">Jenis Kelompok</th>
                <th style="width: 90px;">Skema</th>
                <th style="width: 150px;">Lembaga</th>
                <th style="width: 170px;">Nama Penyuluh</th>

                <!-- Detail Produk & Pelaporan Next -->
                <th style="width: 170px;">Produk</th>
                <th style="width: 130px;">Total Produksi</th>
                <th style="width: 130px;">Target Tahunan</th>
                <th style="width: 110px;">Jumlah Stup</th>
                <th style="width: 80px;">WNI</th>
                <th style="width: 80px;">WNA</th>
                <th style="width: 130px;">Total Pengunjung</th>
                <th style="width: 110px;">Bukti</th>
                <th style="width: 120px;">{{ $isRekap ? 'Jumlah Laporan' : 'Status' }}</th>
            </tr>
        </thead>
        <tbody>
            @if($isRekap)
                @forelse($rekapData as $index => $rk)
                    @php
                        $targetVal = $rk['target_tahunan'] ?? 0;
                        $satuanVal = $rk['satuan'] ?? 'pcs';
                        $targetStr = ($targetVal > 0)
                            ? number_format($targetVal, 0, ',', '.') . ' ' . $satuanVal
                            : '-';

                        $totalStup = $rk['total_stup'] ?? 0;
                        $totalWni = $rk['total_wni'] ?? 0;
                        $totalWna = $rk['total_wna'] ?? 0;
                        $totalPengunjung = $rk['total_pengunjung'] ?? 0;
                        $totalProduksi = $rk['total_produksi'] ?? 0;
                        $buktiCount = $rk['bukti_count'] ?? 0;

                        $stupStr = ($totalStup > 0) ? number_format($totalStup, 0, ',', '.') . ' Stup' : '-';
                        $wniStr = ($totalWni > 0) ? number_format($totalWni, 0, ',', '.') : '-';
                        $wnaStr = ($totalWna > 0) ? number_format($totalWna, 0, ',', '.') : '-';
                        $pengunjungStr = ($totalPengunjung > 0) ? number_format($totalPengunjung, 0, ',', '.') . ' Orang' : '-';
                        $produksiStr = ($totalProduksi > 0) ? number_format($totalProduksi, 0, ',', '.') . ' ' . $satuanVal : '-';

                        $buktiStr = ($buktiCount > 0) ? $buktiCount . ' Foto Bukti' : '-';
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td style="width: 340px; min-width: 340px;">{{ $rk['nama_usaha'] ?? '-' }}</td>
                        <td class="text-center">{{ $rk['jenis_kelompok'] ?? '-' }}</td>
                        <td class="text-center">{{ $rk['skema'] ?? '-' }}</td>
                        <td>{{ $rk['lembaga'] ?? '-' }}</td>
                        <td>{{ $rk['penyuluh'] ?? '-' }}</td>

                        <td>{{ $rk['produk'] }}</td>
                        <td class="text-right">{{ $produksiStr }}</td>
                        <td class="text-right">{{ $targetStr }}</td>
                        <td class="text-right">{{ $stupStr }}</td>
                        <td class="text-right">{{ $wniStr }}</td>
                        <td class="text-right">{{ $wnaStr }}</td>
                        <td class="text-right">{{ $pengunjungStr }}</td>
                        <td class="text-center">{{ $buktiStr }}</td>
                        <td class="text-center font-bold">{{ $rk['jumlah_laporan'] }} Laporan</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $totalCols }}" class="text-center" style="padding: 15px; color: #888;">
                            Tidak ada data laporan untuk periode/filter ini.
                        </td>
                    </tr>
                @endforelse
            @else
                @forelse($laporans as $index => $lap)
                    @php
                        $ku = $lap->kelompokUsaha;
                        $sub = $lap->subProduk;
                        $prod = $sub->produk ?? null;

                        $namaUsaha = $ku->nama_usaha ?? '-';
                        $jenisKelompok = $ku->jenis_kelompok_binaan ?? '-';
                        $skema = $ku->skema ?? '-';
                        $lembaga = $ku->lembaga->nama_lembaga ?? '-';
                        $namaPenyuluh = $ku->penyuluh->user->nama ?? '-';

                        $namaProduk = $sub && $sub->nama_sub_produk
                            ? ($prod->nama_produk ?? '') . ' (' . $sub->nama_sub_produk . ')'
                            : ($prod->nama_produk ?? '-');

                        $satuan = $prod->satuan ?? ($sub->satuan ?? 'pcs');

                        $produksiVal = ($lap->jumlah_produksi > 0)
                            ? number_format($lap->jumlah_produksi, 0, ',', '.') . ' ' . $satuan
                            : '-';

                        $targetVal = ($lap->target_laporan > 0)
                            ? number_format($lap->target_laporan, 0, ',', '.') . ' ' . $satuan
                            : '-';

                        $stupVal = ($lap->jumlah_stup > 0)
                            ? number_format($lap->jumlah_stup, 0, ',', '.') . ' Stup'
                            : '-';

                        $wniVal = ($lap->jumlah_wni > 0) ? number_format($lap->jumlah_wni, 0, ',', '.') : '-';
                        $wnaVal = ($lap->jumlah_wna > 0) ? number_format($lap->jumlah_wna, 0, ',', '.') : '-';

                        $totalP = ($lap->jumlah_wni ?? 0) + ($lap->jumlah_wna ?? 0);
                        $pengunjungVal = ($totalP > 0) ? number_format($totalP, 0, ',', '.') . ' Orang' : '-';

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
                        <td style="width: 340px; min-width: 340px;">{{ $namaUsaha }}</td>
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

    <!-- Spacing Rows / Enter Jarak Sebelum TTD -->
    <table border="0" style="border-collapse: collapse; border: none; width: 100%;">
        <tr><td colspan="{{ $totalCols }}" style="border: none; height: 25px;"></td></tr>
        <tr><td colspan="{{ $totalCols }}" style="border: none; height: 25px;"></td></tr>
    </table>

    <!-- Signature Section (Tanpa Garis / Border) -->
    <table border="0" style="border-collapse: collapse; border: none; width: 100%; font-family: 'Times New Roman', Times, serif; font-size: 10pt;">
        <tr>
            <td colspan="{{ $totalCols - 5 }}" style="border: none;"></td>
            <td colspan="5" style="border: none; text-align: left; height: 20px; font-family: 'Times New Roman', Times, serif;">
                Padang, {{ $meta['tanggal_cetak'] }}
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 5 }}" style="border: none;"></td>
            <td colspan="5" style="border: none; text-align: left; height: 20px; font-family: 'Times New Roman', Times, serif;">
                Mengetahui,
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 5 }}" style="border: none; height: 45px;"></td>
            <td colspan="5" style="border: none; height: 45px;"></td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 5 }}" style="border: none;"></td>
            <td colspan="5" style="border: none; text-align: left; height: 20px; font-family: 'Times New Roman', Times, serif;">
                Kepala UPTD KPHL Bukit Barisan
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 5 }}" style="border: none;"></td>
            <td colspan="5" style="border: none; text-align: left; height: 20px; font-family: 'Times New Roman', Times, serif;">
                ( ................................................................ )
            </td>
        </tr>
        <tr>
            <td colspan="{{ $totalCols - 5 }}" style="border: none;"></td>
            <td colspan="5" style="border: none; text-align: left; height: 20px; font-family: 'Times New Roman', Times, serif;">
                NIP. ................................................................
            </td>
        </tr>
    </table>
</body>
</html>
