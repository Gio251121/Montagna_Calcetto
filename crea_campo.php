<?php

require_once 'CampoDaCalcio.php';


$title = "Calcetto";
if(!empty($_POST)){
    $nome = $_POST["nome"];
    $spettatori = intval($_POST["spettatori"]);
    $url = $_POST["url"];
    //print($nome);
    //print_r($_POST);
    //var_dump($nome, $spettatori, $url);

    $nuovoCampo = new CampoDaCalcio($nome, $spettatori, $url);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=Montagna_Calcetto", "root", "");
        echo "la connesione è riuscita \n";
    }catch(PDOException $e){
        die("Errore di connessione al database: " . $e->getMessage());
    }

    try {
        $sql = "INSERT INTO campi(nome, spettatori, url) values (:nome, :spettatori, :url)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":spettatori", $spettatori);
        $stmt->bindParam(":url", $url);
        $stmt->execute();

        $lastId = $pdo->lastInsertId();
    }catch (PDOException $e){
        if($e->getCode() == 23000){
            echo "Errore nell'inserimento dettagli";
        }
    }

    //print($nuovoCampo);
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?></title>

    <style>
        .label{
            display: inline-block;
            width: 10px;
        }
    </style>
</head>
<body>
<h1><?= $title ?></h1>

    <form action="crea_campo.php" method="Post">
            <div>
                <span class="label">Nome:</span>
                <input type="text" name="nome" style="margin-left: 100px">
            </div>
            <div>
                <span class="label">Spettatori:</span>
                <input type="number" name="spettatori" style="margin-left: 100px">
            </div>
            <div>
                <span class="label">Url:</span>
                <input type="url" name="url" style="margin-left: 100px">
            </div>
            <div>
                <input type="submit" value="Crea" style="width: 100px; height: 30px;margin-left: 100px;margin-top: 30px">
            </div>


    </form>

</body>
</html>
