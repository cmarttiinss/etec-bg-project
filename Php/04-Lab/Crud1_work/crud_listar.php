<?php include 'conexao.php';
    include 'funcoes.php'; ?>
<!doctype HTML>
<html lang="pt-br">
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>Listar Registros</title>
		<link rel="stylesheet" type="text/css" href="style.css"/>
	</head>
	<body>
<?php
    $registros = $cmd->query("select * from tbteste")->fetchAll(PDO::FETCH_ASSOC);

    if (count($registros) > 0)
    {
?>
		<h1>Listar Registros</h1>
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
		<a class="botao_menu" href="index.html">Menu</a>
<?php
    }
    else
    {
        echo "<script>
                window.alert('Não existem registros para exibir!!!');
                location.href='index.html';
              </script>";
    }
?>
	</body>
</html>
