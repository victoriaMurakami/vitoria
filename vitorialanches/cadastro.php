<?php
include("funcoes.php");
 
if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $senha = $_POST['senha'];
 
    if (cadastrarCliente($nome, $telefone, $endereco) && cadastrarUsuario($nome, $senha)) {
        echo "<center>";
        echo "<p>Cadastro realizado com sucesso!</p>";
        echo "<a href='login.php'>Ir para login</a>";
        echo "</center>";
    } else {
        echo "<p>Erro ao cadastrar.</p>";
    }
}
?>

<link rel="stylesheet" href="estilo.css">
<header>
<div class="container">
            <div class="logo">
    <img src="IMG/VITÓRIA LANCHES (1).png" alt="Logo Vitória Lanches">
            </div>

            <nav>
                <a href="inicio.php">INÍCIO</a>
                <a href="inicio.php?pagina=cardapio">CARDÁPIO</a>
                <a href="inicio.php?pagina=fazerpedido">FAZER PEDIDO</a>
                <a href="inicio.php?pagina=login">LOGIN</a>
            </nav>
        </div>
 </header>

<h3>CADASTRO</h3>

<div>
<form method="post">
Nome Completo: <input type="text" name="nome" required><br><br>
Telefone: <input type="" name="" required><br><br>
Endereço: <input type="text" name="senha" required><br><br>
Número: <input type="" name="" required><br><br>


<button type="submit">Fazer Cadastro</button>

</form>
</div>