<?php
session_start();
if (!isset($_SESSION['nome'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JFR | Meu Perfil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            font-family: 'Itim', cursive;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .profile-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-info div {
            margin: 15px 0;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
        }

        .logout-btn {
            display: block;
            text-align: center;
            background: #dc3545;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <?php include('../header.php'); ?>

    <div class="profile-container">
        <div class="profile-header">
            <i class="fas fa-user-circle" style="font-size: 50px; color: #007bff;"></i>
            <h1>Meu Perfil</h1>
        </div>

        <div class="profile-info">
            <div>
                <strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['nome']); ?>
            </div>
            <div>
                <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?>
            </div>
        </div>

        <a href="../login/logout.php" class="logout-btn" onclick="return confirmLogout()">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>

        <script>
            function confirmLogout() {
                return confirm('Tem certeza que deseja sair do sistema?');
            }
        </script>
    </div>
</body>

</html>