<?php
define('BASEX_URL',  'http://localhost:8080/rest/club');
define('BASEX_USER', 'admin');
define('BASEX_PASS', 'admin');

function runXQuery(string $query): string {
    $url = BASEX_URL;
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
            'ignore_errors' => true
        ]
    ]);
    $res = @file_get_contents($url, false, $ctx);
    return $res !== false ? $res : "⚠️ Connexion à BaseX impossible. Assurez-vous que BaseX est lancé sur localhost:8080.";
}

$queryResult = '';
$userQuery   = $_POST['xquery'] ?? '';
if ($userQuery) {
    $rawResult = runXQuery($userQuery);
    // Preserve formatting: trim excess whitespace but keep line breaks
    $rawResult = trim($rawResult);
    $queryResult = htmlspecialchars($rawResult, ENT_QUOTES, 'UTF-8');
}
$currentPage = 'requete';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Club Info_Tech — XQuery</title>
<link rel="stylesheet" href="shared.css">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="requete.css">
</head>
<body>
<header>
  <div class="header-inner">
    <div class="logo">
      <span class="logo-icon">⚡</span>
      <div><h1>Club Info_Tech</h1><p>Gestion des Concours</p></div>
    </div>
    <nav>
      <a href="index.php">🏆 Concours</a>
      <a href="resultats.php">📊 Résultats</a>
      <a href="inscription.php">✍️ Inscription</a>
      <a href="requete.php" class="active">🔍 XQuery</a>
    </nav>
  </div>
</header>
<main>

<div class="page-header">
  <h2>🔍 Console Interactive XQuery</h2>
  <p>Sélectionnez un exercice prédéfini (Q1–Q5) ou une mise à jour (U1–U3) pour charger son code.</p>
</div>

