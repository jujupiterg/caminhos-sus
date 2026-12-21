<?php
// ALTERADO — painel do trabalhador.
// NOVO: botão "Concluir" em cada linha; a solicitação concluída sai da tabela
//       principal e vai para a seção "Solicitações concluídas" no fim da página.
// NOVO: botão "Reabrir" na lista de concluídas (desfaz um clique errado).
// NOVO: exige login (includes/auth.php) e grava QUEM fez a alteração no histórico.
// CORRIGIDO: o "Visualizar mais" repetia/pulava linhas quando duas solicitações
//            tinham o mesmo horário; agora há um critério de desempate na ordenação.

session_start();

require_once '../config/database.php';
require_once '../includes/funcoes.php';
require_once '../includes/auth.php';

const POR_PAGINA = 3;

// Token de segurança
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_token'];
$erro = '';


// ======================================
// MUDAR STATUS (atualizar, concluir ou reabrir)
// ======================================

function alterarStatus(PDO $pdo, int $idSolicitacao, string $novoStatus, int $idProfissional): void
{
    $pdo->beginTransaction();

    try {
        // Buscar status atual (trava a linha enquanto alteramos)
        $stmt = $pdo->prepare(
            'SELECT status FROM solicitacoes
             WHERE id_solicitacao = ?
             FOR UPDATE'
        );
        $stmt->execute([$idSolicitacao]);
        $statusAnterior = $stmt->fetchColumn();

        if ($statusAnterior === false) {
            throw new Exception('Solicitação não encontrada.');
        }

        if ($statusAnterior === $novoStatus) {
            throw new Exception('A solicitação já está com este status.');
        }

        $concluindo = ($novoStatus === STATUS_CONCLUIDA);

        // Ao concluir, guarda a data; ao sair de "Concluída", limpa a data
        $stmt = $pdo->prepare(
            'UPDATE solicitacoes
             SET status = ?, data_conclusao = ' . ($concluindo ? 'NOW()' : 'NULL') . '
             WHERE id_solicitacao = ?'
        );
        $stmt->execute([$novoStatus, $idSolicitacao]);

        // Texto que aparece no histórico (inclusive para o paciente)
        if ($concluindo) {
            $tipo = 'Solicitação concluída';
            $descricao = "Solicitação concluída. Status anterior: '$statusAnterior'.";
        } elseif ($statusAnterior === STATUS_CONCLUIDA) {
            $tipo = 'Solicitação reaberta';
            $descricao = "Solicitação reaberta. Novo status: '$novoStatus'.";
        } else {
            $tipo = 'Atualização de status';
            $descricao = "Status alterado de '$statusAnterior' para '$novoStatus'.";
        }

        $stmt = $pdo->prepare(
            'INSERT INTO movimentacoes
             (id_solicitacao, id_profissional, origem, tipo_movimentacao, descricao)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $idSolicitacao,
            $idProfissional,
            'Painel administrativo',
            $tipo,
            $descricao
        ]);

        $pdo->commit();

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($token, $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Token de segurança inválido.');
    }

    $acao = $_POST['acao'] ?? '';
    $idSolicitacao = filter_input(INPUT_POST, 'id_solicitacao', FILTER_VALIDATE_INT);

    $novoStatus = null;
    $retorno = '';

    if ($acao === 'atualizar') {
        $escolhido = $_POST['status'] ?? '';

        if (in_array($escolhido, STATUS_ANDAMENTO, true)) {
            $novoStatus = $escolhido;
            $retorno = 'sucesso';
        }

    } elseif ($acao === 'concluir') {
        $novoStatus = STATUS_CONCLUIDA;
        $retorno = 'concluida';

    } elseif ($acao === 'reabrir') {
        $novoStatus = 'Em análise';
        $retorno = 'reaberta';
    }

    if ($idSolicitacao && $novoStatus !== null) {
        try {
            alterarStatus($pdo, $idSolicitacao, $novoStatus, (int) $_SESSION['profissional_id']);

            header('Location: dashboard.php?' . $retorno . '=1');
            exit;

        } catch (Throwable $e) {
            $erro = 'Não foi possível atualizar a solicitação: ' . $e->getMessage();
        }
    } else {
        $erro = 'Dados inválidos. Tente novamente.';
    }
}


// ======================================
// INDICADORES (uma única consulta)
// ======================================

// Resultado: ['Em análise' => 2, 'Concluída' => 1, ...]
$contagem = $pdo->query(
    'SELECT status, COUNT(*) FROM solicitacoes GROUP BY status'
)->fetchAll(PDO::FETCH_KEY_PAIR);

$concluidas = (int) ($contagem[STATUS_CONCLUIDA] ?? 0);
$emAndamento = (int) array_sum($contagem) - $concluidas;
$aguardando = (int) ($contagem['Aguardando regulação'] ?? 0);
$emAnalise = (int) ($contagem['Em análise'] ?? 0);
$aguardandoAgendamento = (int) ($contagem['Aguardando agendamento'] ?? 0);


