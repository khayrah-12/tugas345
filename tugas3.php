<?php 
// ARRAY BARU
$mataKuliah = ['Algoritma', 'Basis Data', 'Jaringan Komputer', 'Pemrograman Web', 'Sistem Operasi'];

// =======================
// COUNT (Menghitung jumlah data)
// =======================
$total = count($mataKuliah);
echo "Jumlah data: $total \n\n";

// =======================
// SORT (Mengurutkan array)
// =======================
sort($mataKuliah);
echo "Setelah sort:\n";
foreach ($mataKuliah as $mk) {
    echo "$mk \n";
}
echo "\n";

// =======================
// SHUFFLE (Mengacak array)
// =======================
shuffle($mataKuliah);
echo "Setelah shuffle:\n";
foreach ($mataKuliah as $mk) {
    echo "$mk \n";
}
echo "\n";

// =======================
// SUBSTRING (Mengambil sebagian string)
// =======================
$contoh = $mataKuliah[0];
$potong = substr($contoh, 0, 4);

echo "String asli: $contoh \n";
echo "Substring (4 huruf pertama): $potong \n";
?>