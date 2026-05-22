<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
</head>
<body>
    <FORM ENCTYPE="multipart/form-data" action="simpan.php" method="post">
        Nama : <input type="text" name="nama"> <br><br>
        tempat lahir : <input type="text" name="tempat_lahir"><br><br>
        tanggal lahir : <input type="date" name="tgl_lahir"><br>
        jenis kelamin :<br>
        <input type="radio" name="jenis_kelamin" value="laki-laki"> Laki-laki <br>
        <input type="radio" name="jenis_kelamin" value="perempuan"> Perempuan <br>
        agama :
        <select name="agama" id="">
            <option value="islam">Islam</option>
            <option value="kristen">Kristen</option>
            <option value="hindu">Hindu</option>
            <option value="buddha">Buddha</option>
        </select><br><br>
        alamat : <textarea name="alamat" id=""></textarea><br><br>
        Hobi : <br>
        <input type="checkbox" name="hobi1" value="membaca"> Membaca <br>
        <input type="checkbox" name="hobi2" value="olahraga"> Olahraga <br>
        <input type="checkbox" name="hobi3" value="berenang"> Berenang <br>
        <input type="checkbox" name="hobi4" value="lainnya"> lainnya 
        <br><br>
        masukkan foto : <input type="file" name="file"><br><br>

        <input type="Submit" value="kirim">
    </form>
</body>
</html>