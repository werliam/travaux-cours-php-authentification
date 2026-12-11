<?php
require "formatage/header.php";
require "class/Plateforme.php";
require "BD/bd.php";

$plateforme = new Plateforme(bd());
$coursSelectionner = $_GET['cours'] ?? null;
$cours = $plateforme->cours();
$travaux = $plateforme->travaux();

?>
<form method="get">
    <label for="cours">filtre</label>
    <select name="cours" id="cours">
        <option value=""></option>
        <?php
        foreach ($cours as $cour) {
            echo '<option value="' . htmlspecialchars($cour["id"]) . '">' . htmlspecialchars($cour["titre"]) . '</option>';
        }
        ?>

    </select>
    <button type="submit">Filter</button>
</form>


<?php
$travauxAfficher = $coursSelectionner
    ? array_filter($travaux, fn($tra) => $tra['cours_id'] === $coursSelectionner)
    : $travaux;
echo "<h1>filte des cours:</h1>";
echo "<ul>";
foreach ($travauxAfficher as $tra) {
    //titre, type, date de remis  
    echo '<li><a href="travail.php?travail='. htmlspecialchars($tra['id']).'">' . htmlspecialchars($tra["titre"]) . '   ' . htmlspecialchars($tra["type"]) . '   ' . htmlspecialchars($tra["remise"]) . '</a></li>';
}//<a href="">Accédez à OpenClassrooms</a>
echo "</ul>";

?>



<?php



require "formatage/footer.php";
?>