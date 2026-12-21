<?php
// ALTERADO — cadastro de nova solicitação.
// CORRIGIDO: havia dois cabeçalhos e um <header> fora do <html>/<head>
//            (HTML inválido). Agora usa o cabeçalho único.
// NOVO: exige login e grava QUEM registrou a solicitação no histórico.
// NOVO: especialidades agrupadas por categoria (<optgroup>) e só as ativas.
// CORRIGIDO: não mostra mais a mensagem técnica do erro para o usuário
//            (ela vai para o log do servidor).

session_start();

require_once '../config/database.php';
require_once '../includes/funcoes.php';
require_once '../includes/auth.php';

$mensagemErro = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Buscar opções do banco
$pacientes = $pdo->query("
    SELECT id_paciente, nome
    FROM pacientes
    ORDER BY nome
")->fetchAll(PDO::FETCH_ASSOC);

$listaEspecialidades = $pdo->query("
    SELECT id_especialidade, nome, categoria
    FROM especialidades
    WHERE ativo = 1
    ORDER BY categoria, nome
")->fetchAll(PDO::FETCH_ASSOC);

// Agrupa por categoria: ['Exame / Apoio Diagnóstico' => [..., ...], ...]
$especialidadesPorCategoria = [];
foreach ($listaEspecialidades as $especialidade) {
    $especialidadesPorCategoria[$especialidade['categoria']][] = $especialidade;
}

$unidades = $pdo->query("
    SELECT id_unidade, nome
    FROM unidades_saude
    ORDER BY nome
")->fetchAll(PDO::FETCH_ASSOC);


// Processar cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Requisição inválida.');
    }

    $idPaciente = filter_input(INPUT_POST, 'id_paciente', FILTER_VALIDATE_INT);
    $idEspecialidade = filter_input(INPUT_POST, 'id_especialidade', FILTER_VALIDATE_INT);
    $idUnidade = filter_input(INPUT_POST, 'id_unidade', FILTER_VALIDATE_INT);

    if (!$idPaciente || !$idEspecialidade || !$idUnidade) {

        $mensagemErro = 'Preencha todos os campos corretamente.';

    } else {

        try {

            $pdo->beginTransaction();

            // Criar solicitação com protocolo temporário
            $sql = $pdo->prepare("
                INSERT INTO solicitacoes
                (protocolo, id_paciente, id_especialidade, id_unidade, status)
                VALUES (?, ?, ?, ?, ?)
            ");

            $sql->execute([
                'TEMP-' . bin2hex(random_bytes(8)),
                $idPaciente,
                $idEspecialidade,
                $idUnidade,
                'Aguardando regulação'
            ]);

            // Gerar protocolo definitivo (CSUS-ANO-00001)
            $idSolicitacao = (int) $pdo->lastInsertId();

            $protocolo = 'CSUS-' . date('Y') . '-' .
                str_pad((string) $idSolicitacao, 5, '0', STR_PAD_LEFT);

            $atualizarProtocolo = $pdo->prepare("
                UPDATE solicitacoes
                SET protocolo = ?
                WHERE id_solicitacao = ?
            ");

            $atualizarProtocolo->execute([$protocolo, $idSolicitacao]);

            // Registrar movimentação inicial (agora com o profissional logado)
            $historico = $pdo->prepare("
                INSERT INTO movimentacoes
                (id_solicitacao, id_profissional, origem, tipo_movimentacao, descricao)
                VALUES (?, ?, ?, ?, ?)
            ");

            $historico->execute([
                $idSolicitacao,
                (int) $_SESSION['profissional_id'],
                'Painel administrativo',
                'Solicitação registrada',
                'Solicitação criada com status inicial: Aguardando regulação.'
            ]);

            $pdo->commit();

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header('Location: dashboard.php?nova_solicitacao=1');
            exit;

        } catch (Throwable $erro) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Erro ao cadastrar solicitação: ' . $erro->getMessage());

            $mensagemErro = 'Não foi possível cadastrar a solicitação. Tente novamente.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Caminhos SUS | Nova Solicitação</title>

<?php require __DIR__ . '/../includes/estilo.php'; ?>
</head>

<body>

<main class="container">

    <?php
    $subtitulo = 'Cadastro de solicitações';
    require '../includes/cabecalho.php';
    ?>

    <section class="formulario">

        <h2>Nova solicitação</h2>

        <?php if ($mensagemErro): ?>
            <p class="mensagem-erro"><?= e($mensagemErro) ?></p>
        <?php endif; ?>

        <form method="POST" action="">

            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <label for="id_paciente">Paciente:</label>

            <select name="id_paciente" id="id_paciente" required>
                <option value="">Selecione um paciente</option>

                <?php foreach ($pacientes as $paciente): ?>
                    <option value="<?= (int) $paciente['id_paciente'] ?>">
                        <?= e($paciente['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>


            <label for="id_especialidade">Especialidade ou exame:</label>

            <select name="id_especialidade" id="id_especialidade" required>
                <option value="">Selecione uma especialidade</option>

                <?php foreach ($especialidadesPorCategoria as $categoria => $itens): ?>
                    <optgroup label="<?= e($categoria) ?>">
                        <?php foreach ($itens as $item): ?>
                            <option value="<?= (int) $item['id_especialidade'] ?>">
                                <?= e($item['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>


            <label for="id_unidade">Unidade de saúde:</label>

            <select name="id_unidade" id="id_unidade" required>
                <option value="">Selecione uma unidade</option>

                <?php foreach ($unidades as $unidade): ?>
                    <option value="<?= (int) $unidade['id_unidade'] ?>">
                        <?= e($unidade['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>


            <button type="submit">Registrar solicitação</button>

        </form>

        <a href="dashboard.php" class="link-voltar">← Voltar ao painel de gestão</a>

    </section>

</main>

</body>
</html>