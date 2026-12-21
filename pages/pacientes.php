<?php
// ALTERADO — lista de pacientes.
// CORRIGIDO: sobrava um ``` no final do arquivo (aparecia na tela).
// CORRIGIDO: havia dois cabeçalhos e um <header> fora do <html>/<head>.
// CORRIGIDO: o botão "Voltar ao início" agora leva ao painel.
// NOVO: exige login do trabalhador (a página mostra CPF e telefone).

session_start();

require_once '../config/database.php';
require_once '../includes/funcoes.php';
require_once '../includes/auth.php';

// Buscar todos os pacientes
$sql = "SELECT
            p.id_paciente,
            p.nome,
            p.cpf,
            p.telefone,
            p.data_nascimento,
            COUNT(s.id_solicitacao) AS total_solicitacoes

        FROM pacientes p

        LEFT JOIN solicitacoes s
            ON p.id_paciente = s.id_paciente

        GROUP BY
            p.id_paciente,
            p.nome,
            p.cpf,
            p.telefone,
            p.data_nascimento

        ORDER BY p.nome";

$pacientes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pacientes cadastrados | Caminhos SUS</title>

  <?php require __DIR__ . '/../includes/estilo.php'; ?>
</head>

<body>

<main class="container">

    <?php
    $subtitulo = 'Pacientes cadastrados';
    require '../includes/cabecalho.php';
    ?>

    <section class="acoes">
        <a href="novo_paciente.php" class="botao">+ Novo paciente</a>
        <a href="dashboard.php" class="botao">Voltar ao painel</a>
    </section>

    <section class="tabela-container">

        <h2>Total de pacientes: <?= count($pacientes) ?></h2>

        <table>

            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>Data de nascimento</th>
                    <th>Solicitações</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($pacientes) > 0): ?>

                    <?php foreach ($pacientes as $paciente): ?>

                        <tr>
                            <td><?= e($paciente['nome']) ?></td>

                            <td><?= e($paciente['cpf']) ?></td>

                            <td><?= e($paciente['telefone'] ?? '') ?></td>

                            <td>
                                <?= !empty($paciente['data_nascimento'])
                                    ? date('d/m/Y', strtotime($paciente['data_nascimento']))
                                    : '-' ?>
                            </td>

                            <td><?= (int) $paciente['total_solicitacoes'] ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">Nenhum paciente cadastrado.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </section>

</main>

</body>
</html>