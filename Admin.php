<?php if (isset($_GET['code'])) {die(highlight_file(__FILE__,1));}

require("config.php");
global $connect;
//Lisamine
if (isset($_POST['lisamine'])) {
    if (!empty($_POST['nimi'])) {
        $paring = $connect->prepare("INSERT INTO pagarikoda (Pealkiri, Hind, Kirjeldus, Pilt, Avalik) VALUES (?, ?, ?, ?, ?)");
        $paring->bind_param("ssssi", $_POST['nimi'], $_POST['hind'], $_POST['kirjeldus'], $_POST['pilt'], $_POST['avalik']);
        $paring->execute();
        if ($paring->error) {
            echo "SQL error: " . $paring->error;
        }
        $paring->close();
        header("Location: " . $_SERVER["PHP_SELF"]);
        
    }
}
//Kustutamine
if (isset($_GET["kustutusid"])) {
    $paring = $connect->prepare("DELETE FROM pagarikoda WHERE Id=?");
    $paring->bind_param("i", $_GET["kustutusid"]);
    $paring->execute();
    header("Location: " . $_SERVER["PHP_SELF"]);
    if ($paring->error) {
        echo "SQL error: " . $paring->error;
    }
}
//Muutmine
if (isset($_POST["muutmisid"])) {
    $paring = $connect->prepare("UPDATE pagarikoda SET Pealkiri=?, Hind=?,Kirjeldus=?, Pilt=? WHERE Id=?");
    $paring->bind_param(
    "ssssi",
    $_POST["toode"],
    $_POST["price"],
    $_POST["kirjeldus"],
    $_POST["pilt"],
    $_POST["muutmisid"]);
    $paring->execute();
    header("Location: " . $_SERVER["PHP_SELF"]);
    if ($paring->error) {
        echo "SQL error: " . $paring->error;
    }
}

//Näitamine
if(isset($_REQUEST['naita'])){
    $paring=$connect->prepare("Update pagarikoda SET Avalik=1 WHERE id=?");
    $paring->bind_param('i',$_REQUEST['naita']);
    $paring->execute();
    header("Location:".$_SERVER['PHP_SELF']);
    if ($paring->error) {
        echo "SQL error: " . $paring->error;
    }
}
//Peida
if(isset($_REQUEST['peida'])){
    $paring=$connect->prepare("Update pagarikoda SET Avalik=0 WHERE id=?");
    $paring->bind_param('i',$_REQUEST['peida']);
    $paring->execute();
    header("Location:".$_SERVER['PHP_SELF']); 
    if ($paring->error) {
        echo "SQL error: " . $paring->error;
    }
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>"Sweet Crust" admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Admin "Sweet Crust"</h1>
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
<div id="menu">
    <ul>
        <?php
$kask = $connect->prepare("SELECT Id, Pealkiri FROM pagarikoda");
$kask->bind_result($id, $nimi);
$kask->execute();
while ($kask->fetch()) {
    echo "<li><a href='?id=$id' id='sisu'>" . htmlspecialchars($nimi) . "</a></li>";
}
?>
    </ul>

    <a href="?lisamine=jah" class='submit'>Lisa ...</a>
</div>

<div id="sisukiht">
<?php
if (isset($_GET["id"])) {
    $kask = $connect->prepare(
        "SELECT Id, Pealkiri, Hind, Kirjeldus, Avalik, Pilt FROM pagarikoda WHERE Id = ?");
    $kask->bind_param("i", $_GET["id"]);
    $kask->execute();
    $kask->bind_result($id, $nimi, $hind, $kirjeldus, $avalik, $pilt);

    if ($kask->fetch()) {

        // Kui MUUTMINE
        if (isset($_GET["muutmine"])) {
            ?>
            <form method="post">
                <h2>Pagaritoode muutmine</h2>
                <input type="hidden" name="muutmisid" value="<?=$id?>"/>

                <label>Pagaritoode:</label><br>
                <input type="text" name="toode" value="<?=htmlspecialchars($nimi)?>"><br><br>

                <label>Hind:</label><br>
                <input type="text" name="price" value="<?=htmlspecialchars($hind)?>"><br><br>

                <label>Kirjeldus:</label><br>
                <textarea name="kirjeldus"><?=htmlspecialchars($kirjeldus)?></textarea><br><br>

                <label>Pilt (URL):</label><br>
                <textarea name="pilt"><?=htmlspecialchars($pilt)?></textarea><br><br>

                <input type="submit" value="Muuda">
            </form>
            <?php
        }
        else {
            echo "<h2>" . htmlspecialchars($nimi) . "</h2>";
            echo "Hind: " . htmlspecialchars($hind) . " €<br>";
            $tekst="Näita";
            $seisund="naita";
            $tekstLehel="Peidetud";
            if($avalik==1){
                $tekstLehel='Näidatud';
                $seisund='peida';
                $tekst='Peida';
            }
            echo "Muuda staatus: " ."<a href='?$seisund=$id'>$tekst</a>". "<br>";
            echo "Status: ".$tekstLehel."<br>";
            echo "<div id='kirj'>".$kirjeldus."</div>
            <br><br>";
            echo "<img src='".$pilt."' alt='pilt' height='150'>
            <br><br>";
            echo "<a class='submit' href='?kustutusid=$id'>kustuta</a> ";
            echo "<a class='submit' href='?id=$id&muutmine=jah'>muuda</a>";
        }
    } 
    else {
        echo "Vigased andmed.";
    }
}

// --- Lisamisvorm ---
elseif (isset($_GET['lisamine'])) {
    ?>
    <h2>Lisa uus pagaritoode</h2>

    <form method="post">
        <input type="hidden" name="lisamine" value="jah">

        <label>Pealkiri:</label><br>
        <input type="text" name="nimi"><br><br>

        <label>Hind:</label><br>
        <input type="text" name="hind"><br><br>

        <label>Kirjeldus:</label><br>
        <textarea name="kirjeldus"></textarea><br><br>

        <label>Pildi URL:</label><br>
        <textarea name="pilt"></textarea><br><br>

        <label for="avalik">Staatus: </label>
        <select name='avalik' id='avalik'>
            <option value=''></option>
            <option value='1'>Avalik</option>
            <option value='0'>Peidetud</option>
        </select>
        <input type="submit" value="Sisesta">
    </form>
    <?php
}

?>
</div>
    </div>
</body>
<footer>
    Sweet Crust<br>
    Mariia Posvystak
</footer>
</html>

<?php
$connect->close();
?>