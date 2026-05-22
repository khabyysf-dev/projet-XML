(: ══════════════════════════════════════════════════════════
   FICHIER : requetes.xq
   PROJET  : Mini-Projet XML — Club Info_Tech
   BASE    : BaseX — base de données nommée "TP1"
             (créée en important club.xml)
   ══════════════════════════════════════════════════════════ :)

(: ─────────────────────────────────────────────────────────
   Q1 — Liste complète des membres  (1 pt)
   Affiche : id, nom complet, email, libellé catégorie
   ───────────────────────────────────────────────────────── :)
(: Q1 :)
<membres>{
  for $m in doc("TP1/club.xml")//membre
  (: Jointure : récupérer la catégorie du membre :)
  let $cat := doc("TP1/club.xml")//categorie[@id = $m/@categorieRef]
  return
    <membre id="{$m/@id}">
      <nomComplet>{$m/prenom/text()} {$m/nom/text()}</nomComplet>
      <email>{$m/email/text()}</email>
      <categorie>{$cat/@libelle/string()}</categorie>
    </membre>
}</membres>

,

(: ─────────────────────────────────────────────────────────
   Q2 — Liste des concours triés par date croissante  (1 pt)
   Affiche : titre, date, coefficient, libellé catégorie
   ───────────────────────────────────────────────────────── :)
(: Q2 :)
<concours>{
  for $c in doc("TP1/club.xml")//concours[@id]
  (: Jointure : récupérer le libellé de la catégorie :)
  let $cat := doc("TP1/club.xml")//categorie[@id = $c/@categorieRef]
  (: Tri par date croissante :)
  order by xs:date($c/@date) ascending
  return
    <concours id="{$c/@id}">
      <titre>{$c/titre/text()}</titre>
      <date>{$c/@date/string()}</date>
      <coefficient>{$c/@coefficient/string()}</coefficient>
      <categorie>{$cat/@libelle/string()}</categorie>
    </concours>
}</concours>

,

(: ─────────────────────────────────────────────────────────
   Q3 — Calcul du score de chaque participant  (2 pts)
   Formule : score = (complexite + tempsExecution) × coefficient
   Affiche : titre concours, nom participant, complexité,
             tempsExecution, score arrondi à 2 décimales
   ───────────────────────────────────────────────────────── :)
(: Q3 :)
<resultats>{
  for $c in doc("TP1/club.xml")//concours[@id]
  return
    <concours titre="{$c/titre/text()}">{
      for $p in $c//participant
      (: Récupérer les infos du membre via membreRef :)
      let $m     := doc("TP1/club.xml")//membre[@id = $p/@membreRef]
      (: Calcul du score :)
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
}</resultats>

,

(: ─────────────────────────────────────────────────────────
   Q4 — Vainqueur de chaque concours  (2 pts)
   Identifie le participant avec le score maximum.
   En cas d'égalité, affiche tous les ex-aequo.
   ───────────────────────────────────────────────────────── :)
(: Q4 :)
<vainqueurs>{
  for $c in doc("TP1/club.xml")//concours[@id]
  (: Calculer tous les scores des participants de ce concours :)
  let $scores :=
    for $p in $c//participant
    let $score := (xs:integer($p/complexite) + xs:integer($p/tempsExecution))
                  * xs:decimal($c/@coefficient)
    return $score
  (: Score maximum :)
  let $scoreMax := max($scores)
  return
    <concours titre="{$c/titre/text()}">{
      for $p in $c//participant
      let $m     := doc("TP1/club.xml")//membre[@id = $p/@membreRef]
      let $score := (xs:integer($p/complexite) + xs:integer($p/tempsExecution))
                    * xs:decimal($c/@coefficient)
      (: Filtrer uniquement le/les participant(s) ayant le score max :)
      where $score = $scoreMax
      return
        <vainqueur>
          <nom>{$m/nom/text()}</nom>
          <prenom>{$m/prenom/text()}</prenom>
          <score>{format-number($score, "0.00")}</score>
        </vainqueur>
    }</concours>
}</vainqueurs>

,

(: ─────────────────────────────────────────────────────────
   Q5 — Membres d'une catégorie (triés alphabétiquement)  (2 pts)
   Variable $categorie : libellé de la catégorie à filtrer.
   Tri : d'abord par nom, puis par prénom.
   ───────────────────────────────────────────────────────── :)
(: Q5 :)
let $categorie := "Intelligence Artificielle"   (: ← changer ici pour filtrer :)
return
<membres categorie="{$categorie}">{
  for $m in doc("TP1/club.xml")//membre
  (: Jointure : trouver la catégorie du membre :)
  let $cat := doc("TP1/club.xml")//categorie[@id = $m/@categorieRef]
  (: Filtre : seulement les membres de la catégorie demandée :)
  where $cat/@libelle = $categorie
  (: Tri alphabétique : nom puis prénom :)
  order by $m/nom ascending, $m/prenom ascending
  return
    <membre id="{$m/@id}">
      <nom>{$m/nom/text()}</nom>
      <prenom>{$m/prenom/text()}</prenom>
      <email>{$m/email/text()}</email>
    </membre>
}</membres>