<div class="requete-dashboard">

  <!-- GAUCHE : Sidebar -->
  <div class="sidebar-exercises">
    <div class="card sidebar-title-card">
      <h3>📋 Exercices Prédéfinis</h3>
      <p class="subtitle">Sélectionnez une requête pour l'injecter dans la console.</p>
    </div>

    <!-- Tabs -->
    <div class="sidebar-tabs">
      <button type="button" id="tab-btn-read" class="tab-btn active" onclick="switchTab('read')">🔍 Consultations</button>
      <button type="button" id="tab-btn-update" class="tab-btn" onclick="switchTab('update')">⚡ Mises à jour</button>
    </div>

    <!-- Q1-Q5 -->
    <div id="tab-content-read" class="tab-content active-content">

      <div class="exercise-card" onclick="loadPredefinedQuery('q1', this)">
        <div class="exercise-header"><span class="exercise-badge">Q1</span><h4>Liste des membres</h4></div>
        <p class="exercise-desc">Affiche ID, nom complet, email et catégorie de chaque membre.</p>
        <div class="exercise-footer"><span class="exercise-points">1 Point</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

      <div class="exercise-card" onclick="loadPredefinedQuery('q2', this)">
        <div class="exercise-header"><span class="exercise-badge">Q2</span><h4>Concours triés par date</h4></div>
        <p class="exercise-desc">Liste tous les concours triés par date croissante.</p>
        <div class="exercise-footer"><span class="exercise-points">1 Point</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

      <div class="exercise-card" onclick="loadPredefinedQuery('q3', this)">
        <div class="exercise-header"><span class="exercise-badge">Q3</span><h4>Scores des participants</h4></div>
        <p class="exercise-desc">Calcule : <code>(complexité + temps) × coeff</code></p>
        <div class="exercise-footer"><span class="exercise-points">2 Points</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

      <div class="exercise-card" onclick="loadPredefinedQuery('q4', this)">
        <div class="exercise-header"><span class="exercise-badge">Q4</span><h4>Vainqueurs des concours</h4></div>
        <p class="exercise-desc">Identifie le participant avec le score maximal par concours.</p>
        <div class="exercise-footer"><span class="exercise-points">2 Points</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

      <div class="exercise-card" onclick="loadPredefinedQuery('q5', this)">
        <div class="exercise-header"><span class="exercise-badge">Q5</span><h4>Membres par catégorie</h4></div>
        <p class="exercise-desc">Filtre et trie alphabétiquement les membres d'une catégorie.</p>
        <div class="exercise-footer"><span class="exercise-points">2 Points</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

    </div>

    <!-- U1-U3 -->
    <div id="tab-content-update" class="tab-content">

      <div class="exercise-card update-type" onclick="loadPredefinedQuery('u1', this)">
        <div class="exercise-header"><span class="exercise-badge update-badge">U1</span><h4>Insertion d'un membre</h4></div>
        <p class="exercise-desc">Ajoute un nouveau membre M011 dans la catégorie Web (C2).</p>
        <div class="exercise-footer"><span class="exercise-points badge-orange">1.5 Pts</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

      <div class="exercise-card update-type" onclick="loadPredefinedQuery('u2', this)">
        <div class="exercise-header"><span class="exercise-badge update-badge">U2</span><h4>Modifier un coefficient</h4></div>
        <p class="exercise-desc">Modifie le coefficient du concours CO2 de 1.2 à 2.0.</p>
        <div class="exercise-footer"><span class="exercise-points badge-orange">1.5 Pts</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

      <div class="exercise-card update-type" onclick="loadPredefinedQuery('u3', this)">
        <div class="exercise-header"><span class="exercise-badge update-badge">U3</span><h4>Supprimer un participant</h4></div>
        <p class="exercise-desc">Supprime le participant M003 du concours CO1.</p>
        <div class="exercise-footer"><span class="exercise-points badge-orange">1 Point</span><button type="button" class="btn-load">Charger ⚡</button></div>
      </div>

    </div>
  </div>

  <!-- DROITE : Console -->
  <div class="main-console">
    <div class="card console-card">
      <form method="POST" action="requete.php" id="xquery-form">
        <div class="form-group">
          <div class="console-label-bar">
            <label for="xquery-input">⌨️ Console XQuery (BaseX — TP1)</label>
            <button type="button" class="btn-clear" onclick="clearConsole()">Effacer 🗑</button>
          </div>
          <textarea name="xquery" id="xquery-input" rows="12"
            placeholder="Écrivez votre requête XQuery ou sélectionnez un exercice à gauche..."><?= htmlspecialchars($userQuery) ?></textarea>
        </div>
        <div class="console-actions">
          <button type="submit" class="btn btn-primary btn-execute">⚡ Exécuter la requête</button>
        </div>
      </form>

      <?php if ($queryResult): ?>
      <div class="query-result">
        <div class="result-header-bar">
          <h4>💻 Résultat XML BaseX :</h4>
          <?php if (strpos($queryResult, '⚠️') === false && strpos($queryResult, 'denied') === false): ?>
            <span class="result-status success">Success ✅</span>
          <?php else: ?>
            <span class="result-status error">Erreur ❌</span>
          <?php endif; ?>
        </div>
        <pre><?= $queryResult ?></pre>
      </div>
      <?php endif; ?>
    </div>
  </div>

</div>
</main>
<footer><p>Club Info_Tech — Données Semi-Structurées XML/XQuery</p></footer>

