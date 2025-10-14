<?php
include 'bdConn.php';

function listarPartidos(){
    global $pdo;
    $sql = "SELECT * FROM partido";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function ListarCandidatos($idpartido){
    global $pdo;
    $sql = "SELECT * FROM candidato WHERE idpartido = :idpartido";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":idpartido" => $idpartido
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>
