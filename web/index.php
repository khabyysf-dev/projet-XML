<?php
/**
 * Club Info_Tech — Page d'Accueil : Liste des Concours
 */

require_once __DIR__ . '/layout.php';

// Charger les données XML
$xml = loadXML();

// Démarrer la capture du contenu de la page
ob_start();
?>

<div class="page-header">
  <h2>🏆 Liste des Concours Disponibles</h2>
  <p>Tous les concours organisés par le club, triés par date.</p>
</div>

<div class="card">
  <table>
    <thead>
      <tr>
        <th>Titre</th>
        <th>Date</th>
        <th>Catégorie</th>
        <th>Coefficient</th>
        <th>Participants</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
      // Récupérer et trier les concours par date
      $concoursList = [];
      foreach ($xml->concours->concours as $c) {
          $concoursList[] = $c;
      }
      usort($concoursList, fn($a, $b) => strcmp((string)$a['date'], (string)$b['date']));

      foreach ($concoursList as $c):
        $catId  = (string)$c['categorieRef'];
        $catEl  = $xml->xpath("//categorie[@id='$catId']")[0] ?? null;
        $libelle = $catEl ? (string)$catEl['libelle'] : $catId;
        $nbPart  = count($c->participants->participant);
    ?>
      <tr>
        <td><strong><?= htmlspecialchars((string)$c->titre) ?></strong></td>
        <td><?= htmlspecialchars((string)$c['date']) ?></td>
        <td><span class="badge"><?= htmlspecialchars($libelle) ?></span></td>
        <td><span class="coef"><?= htmlspecialchars((string)$c['coefficient']) ?></span></td>
        <td><?= $nbPart ?></td>
        <td><a href="resultats.php?id=<?= $c['id'] ?>" class="btn btn-sm">Afficher résultats</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php
$content = ob_get_clean();
// Rendre la page avec le layout
renderPage($content, "Liste des Concours", "concours", ["index.css"]);
?>
