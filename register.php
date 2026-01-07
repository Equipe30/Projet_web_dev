<?php
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $admin_key = trim($_POST['admin_key'] ?? '');

    if ($username && $email && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $error = "Les mots de passe ne correspondent pas.";
        } else {
            if ($role === 'admin') {
                if ($admin_key !== 'SUZUKI_2025') {
                    $error = "Clé d'administration incorrecte.";
                }
            }
            
            if (!$error) {
                // Check if username/email already exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$username, $email]);
                if ($stmt->fetch()) {
                    $error = "Le nom d'utilisateur ou l'email est déjà utilisé.";
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                    if ($stmt->execute([$username, $email, $hashed_password, $role])) {
                        $success = "Compte créé avec succès ! <a href='login.php'>Connectez-vous ici</a>";
                    } else {
                        $error = "Une erreur est survenue lors de l'inscription.";
                    }
                }
            }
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
    <title>Inscription - Suzuki Parts</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div style="text-align: center; margin-bottom: 40px;">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="Suzuki" style="height: 100px;">
            </a>
        </div>

        <h1>INSCRIPTION</h1>
        <p class="subtitle">Rejoignez la communauté Suzuki Parts</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo h($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" placeholder="Pseudo" required>
            </div>
            <div class="form-group">
                <label>Adresse Email</label>
                <input type="email" name="email" placeholder="email@exemple.com" required>
            </div>
            <div class="form-group">
                <label>Type de compte</label>
                <select name="role" id="roleSelector" onchange="toggleAdminKey()">
                    <option value="user">Client Particulier</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            <div id="adminKeyGroup" class="form-group" style="display: none;">
                <label>Clé d'Administration</label>
                <input type="password" name="admin_key" placeholder="Code secret requis">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label>Confirmation</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">CRÉER MON COMPTE</button>
        </form>
        
        <div class="auth-footer">
            <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
        </div>
    </div>

    <script>
        function toggleAdminKey() {
            const role = document.getElementById('roleSelector').value;
            const keyGroup = document.getElementById('adminKeyGroup');
            keyGroup.style.display = role === 'admin' ? 'block' : 'none';
        }
    </script>
</body>
</html>
