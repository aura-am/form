<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>

    <style>
        body{
            font-family: Arial;
            background-color: #f2f2f2;
        }

        .container{
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h2{
            text-align: center;
        }

        input, textarea, select{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button{
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .hasil{
            margin-top: 20px;
            background: #eee;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Form Biodata</h2>

    <form method="POST">

        Nama :
        <input type="text" name="nama">

        Umur :
        <input type="number" name="umur">

        Jenis Kelamin :
        <select name="jk">
            <option>Laki-laki</option>
            <option>Perempuan</option>
        </select>

        Alamat :
        <textarea name="alamat"></textarea>

        Email :
        <input type="email" name="email">

        <button type="submit" name="submit">
            Tampilkan Biodata
        </button>

    </form>

    <?php

    if(isset($_POST['submit'])){

        $nama = $_POST['nama'];
        $umur = $_POST['umur'];
        $jk = $_POST['jk'];
        $alamat = $_POST['alamat'];
        $email = $_POST['email'];

        echo "<div class='hasil'>";
        echo "<h3>Hasil Biodata</h3>";
        echo "Nama : $nama <br>";
        echo "Umur : $umur <br>";
        echo "Jenis Kelamin : $jk <br>";
        echo "Alamat : $alamat <br>";
        echo "Email : $email";
        echo "</div>";
    }

    ?>

</div>

</body>
</html>