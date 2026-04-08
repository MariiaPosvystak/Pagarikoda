<?php if (isset($_GET['code'])) {die(highlight_file(__FILE__,1));}
require ('config.php');
global $connect;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Galerii</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Pildigalerii "Sweet Crust"</h1>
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
<div class="main-content">
<div id="menu1">
    <?php
$paring=$connect->prepare("Select Id, Pilt from pagarikoda where Avalik=1");
$paring->execute();
$paring->bind_result($id,$pilt);
echo "<ul>";
while($paring->fetch()){
    echo "<li><a href='?id=$id'><img width='200' src='$pilt' alt='pilt'></a></li>";
}
echo "</ul>";

echo "<br>";
?>
    </div>
    <div id="sisukiht">
        <?php
if(isset($_REQUEST['id'])){
    $paring=$connect->prepare("SELECT Id, Pealkiri, Hind, Kirjeldus, Avalik FROM pagarikoda WHERE Id=?");
    $paring->bind_param("i", $_REQUEST['id']);
    $paring->execute();
    $paring->bind_result($id, $nimi, $hind, $kirjeldus, $avalik);


    if($paring->fetch()){
        echo "<strong>Pagaritoode: </strong>".htmlspecialchars($nimi)."<br>";
        echo "<strong>Hind: </strong>".htmlspecialchars($hind)."<br>";
        echo "<strong>Kirjeldus: </strong>".htmlspecialchars($kirjeldus)."<br>";
        $tekst = $avalik ? 'Näidatud' : 'Peidetud';
        echo "<strong>Staatus: </strong>$tekst<br>";
    }
    if ($paring->error) {
    echo "<div style='color:red'>SQL error: ".$paring->error."</div>";
    }
}?>
    </div>
</div>
</body>
<footer>
    Sweet Crust<br>
    Mariia Posvystak
</footer>
</html>