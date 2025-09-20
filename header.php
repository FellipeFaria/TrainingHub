<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Aleo:ital,wght@0,100..900;1,100..900&family=Itim&family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Itim", cursive;
            font-weight: bold;
            font-style: normal;
        }

        header {
            background: linear-gradient(360deg, #e3e3e3, #e9ecef);
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-around;
            width: 100%;
            height: 18%;
            padding: 18px;
            border-bottom: 0.2vw solid #007bff;
        }

        header .logo {
            width: 280px;
            max-width: 300px;
        }

        header .conta {
            width: 500px;
        }

        header .logo {
            font-size: 1.9vw;
            display: flex;
            text-align: center;
        }

        header .logo a {
            text-decoration: none;
            color: black;
            text-shadow: 0.1vw 0.12vw 0.1vw #007bff;
        }

        header .conta a {
            display: flex;
            flex-direction: row;
            align-items: center;
            font-size: 2vw;
            text-decoration: none;
            color: black;
            gap: 5px;
        }

        header .conta a i {
            font-size: 3vw;
            color: #797979;
            border: 0.3vw solid #1e1e1e;
            border-radius: 99999999px;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <a href="/tcc/traininghub/agendamento/inicial.php">
                <h1>Training Hub</h1>
            </a>
        </div>
        <div class="conta">
            <a href="./perfil.php" style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: black;">
                <i class="fa-solid fa-circle-user" style="font-size: 3.5vw; color: #797979; border: 0.3vw solid #1e1e1e; border-radius: 50%;"></i>
                <p>Olá, <?php echo htmlspecialchars($_SESSION["nome"]); ?> <?php if ($_SESSION["is_adm"]) echo "ADM" ?></p>
            </a>
        </div>
    </header>
</body>

</html>