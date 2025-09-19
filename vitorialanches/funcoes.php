<?php

require_once 'conexao.php';

// Função para cadastrar cliente
function CadastrarCliente($nome, $telefone, $endereco) {
    global $conn;
    $sql = "INSERT INTO tb_cliente (tb_cliente_nome, tb_cliente_tel, tb_cliente_endereco, tb_cliente_num)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nome, $telefone, $endereco, $numero);
    return $stmt->execute();
}
 
// Função para cadastrar usuário
function CadastrarUsuario($nome, $senha, $tipo = 'cliente') {
    global $conn;
    $sql = "INSERT INTO tb_usuario (tb_usuario_nome, tb_usuario_senha, tb_usuario_tipo)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $senha, $tipo);
    return $stmt->execute();
}
 
// Função para login
function LoginUsuario($nome, $senha) {
    global $conn;
    $sql = "SELECT * FROM tb_usuario WHERE tb_usuario_nome = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nome);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['tb_usuario_senha'])) {
            $_SESSION['usuario'] = $nome;
            $_SESSION['tipo'] = $user['tb_usuario_tipo'];
            return true;
        }
    }
    return false;
}

?>