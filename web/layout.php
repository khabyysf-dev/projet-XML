<?php
/**
 * Club Info_Tech — Multi-page Layout & Helpers
 * Contains shared configuration, helper functions, and rendering logic.
 */

// ═══════════════════════════════════════════════
//  Configuration BaseX REST
// ═══════════════════════════════════════════════
if (!defined('BASEX_URL')) {
    define('BASEX_URL', 'http://localhost:8080/rest/TP1');
}
if (!defined('BASEX_USER')) {
    define('BASEX_USER', 'admin');
}
if (!defined('BASEX_PASS')) {
    define('BASEX_PASS', 'admin');
}

/**
 * Exécuter une requête XQuery sur BaseX via REST
 */
function runXQuery(string $query): string|false {
    $url = BASEX_URL;
    
    // Préparer le corps de la requête POST au format XML (format officiel BaseX REST)
    $postData = '<query xmlns="http://basex.org/rest"><text><![CDATA[' . $query . ']]></text></query>';
    
    $ctx = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => [
                'Authorization: Basic ' . base64_encode(BASEX_USER . ':' . BASEX_PASS),
                'Content-Type: application/xml',
                'Content-Length: ' . strlen($postData)
            ],
            'content' => $postData,
            'ignore_errors' => true // Permet de capturer les messages d'erreurs retournés par BaseX
        ]
    ]);
    
    return @file_get_contents($url, false, $ctx);
}

/**
 * Charger le fichier club.xml local avec SimpleXML
 */
function loadXML(): SimpleXMLElement {
    $path = __DIR__ . '/../club.xml';
    return simplexml_load_file($path);
}

/**
 * Fonction centrale pour générer la structure HTML de la page
 */
function renderPage(string $content, string $title, string $activePage, array $cssFiles = []): void {
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — Club Info_Tech</title>
    <!-- Styles communs -->
    <link rel="stylesheet" href="shared.css">
    <link rel="stylesheet" href="style.css">
    <!-- Styles spécifiques à la page -->
    <?php foreach ($cssFiles as $css): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
    <?php endforeach; ?>
</head>
<body>

<!-- ══ HEADER ══ -->
<header>
  <div class="header-inner">
    <div class="logo">
      <span class="logo-icon">⚡</span>
      <div>
        <h1>Club Info_Tech</h1>
        <p>Gestion des Concours</p>
      </div>
    </div>
    <nav>
      <a href="index.php"       class="<?= $activePage === 'concours'    ? 'active' : '' ?>">🏆 Concours</a>
      <a href="resultats.php"   class="<?= $activePage === 'resultats'   ? 'active' : '' ?>">📊 Résultats</a>
      <a href="inscription.php" class="<?= $activePage === 'inscription' ? 'active' : '' ?>">✍️ Inscription</a>
      <a href="requete.php"     class="<?= $activePage === 'xquery'      ? 'active' : '' ?>">🔍 Requetes</a>
    </nav>
  </div>
</header>

<!-- ══ MAIN ══ -->
<main>
    <?= $content ?>
</main>

<!-- ══ FOOTER ══ -->
<footer>
  <p>Club Info_Tech — Université de Skikda | Licence 3 ISIL — Données Semi-Structurées</p>
</footer>

</body>
</html>
    <?php
}
