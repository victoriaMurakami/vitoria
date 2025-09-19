<?php
include("funcoes.php");
 
if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
 
    if (loginUsuario($nome, $senha)) {
        header("Location: inicio.php");
        exit;
    } else {
        echo "<p>Usuário ou senha incorretos. Faça cadastro se ainda não tiver.</p>";
    }
}
?>

<main class="login-page">
    <div class="login-container">
        <!-- Lado direito com formulário -->
        <div class="login-right">
            <h3>LOGIN</h3>

            <form class="login-form" method="post">
                <label for="nome">Nome de Usuário:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>

                <button type="submit">Entrar</button>
            </form>

            <p class="signup-link">Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
        </div>
    </div>
</main>