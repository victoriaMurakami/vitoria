<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Vitória Lanches</title>
</head>
<body>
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
    <main>
<?php
if (isset($_GET['pagina'])) {
$pagina = $_GET['pagina'] . '.php';
if (file_exists($pagina)) {
include($pagina);
} else {
echo "<p>Página não encontrada.</p>";
}
} else {
echo "<h2>Bem-vindo à nossa lanchonete!</h2>
<p>Escolha uma opção no menu acima.</p>";
}
?>
</main>
</body>
</html>