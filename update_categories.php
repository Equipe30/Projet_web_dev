<?php
require_once __DIR__ . '/includes/db.php';

// Keyword to Category ID mapping
// 1: Moteur
// 2: Transmission
// 3: Freinage
// 4: Suspension & Direction
// 5: Éclairage
// 6: Extérieur
// 7: Intérieur

$mapping = [
    1 => ['moteur', 'soupape', 'culasse', 'piston', 'segment', 'vilebrequin', 'bielle', 'carter', 'joint', 'filtre', 'huile', 'bougie', 'bobine', 'turbo', 'admission', 'radiateur', 'ventilateur', 'thermostat', 'pompe', 'courroie', 'chaine', 'tendeur'],
    2 => ['transmission', 'embrayage', 'boite', 'vitesse', 'cardan', 'differentiel', 'pont'],
    3 => ['frein', 'disque', 'plaquette', 'etrier', 'machoire', 'tambour', 'cable', 'abs', 'maitre-cylindre'],
    4 => ['suspension', 'direction', 'amortisseur', 'ressort', 'triangle', 'rotule', 'bielette', 'cremaillere', 'barre', 'silentblock', 'roulement', 'moyeu'],
    5 => ['eclairage', 'phare', 'feu', 'ampoule', 'clignotant', 'antibrouillard', 'optique'],
    6 => ['exterieur', 'carrosserie', 'pare-choc', 'aile', 'capot', 'porte', 'retroviseur', 'miroir', 'vitre', 'pare-brise', 'essuie-glace', 'calandre', 'logo', 'badge', 'antenne', 'spoiler', 'jante', 'enjoliveur'],
    7 => ['interieur', 'tapis', 'siege', 'housse', 'volant', 'pommeau', 'levier', 'pedale', 'tableau', 'compteur', 'autoradio', 'haut-parleur']
];

echo "Starting Categorization...\n";

$stmt = $pdo->query("SELECT id, name, description FROM items");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$counts = array_fill(1, 7, 0);
$updated = 0;

try {
    foreach ($items as $item) {
        $matched = false;
        $text = mb_strtolower($item['name'] . ' ' . $item['description']);
        
        foreach ($mapping as $catId => $keywords) {
            foreach ($keywords as $kw) {
                if (mb_strpos($text, $kw) !== false) {
                    // Update category
                    $upd = $pdo->prepare("UPDATE items SET category_id = ? WHERE id = ?");
                    $upd->execute([$catId, $item['id']]);
                    $counts[$catId]++;
                    $updated++;
                    $matched = true;
                    echo "Item: {$item['name']} -> Cat: $catId ($kw)\n";
                    break 2; 
                }
            }
        }
        
        // Default to Moteur (1) if no match
        if (!$matched) {
            $upd = $pdo->prepare("UPDATE items SET category_id = ? WHERE id = ?");
            $upd->execute([1, $item['id']]);
            $counts[1]++;
            echo "Item: {$item['name']} -> Cat: 1 (Default)\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "Categorization Complete.\n";
echo "Updated $updated items.\n";
echo "Distribution:\n";
foreach ($counts as $id => $count) {
    echo "Category $id: $count items\n";
}
?>