// ======================================
// BUSCAR SOLICITAÇÕES
// ======================================

// $concluidas = false -> lista do painel (em andamento)
// $concluidas = true  -> lista das concluídas
function buscarSolicitacoes(PDO $pdo, bool $somenteConcluidas, int $limite, int $offset = 0): array
{
    $filtro = $somenteConcluidas ? "s.status = 'Concluída'" : "s.status <> 'Concluída'";
    $ordem = $somenteConcluidas
        ? 's.data_conclusao DESC, s.id_solicitacao DESC'
        : 's.data_registro DESC, s.id_solicitacao DESC';

    $sql = "SELECT
                s.id_solicitacao,
                s.protocolo,
                s.status,
                s.data_registro,
                s.data_conclusao,
                p.nome AS paciente,
                e.nome AS especialidade,
                u.nome AS unidade

            FROM solicitacoes s

            INNER JOIN pacientes p
                ON s.id_paciente = p.id_paciente

            INNER JOIN especialidades e
                ON s.id_especialidade = e.id_especialidade

            INNER JOIN unidades_saude u
                ON s.id_unidade = u.id_unidade

            WHERE $filtro

            ORDER BY $ordem

            LIMIT :limite OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Linha da tabela principal (em andamento)
function montarLinha(array $s, string $token): string
{
    $id = (int) $s['id_solicitacao'];

    $opcoes = '';
    foreach (STATUS_ANDAMENTO as $status) {
        $selecionado = ($status === $s['status']) ? ' selected' : '';
        $opcoes .= '<option value="' . e($status) . '"' . $selecionado . '>'
                 . e($status) . '</option>';
    }

    $campos = '<input type="hidden" name="csrf_token" value="' . e($token) . '">'
            . '<input type="hidden" name="id_solicitacao" value="' . $id . '">';

    $aviso = "return confirm('Concluir esta solicitação? "
           . "Ela sai do painel principal e vai para a lista de concluídas.');";

    return '<tr>'
        . '<td><a href="historico.php?id=' . $id . '">' . e($s['protocolo']) . '</a></td>'
        . '<td>' . e($s['paciente']) . '</td>'
        . '<td>' . e($s['especialidade']) . '</td>'
        . '<td>' . e($s['unidade']) . '</td>'
        . '<td><span class="status ' . classeStatus($s['status']) . '">' . e($s['status']) . '</span></td>'
        . '<td><div class="acoes-linha">'

        // Formulário 1: trocar o status
        . '<form method="POST" action="dashboard.php">' . $campos
        . '<select name="status">' . $opcoes . '</select>'
        . '<button type="submit" name="acao" value="atualizar">Atualizar</button>'
        . '</form>'

        // Formulário 2: concluir (pede confirmação)
        . '<form method="POST" action="dashboard.php" onsubmit="' . e($aviso) . '">' . $campos
        . '<button type="submit" name="acao" value="concluir" class="botao-claro">Concluir</button>'
        . '</form>'

        . '</div></td>'
        . '</tr>';
}


// Linha da tabela de concluídas
function montarLinhaConcluida(array $s, string $token): string
{
    $id = (int) $s['id_solicitacao'];

    $dataConclusao = !empty($s['data_conclusao'])
        ? date('d/m/Y H:i', strtotime($s['data_conclusao']))
        : '-';

    return '<tr>'
        . '<td><a href="historico.php?id=' . $id . '">' . e($s['protocolo']) . '</a></td>'
        . '<td>' . e($s['paciente']) . '</td>'
        . '<td>' . e($s['especialidade']) . '</td>'
        . '<td>' . e($s['unidade']) . '</td>'
        . '<td>' . e($dataConclusao) . '</td>'
        . '<td>'
        . '<form method="POST" action="dashboard.php">'
        . '<input type="hidden" name="csrf_token" value="' . e($token) . '">'
        . '<input type="hidden" name="id_solicitacao" value="' . $id . '">'
        . '<button type="submit" name="acao" value="reabrir" class="botao-claro">Reabrir</button>'
        . '</form>'
        . '</td>'
        . '</tr>';
}


// ======================================
// "VISUALIZAR MAIS" (AJAX) — só lista as em andamento
// ======================================

if (($_GET['ajax'] ?? '') === 'mais') {

    $offset = filter_input(INPUT_GET, 'offset', FILTER_VALIDATE_INT);

    if (!$offset || $offset < 0) {
        $offset = 0;
    }

    $lista = buscarSolicitacoes($pdo, false, POR_PAGINA, $offset);

    $html = '';
    foreach ($lista as $solicitacao) {
        $html .= montarLinha($solicitacao, $token);
    }

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'html' => $html,
        'temMais' => ($offset + count($lista)) < $emAndamento
    ]);

    exit;
}


// Primeiras solicitações do painel e lista de concluídas (as 20 mais recentes)
$solicitacoes = buscarSolicitacoes($pdo, false, POR_PAGINA, 0);
$listaConcluidas = buscarSolicitacoes($pdo, true, 20, 0);


