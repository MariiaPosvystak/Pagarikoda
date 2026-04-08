<?php if (isset($_GET['code'])) {die(highlight_file(__FILE__,1));}?>

<?php
require ("config.php");
global $connect;
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <title>Hinnad pagaritoodetele</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Hinnad pagaritoodetele</h1>
<nav>
    <ul>
        <li>
            <a href="PagariIndex.php">Avaleht</a>
        </li>
        <li>
            <a href="Ostja.php">Hinnad pagaritoodetele</a>
        </li>
        <li>
            <a href="Admin.php">Administraator</a>
        </li>
        <li>
            <a href="galerii.php">Pildigalerii</a>
        </li>
    </ul>
</nav>
<div class="check">
    <?php
$paring=$connect->prepare("SELECT Pealkiri, Hind, Kirjeldus FROM pagarikoda WHERE Avalik=1");
$paring->execute();
$paring->bind_result($nimi, $hind, $kirjeldus);
echo "<table>";
while($paring->fetch()){
    echo "<tr>";
    echo htmlspecialchars($nimi)." : ".htmlspecialchars($hind)."€<br>";
    echo htmlspecialchars($kirjeldus)."<br>";
    echo "</tr>";
}
echo "</table>";
?>
    <br><br>
</div>
<footer>
    Sweet Crust<br>
    Mariia Posvystak
</footer>