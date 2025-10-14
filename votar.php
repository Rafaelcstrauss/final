<?php
require_once 'includes/bdConn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = trim($_POST['numero'] ?? ''); // Pode ser número do candidato ou do partido (para legenda)
    $tipo = $_POST['tipo'] ?? ''; // Usado para votos especiais (branco, nulo, legenda)
    
    try {
        // --- Lógica para Votos Especiais (Branco, Nulo, Legenda) ---
        if ($tipo === 'branco' || $tipo === 'nulo') {
            // 1. Inserir voto BRANCO ou NULO na tabela 'votos'
            $sql = "INSERT INTO votos (tipo) VALUES (:tipo)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':tipo' => $tipo]);
            
            header("Location: index.php?popup=1&voto=" . $tipo);
            exit;

        } elseif ($tipo === 'legenda') {
            // 2. Voto por LEGENDA

            // A. Buscar o idpartido pelo número (assumindo que o número veio no campo 'numero')
            $sql_partido = "SELECT idpartido FROM partido WHERE numero = :numero";
            $stmt_partido = $pdo->prepare($sql_partido);
            $stmt_partido->execute([':numero' => $numero]);
            $partido = $stmt_partido->fetch(PDO::FETCH_ASSOC);

            if (!$partido) {
                header("Location: index.php?popup=1&erro=partido_nao_encontrado");
                exit;
            }
            $idpartido = $partido['idpartido'];

            // B. Inserir o voto por Legenda na tabela 'votos'
            $sql = "INSERT INTO votos (tipo, idpartido) VALUES ('legenda', :idpartido)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':idpartido' => $idpartido]);
            
            header("Location: index.php?popup=1&voto=legenda");
            exit;
        }

        // --- Lógica para Voto em Candidato (Voto Nominal) ---
        
        // Neste modelo, o voto nominal deve ser registrado na tabela 'votos'
        // mas o seu código original atualiza a tabela 'candidato'. Vamos manter a sua lógica de UPDATE
        // na tabela 'candidato' para votos nominais, mas o correto seria usar a tabela 'votos'.

        // Lógica de Voto Nominal (mantida como a sua, atualizando qnd_votos na tabela candidato)
        if (!empty($numero)) {
            $sql = "UPDATE candidato SET qntd_votos = qntd_votos + 1 WHERE numero = :numero";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':numero' => $numero]);
            
            if ($stmt->rowCount() > 0) {
                header("Location: index.php?popup=1&voto=ok");
            } else {
                // Se o número digitado não for de candidato
                header("Location: index.php?popup=1&erro=candidato_nao_encontrado");
            }
            exit;
        }


    } catch (PDOException $e) {
        die("Erro ao votar: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>