<?php

$nome  = $_POST['nome']  ?? '';
$ra    = $_POST['ra']    ?? '';
$email = $_POST['email'] ?? '';
$curso = $_POST['curso'] ?? '';

if (empty($nome) || empty($ra) || empty($email) || empty($curso)) {
    echo "<h2>Erro: Todos os campos devem ser preenchidos</h2>";

    echo '<a href="cadastro.html">Voltar para o formulário</a>';
} 
else {
    echo "<h1>Bem-vindo ao Sistema</h1>";
    
    echo "<p><strong>Desenvolvedor: </strong>$nome</p>";
    echo "<p><strong>RA: </strong>$ra</p>";
    echo "<p><strong>E-mail: </strong>$email</p>";
    echo "<p><strong>Curso: </strong>$curso</p>";
    echo "<br>";
    echo "<h3>Seu acesso ao sistema foi registrado com sucesso!</h3>"; 
}
?>
