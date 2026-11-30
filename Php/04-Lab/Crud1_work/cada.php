<?php
    include 'conexao.php';
    include 'funcoes.php';

    // Só aceita acesso vindo do formulário
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: crud_cada.html');
        exit;
    }

    $vnome = trim($_POST['txtnome']  ?? '');
    $vemai = trim($_POST['txtemail'] ?? '');
    $vsenh = $_POST['txtsenha'] ?? '';
    $vsexo = $_POST['txtsexo']  ?? '';
    $vdtna = ($_POST['txtdata'] ?? '') !== '' ? $_POST['txtdata'] : null;

    try {
        $stmt = $cmd->prepare(
            "insert into tbteste (nome_t, emai_t, senh_t, sexo_t, dtna_t) values (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$vnome, $vemai, $vsenh, $vsexo, $vdtna]);
        $mensagem = 'Dados cadastrados com sucesso!!!';
    } catch (PDOException $e) {
        $mensagem = 'Erro ao cadastrar os dados. Verifique as informações e tente novamente.';
    }

    echo "<script>
            alert(" . js($mensagem) . ");
            location.href='crud_cada.html';
          </script>";
?>
