<?php
require_once '../includes/auth.php';
requireAdmin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $cat_id = $_POST['category_id'] ?? null;
    $image_url = '';

    // Handle File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed)) {
            $upload_dir = '../assets/images/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $filename = uniqid() . '_' . $_FILES['image']['name'];
            $target_path = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_url = 'assets/images/' . $filename;
            } else {
                $error = "Échec du téléchargement de l'image.";
            }
        } else {
            $error = "Format d'image non supporté (JPG, PNG, WEBP uniquement).";
        }
    }

    if (!$error && $name && $price) {
        $stmt = $pdo->prepare("INSERT INTO items (name, description, price, stock, category_id, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $desc, $price, $stock, $cat_id, $image_url])) {
            setFlash("Produit '$name' ajouté avec succès !");
            header('Location: index.php');
            exit();
        } else {
            $error = "Erreur lors de l'ajout dans la base de données.";
        }
    }
}

$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 600px; margin-top: 50px;">
        <h2>Ajouter un nouveau produit</h2>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nom du produit</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" style="width: 100%; height: 100px; padding: 15px; border: 2px solid #edf2f7; border-radius: 14px; font-family: inherit; outline: none; transition: border-color 0.3s;" placeholder="Décrivez votre produit..."></textarea>
            </div>
            <div class="form-group">
                <label>Image du produit</label>
                <div class="upload-area" id="dropZone" onclick="document.getElementById('imageInput').click()">
                    <div id="uploadPlaceholder">
                        <div class="upload-icon">📁</div>
                        <p class="upload-text">Glissez une image ici ou <span>cliquez pour parcourir</span></p>
                        <p style="font-size: 0.8rem; color: #a0aec0; margin-top: 5px;">JPG, PNG ou WEBP (Max. 5Mo)</p>
                    </div>
                    <div id="previewContainer" class="image-preview-container">
                        <img id="imagePreview" src="" alt="Aperçu">
                    </div>
                    <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(this)">
                </div>
            </div>
            <div class="form-group">
                <label>Prix (DA)</label>
                <input type="number" step="0.01" name="price" required>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" required>
            </div>
            <div class="form-group">
                <label>Catégorie</label>
                <select name="category_id" required>
                    <?php foreach ($cats as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo h($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Enregistrer le produit</button>
            <a href="index.php" style="display: block; text-align: center; margin-top: 15px; color: var(--text-muted); text-decoration: none;">Annuler</a>
        </form>
    </div>

    <script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('previewContainer');
        const placeholder = document.getElementById('uploadPlaceholder');
        const dropZone = document.getElementById('dropZone');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.style.display = 'block';
                placeholder.style.display = 'none';
                dropZone.style.padding = '10px';
                dropZone.style.borderColor = 'var(--suzuki-blue)';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>
