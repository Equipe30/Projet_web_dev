<?php
require_once __DIR__ . '/includes/db.php';
mb_internal_encoding("UTF-8");

$keywords = [
    'Transmission' => ['transmission', 'embrayage', 'boite', 'cardan'],
    'Freinage' => ['frein', 'disque', 'plaquette', 'etrier'],
    'Suspension' => ['suspension', 'amortisseur', 'triangle'],
    'Eclairage' => ['phare', 'feu', 'ampoule', 'clignotant'],
    'Carrosserie' => ['pare-choc', 'aile', 'capot', 'retroviseur', 'miroir'],
    'Interieur' => ['tapis', 'siege', 'volant', 'pommeau'],
    'Entretien' => ['huile', 'filtre']
];

$items = $pdo->query("SELECT name, description FROM items")->fetchAll(PDO::FETCH_ASSOC);

foreach ($keywords as $cat => $kws) {
    echo "$cat: ";
    $count = 0;
    foreach ($items as $item) {
        $text = mb_strtolower($item['name'] . ' ' . $item['description']);
        foreach ($kws as $kw) {
            if (mb_strpos($text, $kw) !== false) {
                $count++;
                break;
            }
        }
    }
    echo "$count items\n";
}
?>
