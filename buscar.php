<?php
// Inclui a conexão PDO do projeto TES
require_once 'includes/bdConn.php';

$numero = trim($_GET['numero'] ?? '');

if (empty($numero)) {
    header("Location: index.php?erro=1");
    exit;
}

try {
    /* 🟩 1️⃣ Buscar como CANDIDATO */
    $sql = "SELECT c.nome AS candidato, c.numero, c.foto, p.nome AS partido, p.numero AS numero_partido
            FROM candidato c
            INNER JOIN partido p ON c.idpartido = p.idpartido
            WHERE c.numero = :numero";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':numero' => $numero]);
    $candidato = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($candidato) {
        header("Location: index.php?popup=1&tipo=candidato" .
               "&nome=" . urlencode($candidato['candidato']) .
               "&partido=" . urlencode($candidato['partido']) .
               "&numero=" . urlencode($candidato['numero']) .
               "&foto=" . urlencode($candidato['foto']) .
               "&numero_partido=" . urlencode($candidato['numero_partido']));
        exit;
    }

    /* 🟦 2️⃣ Buscar como PARTIDO */
    $sql = "SELECT nome, numero, foto FROM partido WHERE numero = :numero";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':numero' => $numero]);
    $partido = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($partido) {
        header("Location: index.php?popup=1&tipo=partido" .
               "&nome=" . urlencode($partido['nome']) .
               "&numero=" . urlencode($partido['numero']) .
               "&foto=" . urlencode($partido['foto']));
        exit;
    }

    /* 🟥 3️⃣ Se não achou nada */
    header("Location: index.php?popup=1&erro=1");
    exit;

} catch (PDOException $e) {
    die("Erro na busca: " . $e->getMessage());
}
?>