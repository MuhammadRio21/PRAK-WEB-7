<?php
$jumlahUang = 1575250; // Total uang yang ingin diambil

// Variabel untuk menampung jumlah lembar per pecahan
$sa = 0; // Pecahan Rp. 100.000
$sb = 0; // Pecahan Rp. 50.000
$sc = 0; // Pecahan Rp. 20.000
$sd = 0; // Pecahan Rp. 5.000
$se = 0; // Pecahan Rp. 100
$sf = 0; // Pecahan Rp. 50

// --- 1. Pecahan Rp. 100.000 ---
$sa = floor($jumlahUang / 100000); // Hitung jumlah lembar
$jumlahUang = $jumlahUang % 100000; // Hitung sisa uang

// --- 2. Pecahan Rp. 50.000 ---
$sb = floor($jumlahUang / 50000); // Hitung jumlah lembar
$jumlahUang = $jumlahUang % 50000; // Hitung sisa uang

// --- 3. Pecahan Rp. 20.000 ---
$sc = floor($jumlahUang / 20000); // Hitung jumlah lembar
$jumlahUang = $jumlahUang % 20000; // Hitung sisa uang

// --- 4. Pecahan Rp. 5.000 ---
$sd = floor($jumlahUang / 5000); // Hitung jumlah lembar
$jumlahUang = $jumlahUang % 5000; // Hitung sisa uang

// --- 5. Pecahan Rp. 100 ---
$se = floor($jumlahUang / 100); // Hitung jumlah lembar
$jumlahUang = $jumlahUang % 100; // Hitung sisa uang

// --- 6. Pecahan Rp. 50 ---
$sf = floor($jumlahUang / 50); // Hitung jumlah lembar
// Sisa uang setelah ini akan 0 ($jumlahUang = $jumlahUang % 50;)

// Output
echo "Jumlah Rp. 100.000 : ".$sa."<br />";
echo "Jumlah Rp. 50.000 : ".$sb."<br />";
echo "Jumlah Rp. 20.000 : ".$sc."<br />";
echo "Jumlah Rp. 5.000 : ".$sd."<br />";
echo "Jumlah Rp. 100 : ".$se."<br />";
echo "Jumlah Rp. 50 : ".$sf."<br />";
?>