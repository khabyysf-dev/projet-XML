<?php
/**
 * Club Info_Tech — Page d'Inscription
 */

require_once __DIR__ . '/layout.php';

// Charger les données XML
$xml = loadXML();
$msg = '';

// Traitement de l'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'inscrire') {
        $membreRef  = htmlspecialchars($_POST['membreRef']  ?? '');
        $concoursId = htmlspecialchars($_POST['concoursId'] ?? '');
        $complexite = intval($_POST['complexite'] ?? 0);
        $temps      = intval($_POST['tempsExecution'] ?? 0);

        if ($membreRef && $concoursId && $complexite >= 0 && $complexite <= 100 && $temps > 0) {
            // Vérifier la catégorie du membre par rapport à celle du concours
            $membre   = $xml->xpath("//membre[@id='$membreRef']")[0] ?? null;
            $concours = $xml->xpath("//concours[@id='$concoursId']")[0] ?? null;

            if ($membre && $concours) {
                if ((string)$membre['categorieRef'] === (string)$concours['categorieRef']) {
                    // Ajouter le participant dans le XML
                    $participants = $concours->participants;
                    
                    // Si le nœud <participants> n'existe pas, le créer
                    if (!$participants) {
                        $participants = $concours->addChild('participants');
                    }
                    
                    // Ajouter le participant
                    $newP = $participants->addChild('participant');
                    $newP->addAttribute('membreRef', $membreRef);
                    $newP->addChild('complexite', $complexite);
                    $newP->addChild('tempsExecution', $temps);

                    // Sauvegarder dans club.xml (situé dans le dossier parent)
                    $xml->asXML(__DIR__ . '/../club.xml');
                    $xml = loadXML(); // Recharger les données fraîches
                    $msg = "success:Inscription enregistrée avec succès !";
                } else {
                    $msg = "error:Ce membre n'appartient pas à la catégorie de ce concours.";
                }
            } else {
                $msg = "error:Membre ou concours introuvable.";
            }
        } else {
            $msg = "error:Veuillez remplir tous les champs correctement.";
        }
    }
}

// Démarrer la capture du contenu
ob_start();
?>

<?php if ($msg): 
  [$type, $text] = explode(':', $msg, 2); ?>
<div class="alert alert-<?= $type ?>">
  <?= $type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($text) ?>
</div>
<?php endif; ?>

<div class="page-header">
  <h2>✍️ Nouvelle Inscription</h2>
  <p>Inscrivez un membre à un concours correspondant à sa catégorie.</p>
</div>

<div class="card form-card">
  <form method="POST" action="inscription.php">
    <input type="hidden" name="action" value="inscrire">

    <div class="form-group">
      <label for="membreRef">Membre participant</label>
      <select name="membreRef" id="membreRef" required>
        <option value="">— Sélectionner un membre —</option>
        <?php foreach ($xml->membres->membre as $m):
          $catId = (string)$m['categorieRef'];
          $catEl = $xml->xpath("//categorie[@id='$catId']")[0] ?? null;
          $lib   = $catEl ? (string)$catEl['libelle'] : $catId;
        ?>
          <option value="<?= $m['id'] ?>">
            <?= htmlspecialchars((string)$m->prenom . ' ' . (string)$m->nom) ?> (<?= htmlspecialchars($lib) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="concoursId">Concours</label>
      <select name="concoursId" id="concoursId" required>
        <option value="">— Sélectionner un concours —</option>
        <?php foreach ($xml->concours->concours as $c):
          $catId = (string)$c['categorieRef'];
          $catEl = $xml->xpath("//categorie[@id='$catId']")[0] ?? null;
          $lib   = $catEl ? (string)$catEl['libelle'] : $catId;
        ?>
          <option value="<?= $c['id'] ?>">
            <?= htmlspecialchars((string)$c->titre) ?> (<?= htmlspecialchars($lib) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="complexite">Complexité (0–100)</label>
        <input type="number" name="complexite" id="complexite" min="0" max="100" placeholder="Ex : 85" required>
      </div>
      <div class="form-group">
        <label for="tempsExecution">Temps d'exécution (ms)</label>
        <input type="number" name="tempsExecution" id="tempsExecution" min="1" placeholder="Ex : 120" required>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer l'inscription</button>
  </form>
</div>

<?php
$content = ob_get_clean();
// Rendre la page avec le layout
renderPage($content, "Nouvelle Inscription", "inscription", ["inscription.css"]);
?>
