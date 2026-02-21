<?php
session_start();
require_once '../conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    try {
        $stmt = $conn->prepare("SELECT id, usuario, senha FROM administradores WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultado) {
            if (password_verify($senha, $resultado['senha'])) {
                $_SESSION['admin_logado'] = true;
                $_SESSION['admin_id'] = $resultado['id'];
                header("Location: index.php");
                exit();
            } else {
                header("Location: login.php?error=1");
                exit();
            }
        } else {
            header("Location: login.php?error=1");
            exit();
        }
    } catch(PDOException $e) {
        echo "Erro no banco de dados: " . $e->getMessage();
    }

    $conn = null;
} else {
    header("Location: login.php");
    exit();
}
?>