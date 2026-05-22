<?php
/**
 * Club Info_Tech — Page des Résultats
 */

require_once __DIR__ . '/layout.php';

// Charger les données XML
$xml = loadXML();

// Calcul score
function calcScore(SimpleXMLElement $p, float $coef): float {
    return round(((int)$p->complexite + (int)$p->tempsExecution) * $coef, 2);
}

// Récupérer l'ID sélectionné
$selectedId = $_GET['id'] ?? (string)($xml->concours->concours[0]['id'] ?? '');

// Démarrer la capture du contenu
ob_start();
?>

<div class="page-header">
  <h2>📊 Résultats des Concours</h2>
  <p>Visualisez les scores et classements des participants par concours.</p>
</div>

<div class="card">
  <form method="GET" action="resultats.php" class="filter-form">
    <label for="concours-select">Sélectionner un concours :</label>
    <select name="id" id="concours-select" onchange="this.form.submit()">
      <?php foreach ($xml->concours->concours as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $selectedId == (string)$c['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars((string)$c->titre) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>
</div>

<?php
$cEl = $xml->xpath("//concours[@id='$selectedId']")[0] ?? null;
if ($cEl):
  $coef = (float)$cEl['coefficient'];
  $scores = [];
  foreach ($cEl->participants->participant as $p) {
      $memId = (string)$p['membreRef'];
      $mEl   = $xml->xpath("//membre[@id='$memId']")[0] ?? null;
      $scores[] = [
        'nom'    => $mEl ? (string)$mEl->prenom . ' ' . (string)$mEl->nom : $memId,
        'compl'  => (int)$p->complexite,
        'temps'  => (int)$p->tempsExecution,
        'score'  => calcScore($p, $coef),
      ];
  }
  
  if (!empty($scores)) {
      usort($scores, fn($a, $b) => $b['score'] <=> $a['score']);
      $maxScore = $scores[0]['score'];
  } else {
      $maxScore = 0;
  }
?>
<div class="card">
  <h3>
    <?= htmlspecialchars((string)$cEl->titre) ?> 
    <span class="badge">Coeff × <?= $coef ?></span>
  </h3>
  
  <?php if (!empty($scores)): ?>
  <table>
    <thead>
      <tr>
        <th>Rang</th>
        <th>Participant</th>
        <th>Complexité</th>
        <th>Temps (ms)</th>
        <th>Score</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($scores as $i => $s): ?>
      <tr class="<?= $s['score'] === $maxScore ? 'winner' : '' ?>">
        <td><?= $s['score'] === $maxScore ? '🥇' : ($i + 1) ?></td>
        <td><?= htmlspecialchars($s['nom']) ?></td>
        <td><?= $s['compl'] ?></td>
        <td><?= $s['temps'] ?></td>
        <td><strong><?= $s['score'] ?></strong></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p class="no-participants">Aucun participant enregistré pour ce concours.</p>
  <?php endif; ?>
</div>
<?php else: ?>
  <div class="alert alert-error">Concours introuvable.</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
// Rendre la page avec le layout
renderPage($content, "Résultats des Concours", "resultats", ["resultats.css"]);
?>
