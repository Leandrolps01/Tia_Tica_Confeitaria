<?php
require_once 'conexao.php';

try {
    $stmt = $conn->prepare("SELECT nome, preco_fatia, preco_medio, preco_grande, imagem FROM bolos");
    $stmt->execute();
    $bolos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $erro_listar = "Erro ao buscar bolos: " . $e->getMessage();
    $bolos = []; // Garante que $bolos seja um array vazio em caso de erro
}

// Retorna os bolos como um array JSON
header('Content-Type: application/json');
echo json_encode($bolos);
?>