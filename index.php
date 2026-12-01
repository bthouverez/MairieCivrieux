<?php
// Page d'accueil : liste les dossiers du répertoire courant sous forme de liens.

$exclus = ['cgi-bin', 'assets', 'includes']; // dossiers à masquer (à adapter)

$dossiers = [];
foreach (new DirectoryIterator(__DIR__) as $item) {
    if ($item->isDot() || !$item->isDir()) {
        continue;
    }
    $nom = $item->getFilename();
    // Ignore les dossiers cachés (.git, .well-known…) et ceux exclus
    if ($nom[0] === '.' || in_array($nom, $exclus, true)) {
        continue;
    }
    $dossiers[] = $nom;
}
natcasesort($dossiers);

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes sites</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f6f6f6; color: #2C2C2C; margin: 0; padding: 2rem; }
        h1 { color: #E8610A; }
        ul { list-style: none; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
        a { display: block; padding: 1rem; background: #fff; color: #2C2C2C; text-decoration: none;
            border-left: 4px solid #E8610A; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        a:hover { background: #E8610A; color: #fff; }
    </style>
</head>
<body>
    <h1>Mes sites</h1>
    <?php if (empty($dossiers)): ?>
        <p>Aucun dossier trouvé.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($dossiers as $dossier): ?>
                <li><a href="<?= h(rawurlencode($dossier)) ?>/"><?= h($dossier) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