<script>
const PREDEFINED_QUERIES = {
  q1: `<membres>{
  for $m in doc("club.xml")//membre
  let $cat := doc("club.xml")//categorie[@id = $m/@categorieRef]
  return
    <membre id="{$m/@id}">
      <nomComplet>{$m/prenom/text()} {$m/nom/text()}</nomComplet>
      <email>{$m/email/text()}</email>
      <categorie>{$cat/@libelle/string()}</categorie>
    </membre>
}</membres>`,

  q2: `<listeConcours>{
  for $c in doc("club.xml")//concours[@id]
  let $cat := doc("club.xml")//categorie[@id = $c/@categorieRef]
  order by xs:date($c/@date) ascending
  return
    <concours id="{$c/@id}">
      <titre>{$c/titre/text()}</titre>
      <date>{$c/@date/string()}</date>
      <coefficient>{$c/@coefficient/string()}</coefficient>
      <categorie>{$cat/@libelle/string()}</categorie>
    </concours>
}</listeConcours>`,

  q3: `<resultats>{
  for $c in doc("club.xml")//concours[@id]
  return
    <concours titre="{$c/titre/text()}">{
      for $p in $c//participant
      let $m     := doc("club.xml")//membre[@id = $p/@membreRef]
      let $score := (xs:integer($p/complexite) + xs:integer($p/tempsExecution))
                    * xs:decimal($c/@coefficient)
      return
        <participant>
          <nom>{$m/prenom/text()} {$m/nom/text()}</nom>
          <complexite>{$p/complexite/text()}</complexite>
          <tempsExecution>{$p/tempsExecution/text()}</tempsExecution>
          <score>{format-number($score, "0.00")}</score>
        </participant>
    }</concours>
}</resultats>`,

  q4: `<vainqueurs>{
  for $c in doc("club.xml")//concours[@id]
  let $scores :=
    for $p in $c//participant
    return (xs:integer($p/complexite) + xs:integer($p/tempsExecution)) * xs:decimal($c/@coefficient)
  let $scoreMax := max($scores)
  return
    <concours titre="{$c/titre/text()}">{
      for $p in $c//participant
      let $m     := doc("club.xml")//membre[@id = $p/@membreRef]
      let $score := (xs:integer($p/complexite) + xs:integer($p/tempsExecution)) * xs:decimal($c/@coefficient)
      where $score = $scoreMax
      return
        <vainqueur>
          <nom>{$m/nom/text()}</nom>
          <prenom>{$m/prenom/text()}</prenom>
          <score>{format-number($score, "0.00")}</score>
        </vainqueur>
    }</concours>
}</vainqueurs>`,

  q5: `let $categorie := "Intelligence Artificielle"
return
<membres categorie="{$categorie}">{
  for $m in doc("club.xml")//membre
  let $cat := doc("club.xml")//categorie[@id = $m/@categorieRef]
  where $cat/@libelle = $categorie
  order by $m/nom ascending, $m/prenom ascending
  return
    <membre id="{$m/@id}">
      <nom>{$m/nom/text()}</nom>
      <prenom>{$m/prenom/text()}</prenom>
      <email>{$m/email/text()}</email>
    </membre>
}</membres>`,

  u1: `insert node
  <membre id="M011" categorieRef="C2">
    <nom>Bouzid</nom>
    <prenom>Ines</prenom>
    <email>i.bouzid@club.dz</email>
  </membre>
into doc("club.xml")//membres`,

  u2: `replace value of node doc("club.xml")//concours[@id="CO2"]/@coefficient
with "2.0"`,

  u3: `delete node doc("club.xml")//concours[@id="CO1"]//participant[@membreRef="M003"]`
};

function loadPredefinedQuery(key, cardEl) {
  document.getElementById('xquery-input').value = PREDEFINED_QUERIES[key];
  document.querySelectorAll('.exercise-card').forEach(c => c.classList.remove('active-card'));
  cardEl.classList.add('active-card');
  if (window.innerWidth <= 992)
    document.getElementById('xquery-input').scrollIntoView({ behavior: 'smooth' });
}

function clearConsole() {
  document.getElementById('xquery-input').value = '';
  document.querySelectorAll('.exercise-card').forEach(c => c.classList.remove('active-card'));
}

function switchTab(tabId) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-btn-' + tabId).classList.add('active');
  document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active-content'));
  document.getElementById('tab-content-' + tabId).classList.add('active-content');
}
</script>
</body>
</html>
