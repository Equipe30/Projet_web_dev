<?php
require_once '../includes/auth.php';
requireAdmin();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) die("Produit non trouvé.");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $cat_id = $_POST['category_id'] ?? null;
    $image_url = $item['image_url']; // Default to existing image

    // Handle New File Upload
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
                // Optional: Delete old image if it's a local file
                if ($item['image_url'] && strpos($item['image_url'], 'assets/images/') === 0) {
                    @unlink('../' . $item['image_url']);
                }
            } else {
                $error = "Échec du téléchargement de la nouvelle image.";
            }
        } else {
            $error = "Format d'image non supporté (JPG, PNG, WEBP uniquement).";
        }
    }

    if (!$error && $name && $price) {
        $stmt = $pdo->prepare("UPDATE items SET name = ?, description = ?, price = ?, stock = ?, category_id = ?, image_url = ? WHERE id = ?");
        if ($stmt->execute([$name, $desc, $price, $stock, $cat_id, $image_url, $id])) {
            setFlash("Produit '$name' mis à jour avec succès !");
            header('Location: index.php');
            exit();
        } else {
            $error = "Erreur lors de la modification dans la base de données.";
        }
    }
}

$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le produit</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 600px; margin-top: 50px;">
        <h2>Modifier: <?php echo h($item['name']); ?></h2>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nom du produit</label>
                <input type="text" name="name" value="<?php echo h($item['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" style="width: 100%; height: 100px; padding: 15px; border: 2px solid #edf2f7; border-radius: 14px; font-family: inherit; outline: none; transition: border-color 0.3s;"><?php echo h($item['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Image du produit</label>
                <div class="upload-area" id="dropZone" onclick="document.getElementById('imageInput').click()" style="<?php echo $item['image_url'] ? 'padding: 10px; border-color: var(--suzuki-blue);' : ''; ?>">
                    <div id="uploadPlaceholder" style="<?php echo $item['image_url'] ? 'display: none;' : ''; ?>">
                        <div class="upload-icon">📁</div>
                        <p class="upload-text">Glissez une nouvelle image ou <span>cliquez ici</span></p>
                    </div>
                    <div id="previewContainer" class="image-preview-container" style="<?php echo $item['image_url'] ? 'display: block;' : ''; ?>">
                        <img id="imagePreview" src="<?php echo $item['image_url'] ? '../' . $item['image_url'] : ''; ?>" alt="Aperçu">
                    </div>
                    <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(this)">
                </div>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 10px; text-align: center;">Cliquez sur la zone pour changer l'image.</p>
            </div>
            <div class="form-group">
                <label>Prix (DA)</label>
                <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" required>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" value="<?php echo $item['stock']; ?>" required>
            </div>
            <div class="form-group">
                <label>Catégorie</label>
                <select name="category_id" required>
                    <?php foreach ($cats as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $item['category_id'] ? 'selected' : ''); ?>>
                            <?php echo h($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Mettre à jour le produit</button>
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

        }
    }
    </script>
</body>
</html>
