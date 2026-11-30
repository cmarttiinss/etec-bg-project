<?php
    include 'conexao.php';
    include 'funcoes.php';

    $script = '';   // JavaScript que será executado no final da página

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bt'])) //se o botão confirma foi clicado
    {
        $vcodi = trim($_POST['txtcodi'] ?? '');

        if ($vcodi != '') //se não está vazio o código escolhido
        {
            // verifica se o código escolhido EXISTE na tabela
            $stmt = $cmd->prepare("select codi_t from tbteste where codi_t = ?");
            $stmt->execute([$vcodi]);

            if ($stmt->fetch())
            {
                $excl = $cmd->prepare("delete from tbteste where codi_t = ?");
                $excl->execute([$vcodi]);
                $script = "alert('Registro excluído com sucesso!!!'); location.href='crud_exclui.php';";
            }
            else
            {
                $script = "alert('Esse código não existe!');
                           document.getElementById('txtcodi').value='';
                           document.getElementById('txtcodi').focus();";
            }
        }
        else
        {
            $script = "alert('Não pode ser vazio. Escolha um código para excluir!!!');
                       document.getElementById('txtcodi').focus();";
        }
    }

    // lista de todos os registros (carregada depois do DELETE para já vir atualizada)
    $registros = $cmd->query("select * from tbteste")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype HTML>
<html lang="pt-br">
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>Deletar Registros</title>
		<link rel="stylesheet" type="text/css" href="style.css"/>
	</head>
	<body>
		<h1>Excluir Registros</h1>
		<hr/>
		<form method="post" action="crud_exclui.php">
			<label for="txtcodi">Código do registro a ser apagado:</label>
			<input type="text" name="txtcodi" id="txtcodi"/>
			<br/><br/>
			<input type="submit" name="bt" value="Confirma"/>
			<input type="button" value="Menu" onClick="location.href='index.html'"/>
		</form>

<?php if (count($registros) == 0) { ?>
		<script>
			alert('Não existem registros para excluir!!!');
			location.href='index.html';
		</script>
<?php } else { ?>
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
<?php } ?>

<?php if ($script !== '') { ?>
		<script><?= $script ?></script>
<?php } ?>
	</body>
</html>
