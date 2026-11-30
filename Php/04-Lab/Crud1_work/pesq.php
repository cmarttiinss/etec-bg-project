<?php
    include 'conexao.php';
    include 'funcoes.php';

    // Só aceita acesso vindo do formulário de pesquisa
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: crud_pesq.html');
        exit;
    }

    $nome = trim($_POST['txtnome'] ?? '');
    $stmt = $cmd->prepare("select * from tbteste where nome_t like ?");
    $stmt->execute([$nome . '%']);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype HTML>
<html lang="pt-br">
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>Resultado da Pesquisa</title>
		<link rel="stylesheet" type="text/css" href="style.css"/>
	</head>
	<body>
<?php if (count($registros) > 0) { ?>
		<h1>Resultado da Pesquisa</h1>
		<hr/>
		<div class="tabela">
			<table>
				<tr><th colspan="6">Dados Cadastrados</th></tr>
				<tr>
					<th>Código</th>
					<th>Nome</th>
					<th>E-mail</th>
					<th>Senha</th>
					<th>Sexo</th>
					<th>Nascimento</th>
				</tr>
<?php foreach ($registros as $linha) { ?>
				<tr>
					<td><?= h($linha['codi_t']) ?></td>
					<td><?= h($linha['nome_t']) ?></td>
					<td><?= h($linha['emai_t']) ?></td>
					<td><?= h($linha['senh_t']) ?></td>
					<td><?= h($linha['sexo_t']) ?></td>
					<td><?= h($linha['dtna_t']) ?></td>
				</tr>
<?php } ?>
			</table>
		</div>
		<a class="botao_menu" href="crud_pesq.html">Nova Pesquisa</a>
<?php } else { ?>
		<script>
			window.alert('Não existem registros para exibir!!!');
			location.href='crud_pesq.html';
		</script>
<?php } ?>
	</body>
</html>
