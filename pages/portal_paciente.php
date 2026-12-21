<?php
// ALTERADO — portal do paciente.
// CORRIGIDO: o link "Solicitar novo código" apontava para acesso_paciente.php
//            (arquivo que não existe). Agora aponta para acesso.php?aba=paciente.
// NOVO: usa o cabeçalho único e mostra o status com etiqueta colorida
//       (o paciente vê "Concluída" quando o trabalhador conclui).
// A lógica de segurança (sessão de 15 min, limite de tentativas, código
// de 6 dígitos) continua igual.

session_start();

// ======================================
// CONTROLE DE SESSÃO: 15 minutos
// ======================================

$tempoLimite = 15 * 60;
$sessaoExpirada = false;

if (isset($_SESSION['paciente_id'])) {

    if (
        isset($_SESSION['ultima_atividade']) &&
        (time() - $_SESSION['ultima_atividade']) > $tempoLimite
    ) {
        // Encerrar sessão expirada
        $_SESSION = [];
        session_regenerate_id(true);
        $sessaoExpirada = true;

    } else {
        $_SESSION['ultima_atividade'] = time();
    }
}

// Impedir armazenamento de informações privadas no cache
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once '../config/database.php';
require_once '../includes/funcoes.php';

$erro = '';
$solicitacoes = [];

// Criar token de segurança
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// ======================================
// VALIDAR CÓDIGO DE ACESSO
// ======================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo'])) {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {

        $erro = 'Requisição inválida. Atualize a página e tente novamente.';

    } else {

        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        try {

            // Tentativas nos últimos 10 minutos
            $stmt = $pdo->prepare(
                'SELECT COUNT(*)
                 FROM tentativas_acesso
                 WHERE ip_usuario = ?
                   AND data_tentativa >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)'
            );
            $stmt->execute([$ipUsuario]);

            if ((int) $stmt->fetchColumn() >= 5) {

                $erro = 'Limite de tentativas atingido. Aguarde 10 minutos para tentar novamente.';

            } else {

                $codigo = trim($_POST['codigo']);

                if (!preg_match('/^\d{6}$/', $codigo)) {

                    $erro = 'Informe um código válido de seis dígitos.';

                    $stmt = $pdo->prepare('INSERT INTO tentativas_acesso (ip_usuario) VALUES (?)');
                    $stmt->execute([$ipUsuario]);

                } else {

                    // Buscar códigos válidos e não utilizados
                    $codigos = $pdo->query(
                        'SELECT id_codigo, id_paciente, codigo_hash
                         FROM codigos_acesso
                         WHERE expiracao > NOW()
                           AND utilizado_em IS NULL
                         ORDER BY id_codigo DESC'
                    )->fetchAll(PDO::FETCH_ASSOC);

                    $codigoValido = null;

                    foreach ($codigos as $item) {
                        if (password_verify($codigo, $item['codigo_hash'])) {
                            $codigoValido = $item;
                            break;
                        }
                    }

                    if ($codigoValido) {

                        // Marcar código como utilizado
                        $stmt = $pdo->prepare(
                            'UPDATE codigos_acesso
                             SET utilizado_em = NOW()
                             WHERE id_codigo = ?
                               AND utilizado_em IS NULL
                               AND expiracao > NOW()'
                        );
                        $stmt->execute([$codigoValido['id_codigo']]);

                        if ($stmt->rowCount() === 1) {

                            // Limpar tentativas anteriores desse IP
                            $stmt = $pdo->prepare('DELETE FROM tentativas_acesso WHERE ip_usuario = ?');
                            $stmt->execute([$ipUsuario]);

                            // Renovar identificador da sessão e autenticar
                            session_regenerate_id(true);

                            $_SESSION['paciente_id'] = $codigoValido['id_paciente'];
                            $_SESSION['ultima_atividade'] = time();
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                            header('Location: portal_paciente.php');
                            exit;

                        } else {

                            $erro = 'Este código já foi utilizado ou expirou.';
                        }

                    } else {

                        $erro = 'Código inválido ou expirado. Solicite um novo código.';

                        $stmt = $pdo->prepare('INSERT INTO tentativas_acesso (ip_usuario) VALUES (?)');
                        $stmt->execute([$ipUsuario]);
                    }
                }
            }

        } catch (PDOException $e) {

            error_log('Erro ao validar código no portal: ' . $e->getMessage());
            $erro = 'Não foi possível validar o código. Tente novamente.';
        }
    }
}


