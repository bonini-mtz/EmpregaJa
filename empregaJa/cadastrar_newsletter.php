<?php
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    if (!empty($email)) {
        // Comando SQL para inserir o e-mail vindo do site
        $sql = "INSERT INTO newsletter (email) VALUES ('$email')";

        if ($conn->query($sql) === TRUE) {
            echo "E-mail cadastrado com sucesso!";
        } else {
            echo "Erro ao cadastrar: " . $conn->error;
        }
    } else {
        echo "Por favor, preencha o campo de e-mail.";
    }
}
$conn->close();
?>