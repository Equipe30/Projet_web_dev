<?php
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $remember = isset($_POST['remember']);
            loginUser($user, $remember);
            header('Location: index.php');
            exit();
        } else {
            $error = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Suzuki Parts</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div style="text-align: center; margin-bottom: 40px;">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="Suzuki" style="height: 100px;">
            </a>
        </div>
        
        <h1>BIENVENUE</h1>
        <p class="subtitle">Connectez-vous à votre espace Suzuki Parts</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo h($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" placeholder="Pseudo" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                <input type="checkbox" name="remember" id="remember" style="width: auto; margin: 0;">
                <label for="remember" style="margin: 0; cursor: pointer;">Rester connecté</label>
            </div>
            <button type="submit" class="btn btn-primary">SE CONNECTER</button>
        </form>
        
        <div class="auth-footer">
            <p>Nouveau chez Suzuki ? <a href="register.php">Créer un compte</a></p>
        </div>
    </div>
</body>
</html>