// ======================================
// BUSCAR SOLICITAÇÕES DO PACIENTE
// ======================================

if (isset($_SESSION['paciente_id'])) {

    $sql = "SELECT
                s.id_solicitacao,
                s.protocolo,
                s.status,
                s.data_registro,
                e.nome AS especialidade,
                u.nome AS unidade

            FROM solicitacoes s

            INNER JOIN especialidades e
                ON s.id_especialidade = e.id_especialidade

            INNER JOIN unidades_saude u
                ON s.id_unidade = u.id_unidade

            WHERE s.id_paciente = ?

            ORDER BY s.data_registro DESC, s.id_solicitacao DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['paciente_id']]);

    $solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portal do paciente | Caminhos SUS</title>

 <?php require __DIR__ . '/../includes/estilo.php'; ?>
</head>

<body>

<main class="container">

    <?php
    $subtitulo = 'Portal do paciente';
    $mostrarUsuario = false;
    require '../includes/cabecalho.php';
    ?>

    <?php if (!isset($_SESSION['paciente_id'])): ?>

        <!-- TELA DE ACESSO -->

        <section class="tabela-container">

            <h2>Consultar solicitações</h2>

            <p>Informe seu código de acesso para acompanhar seus encaminhamentos.</p>

            <form method="POST" action="portal_paciente.php">

                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <label for="codigo">Código de acesso:</label>

                <input
                    type="text"
                    name="codigo"
                    id="codigo"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    placeholder="Digite os seis números"
                    required
                >

                <button type="submit">Acessar portal</button>

            </form>

            <?php if ($erro): ?>
                <p class="mensagem-erro"><?= e($erro) ?></p>
            <?php endif; ?>

            <?php if ($sessaoExpirada): ?>
                <p class="mensagem-erro">
                    Sua sessão expirou por inatividade.
                    Gere um novo código para acessar o portal.
                </p>
            <?php endif; ?>

            <p>
                <a href="acesso.php?aba=paciente">Solicitar novo código</a>
            </p>

        </section>

    <?php else: ?>

        <!-- ÁREA DO PACIENTE -->

        <section class="tabela-container">

            <h2>Minhas solicitações</h2>

            <p>Acompanhe o andamento dos seus encaminhamentos.</p>

            <?php if (count($solicitacoes) > 0): ?>

                <?php foreach ($solicitacoes as $solicitacao): ?>

                    <div class="solicitacao-paciente">

                        <h3>Protocolo: <?= e($solicitacao['protocolo']) ?></h3>

                        <p><strong>Especialidade:</strong> <?= e($solicitacao['especialidade']) ?></p>

                        <p><strong>Unidade de origem:</strong> <?= e($solicitacao['unidade']) ?></p>

                        <p>
                            <strong>Data de registro:</strong>
                            <?= date('d/m/Y', strtotime($solicitacao['data_registro'])) ?>
                        </p>

                        <p>
                            <strong>Status atual:</strong>
                            <span class="status <?= classeStatus($solicitacao['status']) ?>">
                                <?= e($solicitacao['status']) ?>
                            </span>
                        </p>

                        <!-- HISTÓRICO -->

                        <h3>Histórico do encaminhamento</h3>

                        <?php
                        $stmtHistorico = $pdo->prepare(
                            'SELECT origem, tipo_movimentacao, descricao, data_hora
                             FROM movimentacoes
                             WHERE id_solicitacao = ?
                             ORDER BY data_hora ASC, id_movimentacao ASC'
                        );
                        $stmtHistorico->execute([$solicitacao['id_solicitacao']]);
                        $historico = $stmtHistorico->fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <?php if (count($historico) > 0): ?>

                            <ul class="lista-historico">

                                <?php foreach ($historico as $movimentacao): ?>

                                    <li>
                                        <strong><?= e($movimentacao['tipo_movimentacao']) ?></strong>

                                        <p><?= e($movimentacao['descricao']) ?></p>

                                        <small>
                                            <?= date('d/m/Y H:i', strtotime($movimentacao['data_hora'])) ?>
                                            — <?= e($movimentacao['origem']) ?>
                                        </small>
                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php else: ?>

                            <p>Nenhuma movimentação registrada até o momento.</p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Você ainda não possui solicitações registradas.</p>

            <?php endif; ?>

            <!-- SAIR DO PORTAL -->

            <form method="POST" action="sair_portal.php">
                <button type="submit">Sair do portal</button>
            </form>

        </section>

    <?php endif; ?>

</main>

</body>
</html>