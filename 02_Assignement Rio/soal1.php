<?php
$saldoAwal = 1000000;
$bunga = 0.0025; // 0,25% = 0.25 / 100 = 0.0025
$bulan = 11;

// Langkah 1: Hitung total bunga yang didapat selama 11 bulan (Bunga Sederhana)
// Total Bunga = Saldo Awal * Bunga Per Bulan * Jumlah Bulan
$totalBunga = $saldoAwal * $bunga * $bulan;

// Langkah 2: Hitung Saldo Akhir
// Saldo Akhir = Saldo Awal + Total Bunga

$saldoAkhir = $saldoAwal + $totalBunga;

echo "Saldo akhir setelah ".$bulan." bulan adalah: Rp. ".$saldoAkhir.".-";
?>