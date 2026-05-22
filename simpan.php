<?php

$nama = $_POST['nama'];
$tempat_lahir = $_POST['tempat_lahir'];
$tgl_lahir = $_POST['tgl_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$alamat = $_POST['alamat'];

$dir = "image/";
$upload = $dir . $_FILES['file']['name'];

if (is_uploaded_file($_FILES['file']['tmp_name'])) {

    $kirim = move_uploaded_file($_FILES['file']['tmp_name'], $upload);

    if ($kirim) {
        echo "File berhasil di upload ke folder <b>$upload</b><br><br>";
    } else {
        echo "File gagal di upload <br>";
    }

} else {
    echo "Tidak ada file yang diupload <br>";
}

echo "Nama : " . $nama . "<br>";
echo "Tempat lahir : " . $tempat_lahir . "<br>";
echo "Tanggal Lahir : " . $tgl_lahir . "<br>";
echo "Jenis Kelamin : " . $jenis_kelamin . "<br>";
echo "Agama : " . $agama . "<br>";
echo "Alamat : " . $alamat . "<br>";

echo "Hobi : <br>";

if(isset($_POST['hobi1'])) {
    echo "- " . $_POST['hobi1'] . "<br>";
}

if(isset($_POST['hobi2'])) {
    echo "- " . $_POST['hobi2'] . "<br>";
}

if(isset($_POST['hobi3'])) {
    echo "- " . $_POST['hobi3'] . "<br>";
}

if(isset($_POST['hobi4'])) {
    echo "- " . $_POST['hobi4'] . "<br>";
}

echo "<br><img src='$upload' width='200'>";

?>