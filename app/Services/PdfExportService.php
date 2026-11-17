<?php

namespace App\Services;

use Illuminate\Support\Collection;

class PdfExportService
{
    public function generateSalesReportPdf(
        Collection $orders,
        array $summary,
        array $filters
    ): string {
        $rowsPerPage = 18;
        $chunks = $orders->chunk($rowsPerPage);
        if ($chunks->isEmpty()) {
            $chunks = collect([collect([])]);
        }

        $pagesContent = [];
        $totalPages = $chunks->count();
        $pageIndex = 1;
        $rowNumber = 1;

        foreach ($chunks as $chunk) {
            $pagesContent[] = $this->buildPageStream(
                $chunk,
                $summary,
                $filters,
                $pageIndex,
                $totalPages,
                $rowNumber
            );
            $pageIndex++;
        }

        return $this->compilePdfDocument($pagesContent);
    }

    protected function escapePdfText(string $text): string
    {
        $clean = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($clean === false) {
            $clean = preg_replace('/[^\\x20-\\x7E]/', '', $text);
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string) $clean);
    }

    protected function formatRupiah(float $value): string
    {
        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    protected function buildPageStream(
        Collection $ordersChunk,
        array $summary,
        array $filters,
        int $pageNumber,
        int $totalPages,
        int &$rowNumber
    ): string {
        $s = [];

        // Header Banner Background (Dark Espresso #1C1917)
        $s[] = "0.11 0.10 0.09 rg";
        $s[] = "30 520 782 50 re f";

        // Title Text in White
        $s[] = "1 1 1 rg";
        $s[] = "BT /F2 15 Tf 44 548 Td (" . $this->escapePdfText("TITIK TEMU KOPI - LAPORAN PENJUALAN") . ") Tj ET";
        $s[] = "0.92 0.85 0.72 rg";
        $filterDesc = sprintf(
            "Periode: %s s/d %s  |  Kategori: %s  |  Metode Bayar: %s  |  Status: %s",
            $filters['start_date'] ?: 'Semua',
            $filters['end_date'] ?: 'Semua',
            $filters['category_name'] ?? 'Semua Kategori',
            $filters['metode_bayar'] ?: 'Semua Metode',
            $filters['status'] ?: 'Semua Status'
        );
        $s[] = "BT /F1 9 Tf 44 531 Td (" . $this->escapePdfText($filterDesc) . ") Tj ET";

        // Summary KPI Strip on Page 1
        $s[] = "0.97 0.96 0.93 rg";
        $s[] = "30 472 782 40 re f";
        $s[] = "0.82 0.78 0.71 RG 0.8 w 30 472 782 40 re S";

        $s[] = "0.15 0.15 0.15 rg";
        $summaryLine1 = sprintf(
            "Total Transaksi: %d Faktur   |   Omset Bruto: %s   |   Total Diskon: %s",
            $summary['total_orders'] ?? 0,
            $this->formatRupiah((float) ($summary['omset_bruto'] ?? 0)),
            $this->formatRupiah((float) ($summary['total_diskon'] ?? 0))
        );
        $summaryLine2 = sprintf(
            "Total Pajak (10%%): %s   |   OMSET BERSIH (GRAND TOTAL): %s   |   Estimasi Laba Kotor: %s",
            $this->formatRupiah((float) ($summary['total_pajak'] ?? 0)),
            $this->formatRupiah((float) ($summary['omset_bersih'] ?? 0)),
            $this->formatRupiah((float) ($summary['laba_kotor'] ?? 0))
        );
        $s[] = "BT /F2 9.5 Tf 42 496 Td (" . $this->escapePdfText($summaryLine1) . ") Tj ET";
        $s[] = "BT /F2 9.5 Tf 42 480 Td (" . $this->escapePdfText($summaryLine2) . ") Tj ET";

        // Table Header
        $tableTop = 446;
        $s[] = "0.47 0.21 0.06 rg";
        $s[] = "30 {$tableTop} 782 20 re f";

        $s[] = "1 1 1 rg";
        $headers = [
            [36, 'No'],
            [62, 'No. Faktur'],
            [175, 'Tanggal & Waktu'],
            [270, 'Kasir'],
            [355, 'Tipe / Meja'],
            [430, 'Metode'],
            [495, 'Subtotal'],
            [575, 'Diskon'],
            [640, 'Pajak 10%'],
            [715, 'Grand Total'],
        ];
        foreach ($headers as [$x, $label]) {
            $s[] = "BT /F2 8.5 Tf {$x} " . ($tableTop + 6) . " Td (" . $this->escapePdfText($label) . ") Tj ET";
        }

        // Table Rows
        $y = $tableTop - 18;
        if ($ordersChunk->isEmpty()) {
            $s[] = "0.3 0.3 0.3 rg";
            $s[] = "BT /F1 10 Tf 310 " . ($y - 10) . " Td (" . $this->escapePdfText("Tidak ada data transaksi pada filter yang dipilih.") . ") Tj ET";
        } else {
            foreach ($ordersChunk as $idx => $order) {
                if ($idx % 2 === 1) {
                    $s[] = "0.96 0.96 0.96 rg";
                    $s[] = "30 " . ($y - 4) . " 782 18 re f";
                }

                $s[] = "0.88 0.88 0.88 RG 0.4 w 30 " . ($y - 4) . " 782 18 re S";
                $s[] = "0.12 0.12 0.12 rg";

                $tipeMeja = $order->tipe_pesanan . ($order->nomor_meja ? ' (' . $order->nomor_meja . ')' : '');
                $kasirName = substr($order->user?->nama_lengkap ?? '-', 0, 16);

                $cells = [
                    [36, (string) $rowNumber],
                    [62, $order->invoice_number],
                    [175, $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-'],
                    [270, $kasirName],
                    [355, $tipeMeja],
                    [430, $order->metode_bayar],
                    [495, $this->formatRupiah((float) $order->total_subtotal)],
                    [575, $this->formatRupiah((float) $order->diskon_nominal)],
                    [640, $this->formatRupiah((float) $order->pajak_nominal)],
                    [715, $this->formatRupiah((float) $order->grand_total)],
                ];

                foreach ($cells as [$x, $val]) {
                    $s[] = "BT /F1 8 Tf {$x} " . ($y + 2) . " Td (" . $this->escapePdfText((string) $val) . ") Tj ET";
                }

                $rowNumber++;
                $y -= 18;
            }
        }

        // Footer
        $s[] = "0.45 0.45 0.45 rg";
        $footerLeft = "Dicetak pada: " . now()->format('d/m/Y H:i:s') . " WIB - Sistem POS Kafe Titik Temu Kopi";
        $footerRight = "Halaman {$pageNumber} dari {$totalPages}";
        $s[] = "BT /F1 8 Tf 30 24 Td (" . $this->escapePdfText($footerLeft) . ") Tj ET";
        $s[] = "BT /F2 8 Tf 730 24 Td (" . $this->escapePdfText($footerRight) . ") Tj ET";

        return implode("
", $s);
    }

    protected function compilePdfDocument(array $pagesContent): string
    {
        $objects = [];
        // Object 1: Catalog
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        // Object 3: Font Helvetica Regular
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        // Object 4: Font Helvetica Bold
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

        $kids = [];
        $nextObjId = 5;

        foreach ($pagesContent as $stream) {
            $pageObjId = $nextObjId++;
            $contentObjId = $nextObjId++;
            $kids[] = "{$pageObjId} 0 R";

            $objects[$pageObjId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>",
                $contentObjId
            );

            $len = strlen($stream);
            $objects[$contentObjId] = "<< /Length {$len} >>
stream
{$stream}
endstream";
        }

        // Object 2: Pages Root
        $kidsStr = implode(' ', $kids);
        $count = count($kids);
        $objects[2] = "<< /Type /Pages /Kids [ {$kidsStr} ] /Count {$count} >>";

        ksort($objects);

        $pdf = "%PDF-1.4
";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj
{$body}
endobj
";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref
0 {$totalObjects}
";
        $pdf .= "0000000000 65535 f 
";

        for ($i = 1; $i < $totalObjects; $i++) {
            $pdf .= sprintf("%010d 00000 n 
", $offsets[$i]);
        }

        $pdf .= "trailer
<< /Size {$totalObjects} /Root 1 0 R >>
";
        $pdf .= "startxref
{$xrefOffset}
%%EOF";

        return $pdf;
    }
}
