<?php
require_once __DIR__ . '/includes/db.php';
mb_internal_encoding("UTF-8");

$mapping = [
    1 => ['moteur', 'soupape', 'culasse', 'piston', 'segment', 'vilebrequin', 'bielle', 'carter', 'joint', 'filtre', 'huile', 'bougie', 'bobine', 'turbo', 'admission', 'radiateur', 'ventilateur', 'thermostat', 'pompe', 'courroie', 'chaine', 'tendeur'],
    2 => ['transmission', 'embrayage', 'boite', 'vitesse', 'cardan', 'differentiel', 'pont'],
    3 => ['frein', 'disque', 'plaquette', 'etrier', 'machoire', 'tambour', 'cable', 'abs', 'maitre-cylindre'],
    4 => ['suspension', 'direction', 'amortisseur', 'ressort', 'triangle', 'rotule', 'bielette', 'cremaillere', 'barre', 'silentblock', 'roulement', 'moyeu'],
    5 => ['eclairage', 'phare', 'feu', 'ampoule', 'clignotant', 'antibrouillard', 'optique'],
    6 => ['exterieur', 'carrosserie', 'pare-choc', 'aile', 'capot', 'porte', 'retroviseur', 'miroir', 'vitre', 'pare-brise', 'essuie-glace', 'calandre', 'logo', 'badge', 'antenne', 'spoiler', 'jante', 'enjoliveur'],
    7 => ['interieur', 'tapis', 'siege', 'housse', 'volant', 'pommeau', 'levier', 'pedale', 'tableau', 'compteur', 'autoradio', 'haut-parleur']
];

echo "Starting Update V2...\n";

$items = $pdo->query("SELECT id, name, description FROM items")->fetchAll(PDO::FETCH_ASSOC);
$updated_count = 0;

foreach ($items as $item) {
    $text = mb_strtolower($item['name'] . ' ' . $item['description']);
    $assigned_cat = 1; // Default
    $found_kw = "";

    foreach ($mapping as $cat_id => $kws) {
        foreach ($kws as $kw) {
            if (mb_strpos($text, $kw) !== false) {
                $assigned_cat = $cat_id;
                $found_kw = $kw;
                break 2;
            }
        }
    }

    // Prepare update
    $stmt = $pdo->prepare("UPDATE items SET category_id = ? WHERE id = ?");
    $stmt->execute([$assigned_cat, $item['id']]);
    
    // Debug for first few items or if not default
    if ($updated_count < 5 || $assigned_cat != 1) {
        echo "[{$item['id']}] {$item['name']} -> Cat $assigned_cat ($found_kw)\n";
    }
    $updated_count++;
}

echo "Finished updating $updated_count items.\n";
?>
