<?php
$nome = $_POST['nome_usuario'];
$email = $_POST['email_usuario'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cadastro realizado</title>
</head>
<body>
    
    <h2>Cadastro realizado!</h2>
        <p>Nome: <?php echo $nome; ?></p>
        <P>E-mail: <?php echo $email; ?></P>
</body>
</html>