<?php
session_start();
if (!isset($_SESSION["nome"])) {
    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>JFR | Página Inicial</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Itim", cursive;
        }

        body {
            background-color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .button-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            width: 100%;
            max-width: 475px;
            margin-top: 30px;
        }

        .btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px;
            border: 3px solid #007bff;
            border-radius: 18px;
            background-color: #f0f0f0;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.25);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            aspect-ratio: 1/1;
            min-height: 150px;
        }

        .btn:hover {
            transform: scale(1.05);
            background-color: #e6f0ff;
        }

        .btn i {
            font-size: 6rem;
            color: #007bff;
            margin-bottom: 12px;
        }

        .btn span {
            font-size: 1.8rem;
            text-align: center;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .button-container {
                gap: 20px;
                max-width: 500px;
            }

            .btn {
                padding: 20px;
                min-height: 130px;
            }

            .btn i {
                font-size: 2.2rem;
            }

            .btn span {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 480px) {
            .button-container {
                grid-template-columns: 1fr;
                max-width: 300px;
            }

            .btn {
                min-height: 100px;
                flex-direction: row;
                justify-content: flex-start;
                gap: 20px;
                aspect-ratio: unset;
                padding: 15px 25px;
            }

            .btn i {
                margin-bottom: 0;
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <?php require("../header.php"); ?>
    <div class="button-container">
        <a href="agendar.php" class="btn">
            <i class="fa-regular fa-calendar-plus"></i>
            <span>Agendar</span>
        </a>

        <a href="listaAgenda.php" class="btn">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Agendamentos</span>
        </a>

        <a href="cursos.php" class="btn">
            <i class="fas fa-book-open"></i>
            <span>Cursos</span>
        </a>

        <a href="instrutores.php" class="btn">
            <i class="fa-solid fa-users"></i>
            <span>Instrutores</span>
        </a>
    </div>
</body>

</html>