// ======================================
// MENSAGENS DE SUCESSO (vêm pela URL)
// ======================================

$mensagens = [
    'sucesso'          => 'Status atualizado com sucesso!',
    'concluida'        => 'Solicitação concluída! Ela saiu do painel e está na lista de concluídas, no fim da página.',
    'reaberta'         => 'Solicitação reaberta e devolvida ao painel com o status "Em análise".',
    'nova_solicitacao' => 'Solicitação cadastrada com sucesso!',
    'novo_paciente'    => 'Paciente cadastrado com sucesso!'
];

$mensagemSucesso = '';
foreach ($mensagens as $chave => $texto) {
    if (isset($_GET[$chave])) {
        $mensagemSucesso = $texto;
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Caminhos SUS | Painel administrativo</title>

<?php require __DIR__ . '/../includes/estilo.php'; ?>
</head>

<body>

<main class="container">

    <?php
    $subtitulo = 'Painel de gestão de solicitações';
    require '../includes/cabecalho.php';
    ?>

    <!-- Mensagens -->

    <?php if ($mensagemSucesso): ?>
        <p class="mensagem-sucesso"><?= e($mensagemSucesso) ?></p>
    <?php endif; ?>

    <?php if ($erro): ?>
        <p class="mensagem-erro"><?= e($erro) ?></p>
    <?php endif; ?>


    <!-- Indicadores -->

    <section class="indicadores">

        <div class="card">
            <h3>Em andamento</h3>
            <p><?= $emAndamento ?></p>
        </div>

        <div class="card">
            <h3>Aguardando regulação</h3>
            <p><?= $aguardando ?></p>
        </div>

        <div class="card">
            <h3>Em análise</h3>
            <p><?= $emAnalise ?></p>
        </div>

        <div class="card">
            <h3>Aguardando agendamento</h3>
            <p><?= $aguardandoAgendamento ?></p>
        </div>

    </section>


    <!-- Atalhos -->

    <section class="acoes">
        <a href="novo_paciente.php" class="botao">+ Novo paciente</a>
        <a href="nova_solicitacao.php" class="botao">+ Nova solicitação</a>
        <a href="pacientes.php" class="botao">Ver pacientes</a>
    </section>


    <!-- Tabela principal: só solicitações em andamento -->

    <section class="tabela-container">

        <h2>Solicitações em andamento</h2>

        <table>

            <thead>
                <tr>
                    <th>Protocolo</th>
                    <th>Paciente</th>
                    <th>Especialidade</th>
                    <th>Unidade</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>

            <tbody id="listaSolicitacoes">

                <?php if (count($solicitacoes) > 0): ?>

                    <?php foreach ($solicitacoes as $solicitacao): ?>
                        <?= montarLinha($solicitacao, $token) ?>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">Nenhuma solicitação em andamento.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <?php if ($emAndamento > POR_PAGINA): ?>
            <button type="button" id="btnVerMais">Visualizar mais</button>
        <?php endif; ?>

    </section>


    <!-- Solicitações concluídas (fim da página, recolhível) -->

    <section class="tabela-container">

        <details class="concluidas" <?= isset($_GET['concluida']) ? 'open' : '' ?>>

            <summary>Solicitações concluídas (<?= $concluidas ?>)</summary>

            <?php if (count($listaConcluidas) > 0): ?>

                <table>

                    <thead>
                        <tr>
                            <th>Protocolo</th>
                            <th>Paciente</th>
                            <th>Especialidade</th>
                            <th>Unidade</th>
                            <th>Concluída em</th>
                            <th>Ação</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($listaConcluidas as $solicitacao): ?>
                            <?= montarLinhaConcluida($solicitacao, $token) ?>
                        <?php endforeach; ?>
                    </tbody>

                </table>

                <?php if ($concluidas > count($listaConcluidas)): ?>
                    <p class="nota">
                        Mostrando as <?= count($listaConcluidas) ?> mais recentes.
                    </p>
                <?php endif; ?>

            <?php else: ?>

                <p>Nenhuma solicitação concluída até o momento.</p>

            <?php endif; ?>

        </details>

    </section>

</main>


<!-- JavaScript do "Visualizar mais" -->

<script>

    let offset = <?= POR_PAGINA ?>;
    const porPagina = <?= POR_PAGINA ?>;

    const botao = document.getElementById('btnVerMais');

    if (botao) {

        botao.addEventListener('click', function () {

            botao.disabled = true;
            botao.textContent = 'Carregando...';

            fetch('dashboard.php?ajax=mais&offset=' + offset)

                .then(response => response.json())

                .then(data => {

                    document.getElementById('listaSolicitacoes')
                        .insertAdjacentHTML('beforeend', data.html);

                    offset += porPagina;

                    if (!data.temMais) {
                        botao.remove();
                    } else {
                        botao.disabled = false;
                        botao.textContent = 'Visualizar mais';
                    }

                })

                .catch(error => {

                    console.error(error);

                    botao.disabled = false;
                    botao.textContent = 'Tentar novamente';

                });

        });

    }

</script>

</body>
</html>