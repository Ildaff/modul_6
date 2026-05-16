<?php

$buah = array(
    "Mangga",
    "Apel",
    "Jeruk",
    "Pisang",
    "Anggur"
);

echo "<h3>Array Buah Awal</h3>";
foreach($buah as $data => $nama){
    echo "$data : $nama <br>";
}

rsort($buah);

echo "<h3>1. rsort() - Urut Descending</h3>";
foreach($buah as $data => $nama){
    echo "$data : $nama <br>";
}

shuffle($buah);

echo "<h3>2. shuffle() - Acak Array</h3>";
foreach($buah as $data => $nama){
    echo "$data : $nama <br>";
}

array_push($buah, "Semangka");

echo "<h3>3. array_push() - Tambah Data</h3>";
foreach($buah as $data => $nama){
    echo "$data : $nama <br>";
}

array_pop($buah);

echo "<h3>4. array_pop() - Hapus Data Terakhir</h3>";
foreach($buah as $data => $nama){
    echo "$data : $nama <br>";
}

echo "<h3>5. count() - Jumlah Array</h3>";
echo "Jumlah buah : " . count($buah);

?>