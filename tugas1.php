<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body{
            font-family: Arial;
            background-color: #dfeaf3;
        }

        .login{
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h2{
            text-align: center;
        }

        input{
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #999;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button{
            width: 100%;
            padding: 12px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover{
            background: darkblue;
        }

        .pesan{
            margin-top: 15px;
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login">

    <h2>Form Login</h2>

    <form method="POST">

        Username :
        <input type="text" name="username">

        Password :
        <input type="password" name="password">

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <?php

    if(isset($_POST['login'])){

        $username = $_POST['username'];
        $password = $_POST['password'];

        if($username == "admin" && $password == "12345"){

            header("Location: tugas2.php");

        }else{

            echo "<div class='pesan'>
                    Username atau Password Salah!
                  </div>";
        }
    }

    ?>

</div>

</body>
</html>