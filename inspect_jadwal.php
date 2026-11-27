<?php

$file = __DIR__ . '/storage/app/imports/jadwal-guru.csv';
$handle = fopen($file, 'r');

$firstLine = fgets($handle);
rewind($handle);

$delimiters = [',', ';', "\t", '|'];
$delimiter = ',';
$max = 0;

foreach ($delimiters as $d) {
    $count = count(str_getcsv($firstLine, $d));
    if ($count > $max) {
        $max = $count;
        $delimiter = $d;
    }
}

$rows = [];

while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
    $row = array_map(fn($v) => trim((string) $v), $row);

    if (count($row) >= 7 && array_filter($row)) {
        $rows[] = array_slice($row, 0, 7);
    }
}

fclose($handle);

echo "=== 8 BARIS PERTAMA ===\n";
foreach (array_slice($rows, 0, 8) as $i => $row) {
    echo ($i + 1) . ". " . implode(" | ", $row) . "\n";
}

echo "\n=== RINGKASAN CSV ===\n";
echo "Total baris berisi data: " . count($rows) . "\n";

$teachers = [];
$subjects = [];
$classes = [];
$days = [];
$duplicates = [];

foreach ($rows as $r) {
    [$day, $period, $start, $end, $class, $teacher, $subject] = $r;

    $teachers[$teacher] = true;
    $subjects[$subject] = true;
    $classes[$class] = true;
    $days[$day] = true;

    $key = implode('|', [$day, $period, $start, $end, $class, $teacher]);

    if (isset($duplicates[$key])) {
        $duplicates[$key]++;
    } else {
        $duplicates[$key] = 1;
    }
}

echo "Jumlah guru: " . count($teachers) . "\n";
echo "Jumlah mata pelajaran: " . count($subjects) . "\n";
echo "Jumlah kelas: " . count($classes) . "\n";
echo "Hari: " . implode(', ', array_keys($days)) . "\n";

echo "\n=== DAFTAR GURU ===\n";
foreach (array_keys($teachers) as $name) echo "- $name\n";

echo "\n=== DAFTAR MATA PELAJARAN ===\n";
foreach (array_keys($subjects) as $name) echo "- $name\n";

echo "\n=== DAFTAR KELAS ===\n";
foreach (array_keys($classes) as $name) echo "- $name\n";

echo "\n=== DUPLIKAT ===\n";
$found = false;
foreach ($duplicates as $key => $count) {
    if ($count > 1) {
        echo "$key (muncul $count kali)\n";
        $found = true;
    }
}
if (!$found) echo "Tidak ditemukan duplikat identik.\n";
