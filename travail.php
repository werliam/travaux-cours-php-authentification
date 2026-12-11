<?php
require "formatage/header.php";
require "class/Plateforme.php";
require "class/Dispo.php";
require "BD/bd.php";

$plateforme = new Plateforme(bd());
$dispo = new Dispo(bd());

$travailSelectionner = $plateforme->travail($_GET['travail']) ?? null;
if (!$travailSelectionner) {
    header('Location: index.php');
    exit;
}
$creneaux = $plateforme->creneaux($_GET['travail']);

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomUser = $_POST['nom'] ?? '';
    $creneauxCocher = $_POST['creneaux'] ?? [];

    if ($nomUser === "") {
        $erreurs[] = "un nom est obligatoir pour continuer";
    }
    if (empty($creneauxCocher)) {
        $erreurs[] = "vous devez cocher au moin un creneaux";
    }
    if (array_diff($creneauxCocher, array_column($creneaux, 'id'))) {
        $erreurs[] = "Créneau invalide.";
    }

    if (empty($erreurs)) {
        $dispo->remplaceDispoUnEtudiantPourTravail($travailSelectionner['id'], $nomUser, $creneauxCocher);
        $_SESSION['etudiant'] = $nomUser;
        header('Location: travail.php?travail=' . $travailSelectionner['id']);
        exit;
    }

}


echo "<ul>";
echo '<li>' . htmlspecialchars($travailSelectionner['titre']) . '</li>';
echo '<li>' . htmlspecialchars($travailSelectionner['description']) . '</li>';
echo '<li>' . htmlspecialchars($travailSelectionner['type']) . '</li>';
echo '<li>' . htmlspecialchars($travailSelectionner['disponible']) . '</li>';
echo '<li>' . htmlspecialchars($travailSelectionner['remise']) . '</li>';
echo '<li>' . htmlspecialchars($travailSelectionner['ouvert'] ? 'ouvert' : 'fermé') . '</li>';
echo "</ul>";

?>
<form method="post">
    <?php
    foreach ($creneaux as $creneau) {
        echo '<input type="checkbox" id="' . htmlspecialchars($creneau['id']) . '" name="creneaux[]" value="' . htmlspecialchars($creneau['id']) . '">';
        echo '<label for="' . htmlspecialchars($creneau['id']) . '">' . htmlspecialchars($creneau['debut']) . ' ::: ' . htmlspecialchars($creneau['fin']) . ' </label><br>';
    }
    ?>
    <label for="nom">Ton nom :</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_SESSION['etudiant'] ?? '') ?>" required>
    <br>
    <button type="submit">Soumettre</button>
    <?php if (!empty($erreurs)){
        echo '<ul>';
        foreach($erreurs as $erreur){
            echo '<li>'.htmlspecialchars($erreur).'</li>';
        }
        echo '</ul>';
    }?>
</form>

<?php
//<input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
//<label for="vehicle1"> I have a bike</label><br>
// $dispos = $dispo->recupDispoUnTravail($travailSelectionner['id']);
// $disposPourCreneau = [];
// foreach ($dispos as $d) {
//     $disposPourCreneau[$d['creneau_id']][]= $d['etudiant'];
// }

// echo '<h2>grille des dispo</h2>';
// usort($creneaux, function($a, $b) use ($disposPourCreneau) {
//     $countA = count($disposPourCreneau[$a['id']] ?? []);
//     $countB = count($disposPourCreneau[$b['id']] ?? []);
//     return $countB <=> $countA;
// });



require "formatage/footer.php";
?>
