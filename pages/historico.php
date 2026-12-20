<?php
// ARQUIVO PREENCHIDO — estava vazio, mas o dashboard já linkava para ele
// (clicar no protocolo dava página em branco).
// Mostra os dados da solicitação e a linha do tempo de movimentações.

session_start();

require_once '../config/database.php';
require_once '../includes/funcoes.php';
require_once '../includes/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$solicitacao = null;
$historico = [];

if ($id) {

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

            WHERE s.id_solicitacao = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($solicitacao) {

        $sql = "SELECT
                    m.origem,
                    m.tipo_movimentacao,
                    m.descricao,
                    m.data_hora,
                    pr.nome AS profissional

                FROM movimentacoes m

                LEFT JOIN profissionais pr
                    ON m.id_profissional = pr.id_profissional

                WHERE m.id_solicitacao = ?

                ORDER BY m.data_hora ASC, m.id_movimentacao ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Histórico da solicitação | Caminhos SUS</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<main class="container">

    <?php
    $subtitulo = 'Histórico da solicitação';
    require '../includes/cabecalho.php';
    ?>

    <section class="tabela-container">

        <?php if (!$solicitacao): ?>

            <h2>Solicitação não encontrada</h2>

            <p>Verifique o endereço ou volte ao painel.</p>

        <?php else: ?>

            <h2>Protocolo <?= e($solicitacao['protocolo']) ?></h2>

            <div class="solicitacao-paciente">

                <p><strong>Paciente:</strong> <?= e($solicitacao['paciente']) ?></p>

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

                <?php if (!empty($solicitacao['data_conclusao'])): ?>
                    <p>
                        <strong>Concluída em:</strong>
                        <?= date('d/m/Y H:i', strtotime($solicitacao['data_conclusao'])) ?>
                    </p>
                <?php endif; ?>

            </div>

            <h2>Movimentações</h2>

            <?php if (count($historico) > 0): ?>

                <ul class="lista-historico">

                    <?php foreach ($historico as $movimentacao): ?>

                        <li>
                            <strong><?= e($movimentacao['tipo_movimentacao']) ?></strong>

                            <p><?= e($movimentacao['descricao']) ?></p>

                            <small>
                                <?= date('d/m/Y H:i', strtotime($movimentacao['data_hora'])) ?>
                                — <?= e($movimentacao['origem']) ?>
                                <?php if (!empty($movimentacao['profissional'])): ?>
                                    (<?= e($movimentacao['profissional']) ?>)
                                <?php endif; ?>
                            </small>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php else: ?>

                <p>Nenhuma movimentação registrada até o momento.</p>

            <?php endif; ?>

        <?php endif; ?>

        <a href="dashboard.php" class="link-voltar">← Voltar ao painel</a>

    </section>

</main>

</body>
</html>