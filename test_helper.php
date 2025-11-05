<?php
// File: test_helper.php
// Untuk menjalankan, buka: http://localhost/prakplweek6/test_helper.php

// 1. Muat file class helper yang ingin kita uji
require_once __DIR__ . '/app/core/Sanitizer.php';
require_once __DIR__ . '/app/helpers/DateHelper.php';

echo "<pre style='font-family: Arial, sans-serif; line-height: 1.6;'>";
echo "<h1>Pengujian Soal 4: Helper Classes</h1>";

// --- PENGUJIAN SOAL 4.A: SANITIZER ---
echo "<h3>A. Sanitizer Enhancement</h3>";

// 1. Tes phone()
$inputPhone = '0812-345-6789 (Nomor HP)';
$outputPhone = Sanitizer::phone($inputPhone);
echo "<b>1. Sanitizer::phone()</b><br>";
echo "   Input:   $inputPhone <br>";
echo "   Output:  $outputPhone <br><br>"; // Hasil: +62-812-3456-789

// 2. Tes name()
$inputName = ' budi santoso 123!@# ';
$outputName = Sanitizer::name($inputName);
echo "<b>2. Sanitizer::name()</b><br>";
echo "   Input:   $inputName <br>";
echo "   Output:  $outputName <br><br>"; // Hasil: Budi Santoso

// 3. Tes alphanumeric()
$inputAlpha = 'Ini tes! 123... OK?';
$outputAlpha = Sanitizer::alphanumeric($inputAlpha);
echo "<b>3. Sanitizer::alphanumeric()</b><br>";
echo "   Input:   $inputAlpha <br>";
echo "   Output:  $outputAlpha <br><br>"; // Hasil: Ini tes 123 OK

echo "<hr>";


// --- PENGUJIAN SOAL 4.B: DATEHELPER ---
echo "<h3>B. DateHelper</h3>";

// 1. Tes format()
$tgl = '2025-01-01 15:30:00';
echo "<b>1. DateHelper::format()</b><br>";
echo "   Input: $tgl <br>";
echo "   Output: " . DateHelper::format($tgl, 'd F Y, Pukul H:i') . "<br><br>"; // Hasil: 01 January 2025, Pukul 15:30

// 2. Tes age()
$tglLahir = '1995-05-10';
echo "<b>2. DateHelper::age()</b><br>";
echo "   Input: $tglLahir <br>";
echo "   Output: " . DateHelper::age($tglLahir) . " tahun<br><br>"; // Hasil: (Umur sekarang)

// 3. Tes diffHuman() (Sudah terlihat di web, tapi kita tes lagi)
$tglLalu = date('Y-m-d H:i:s', time() - 7200); // 2 jam lalu
echo "<b>3. DateHelper::diffHuman()</b><br>";
echo "   Input: $tglLalu <br>";
echo "   Output: " . DateHelper::diffHuman($tglLalu) . "<br><br>"; // Hasil: 2 jam lalu

// 4. Tes toMysql()
$tglInput = '10 May 2025';
echo "<b>4. DateHelper::toMysql()</b><br>";
echo "   Input: $tglInput <br>";
echo "   Output: " . DateHelper::toMysql($tglInput) . "<br><br>"; // Hasil: 2025-05-10 00:00:00

// 5. Tes isWeekend()
$sabtu = '2025-11-01'; // Ini hari Sabtu
$senin = '2025-11-03'; // Ini hari Senin
echo "<b>5. DateHelper::isWeekend()</b><br>";
echo "   Input: $sabtu (Sabtu) -> " . (DateHelper::isWeekend($sabtu) ? 'Ya, Weekend' : 'Bukan') . "<br>";
echo "   Input: $senin (Senin) -> " . (DateHelper::isWeekend($senin) ? 'Ya, Weekend' : 'Bukan') . "<br>";

echo "</pre>";
