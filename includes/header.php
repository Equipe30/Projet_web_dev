<?php require_once 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Suzuki Parts' : 'Suzuki Parts Store'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo-container">
                <img src="assets/images/logo.png" alt="Suzuki Logo" class="suzuki-logo">
                <h1>SUZUKI PARTS</h1>
            </a>
            <nav>
                <ul>
                    <li><a href="index.php">Boutique</a></li>
                    <li><a href="cart.php">Panier</a></li>
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <li><a href="admin/index.php">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Déconnexion (<?php echo h($_SESSION['username']); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
