(: ══════════════════════════════════════════════════════════
   FICHIER : updates.xq
   PROJET  : Mini-Projet XML — Club Info_Tech
   BASE    : BaseX — base "TP1"
   NOTE    : Exécuter chaque opération séparément dans BaseX
             (les updates ne se combinent pas dans un seul run)
   ══════════════════════════════════════════════════════════ :)

(: ─────────────────────────────────────────────────────────
   OPÉRATION 1 — INSERTION d'un nouveau membre  (1.5 pt)
   Ajout de M010 dans la catégorie C2 (Développement Web)
   L'id M010 ne conflicte avec aucun membre existant.

   AVANT : membres contient M001 → M009
   APRÈS : membres contient M001 → M010
   ───────────────────────────────────────────────────────── :)

insert node
  <membre id="M010" categorieRef="C2">
    <nom>Bouzid</nom>
    <prenom>Ines</prenom>
    <email>i.bouzid@club.dz</email>
  </membre>
into doc("TP1/club.xml")//membres

(: ─────────────────────────────────────────────────────────
   OPÉRATION 2 — MODIFICATION du coefficient du concours CO2  (1.5 pt)
   Passage du coefficient de 1.2 → 2.0

   AVANT : <concours id="CO2" ... coefficient="1.2">
   APRÈS : <concours id="CO2" ... coefficient="2.0">
   ───────────────────────────────────────────────────────── :)

replace value of node doc("TP1/club.xml")//concours[@id="CO2"]/@coefficient
with "2.0"

(: ─────────────────────────────────────────────────────────
   OPÉRATION 3 — SUPPRESSION d'un participant  (1 pt)
   Supprimer le participant M002 du concours CO1.
   Le concours CO1 continue d'exister avec M001 et M003.

   AVANT : CO1 a 3 participants : M001, M002, M003
   APRÈS : CO1 a 2 participants : M001, M003
   ───────────────────────────────────────────────────────── :)

delete node doc("TP1/club.xml")//concours[@id="CO1"]
                                //participant[@membreRef="M002"]
