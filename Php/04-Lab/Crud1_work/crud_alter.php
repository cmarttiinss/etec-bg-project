<?php
    include 'conexao.php';
    include 'funcoes.php';

    $script = '';   // JavaScript que será executado no final da página
    $dados  = null; // dados do registro consultado

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bt']))
    {
        $vbt   = $_POST['bt'];
        $vcodi = trim($_POST['txtcodi'] ?? '');

        if ($vbt == 'Consultar')
        {
            // verificando se o código escolhido EXISTE
            $stmt = $cmd->prepare("select * from tbteste where codi_t = ?");
            $stmt->execute([$vcodi]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dados)
            {
                $script = "alert('Código inexistente!!!'); location.href='crud_alter.php';";
            }
        }
        else if ($vbt == 'Alterar')
        {
            $vnome = trim($_POST['txtnome'] ?? '');
            $vemai = trim($_POST['txtemai'] ?? '');
            $vsenh = $_POST['txtsenh'] ?? '';
            $vsexo = $_POST['txtsexo'] ?? '';
            $vdtna = ($_POST['txtdtna'] ?? '') !== '' ? $_POST['txtdtna'] : null;

            try {
                $stmt = $cmd->prepare(
                    "update tbteste set nome_t = ?, emai_t = ?, senh_t = ?, sexo_t = ?, dtna_t = ? where codi_t = ?"
                );
                $stmt->execute([$vnome, $vemai, $vsenh, $vsexo, $vdtna, $vcodi]);
                $script = "alert('Registro alterado com sucesso!!!'); location.href='crud_alter.php';";
            } catch (PDOException $e) {
                $script = "alert('Erro ao alterar o registro. Verifique os dados informados.'); location.href='crud_alter.php';";
            }
        }
    }

    // lista de todos os registros (carregada depois do UPDATE para já vir atualizada)
    $registros = $cmd->query("select * from tbteste")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype HTML>
<html lang="pt-br">
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>Alterar Registros</title>
		<link rel="stylesheet" type="text/css" href="style.css"/>
	</head>
	<body>
		<h1>Alterar Registros</h1>
		<hr/>
		<form method="post" action="crud_alter.php">
			<label for="txtcodi">Código do registro a ser alterado</label>
			<input type="text" name="txtcodi" id="txtcodi" required/>
			<br/><br/>
			<label for="txtnome">Nome</label>
			<input type="text" name="txtnome" id="txtnome" maxlength="40" disabled/>
			<br/><br/>
			<label for="txtemai">e-Mail</label>
			<input type="email" name="txtemai" id="txtemai" maxlength="40" disabled/>
			<br/><br/>
			<label for="txtsenh">Senha</label>
			<input type="password" name="txtsenh" id="txtsenh" maxlength="8" disabled/>
			<br/><br/>
			<label>Sexo</label>
			<input type="radio" value="F" name="txtsexo" id="txtsexoF"/>F
			<input type="radio" value="M" name="txtsexo" id="txtsexoM"/>M
			<br/><br/>
			<label for="txtdtna">Nascimento</label>
			<input type="date" name="txtdtna" id="txtdtna" disabled/>
			<br/><br/>
			<input type="submit" name="bt" id="bt" value="Consultar"/>
			<input type="button" value="Menu" onClick="location.href='index.html'"/>
		</form>

<?php if (count($registros) > 0) { ?>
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
<?php } else { ?>
		<script>
			alert('Não existem registros para serem alterados!!!');
			location.href='index.html';
		</script>
<?php } ?>

<?php if ($dados) { ?>
		<script>
			// devolve os dados do registro consultado para os campos da tela
			document.getElementById('txtcodi').value = <?= js($dados['codi_t']) ?>;

			document.getElementById('txtnome').disabled = false;
			document.getElementById('txtnome').value = <?= js($dados['nome_t']) ?>;

			document.getElementById('txtemai').disabled = false;
			document.getElementById('txtemai').value = <?= js($dados['emai_t']) ?>;

			document.getElementById('txtsenh').disabled = false;
			document.getElementById('txtsenh').value = <?= js($dados['senh_t']) ?>;

			if (<?= js($dados['sexo_t']) ?> == 'F')
				document.getElementById('txtsexoF').checked = true;
			else
				document.getElementById('txtsexoM').checked = true;

			document.getElementById('txtdtna').disabled = false;
			document.getElementById('txtdtna').value = <?= js($dados['dtna_t']) ?>;

			document.getElementById('bt').value = 'Alterar';
		</script>
<?php } ?>

<?php if ($script !== '') { ?>
		<script><?= $script ?></script>
<?php } ?>
	</body>
</html>
