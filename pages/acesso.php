<?php
session_start();

require_once '../config/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_token'];

$abaAtiva = (isset($_GET['aba']) && $_GET['aba'] === 'paciente') ? 'paciente' : 'trabalhador';

$erroTrabalhador = '';
$erroPaciente = '';
$mensagemPaciente = '';
$codigoGerado = '';
$cpfPreenchido = '';

function escaparAcesso($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($token, $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Requisição inválida.');
    }

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'login_trabalhador') {
        $abaAtiva = 'trabalhador';
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
            $erroTrabalhador = 'Informe um e-mail e uma senha válidos.';
        } else {
            $sql = 'SELECT id_profissional, nome, email, senha_hash, id_unidade
                    FROM profissionais
                    WHERE email = ?
                    LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $profissional = $stmt->fetch();

            if ($profissional && password_verify($senha, $profissional['senha_hash'])) {
                session_regenerate_id(true);
                $_SESSION['profissional_id'] = (int) $profissional['id_profissional'];
                $_SESSION['profissional_nome'] = $profissional['nome'];
                $_SESSION['profissional_unidade'] = (int) $profissional['id_unidade'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: dashboard.php');
                exit;
            }

            $erroTrabalhador = 'E-mail ou senha incorretos.';
        }
    } elseif ($acao === 'gerar_codigo_paciente') {
        $abaAtiva = 'paciente';
        $cpfPreenchido = trim($_POST['cpf'] ?? '');
        $cpf = preg_replace('/\D/', '', $cpfPreenchido);

        if (strlen($cpf) !== 11) {
            $erroPaciente = 'Informe um CPF válido com 11 números.';
        } else {
            $sql = 'SELECT id_paciente, nome FROM pacientes WHERE cpf = ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cpf]);
            $paciente = $stmt->fetch();

            if (!$paciente) {
                $erroPaciente = 'Paciente não encontrado.';
            } else {
                try {
                    $pdo->beginTransaction();

                    $stmt = $pdo->prepare('UPDATE codigos_acesso
                                           SET utilizado_em = NOW()
                                           WHERE id_paciente = ?
                                             AND utilizado_em IS NULL');
                    $stmt->execute([$paciente['id_paciente']]);

                    $codigoGerado = (string) random_int(100000, 999999);
                    $hash = password_hash($codigoGerado, PASSWORD_DEFAULT);

                    $stmt = $pdo->prepare('INSERT INTO codigos_acesso
                                           (id_paciente, codigo_hash, expiracao)
                                           VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))');
                    $stmt->execute([$paciente['id_paciente'], $hash]);

                    $pdo->commit();
                    $mensagemPaciente = 'Código gerado com sucesso. Ele expira em 10 minutos.';
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    error_log('Erro ao gerar codigo no acesso unificado: ' . $e->getMessage());
                    $codigoGerado = '';
                    $erroPaciente = 'Não foi possível gerar o código. Tente novamente.';
                }
            }
        }
    } elseif ($acao === 'validar_codigo_paciente') {
        $abaAtiva = 'paciente';
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        try {
            $sql = 'SELECT COUNT(*)
                    FROM tentativas_acesso
                    WHERE ip_usuario = ?
                      AND data_tentativa >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$ipUsuario]);
            $tentativas = (int) $stmt->fetchColumn();

            if ($tentativas >= 5) {
                $erroPaciente = 'Limite de tentativas atingido. Aguarde 10 minutos para tentar novamente.';
            } else {
                $codigo = trim($_POST['codigo'] ?? '');

                if (!preg_match('/^\d{6}$/', $codigo)) {
                    $erroPaciente = 'Informe um código válido de seis dígitos.';
                    $stmt = $pdo->prepare('INSERT INTO tentativas_acesso (ip_usuario) VALUES (?)');
                    $stmt->execute([$ipUsuario]);
                } else {
                    $sql = 'SELECT id_codigo, id_paciente, codigo_hash
                            FROM codigos_acesso
                            WHERE expiracao > NOW()
                              AND utilizado_em IS NULL
                            ORDER BY id_codigo DESC';
                    $codigos = $pdo->query($sql)->fetchAll();

                    $codigoValido = null;
                    foreach ($codigos as $item) {
                        if (password_verify($codigo, $item['codigo_hash'])) {
                            $codigoValido = $item;
                            break;
                        }
                    }

                    if ($codigoValido) {
                        $pdo->beginTransaction();

                        $stmt = $pdo->prepare('UPDATE codigos_acesso
                                               SET utilizado_em = NOW()
                                               WHERE id_codigo = ?
                                                 AND utilizado_em IS NULL
                                                 AND expiracao > NOW()');
                        $stmt->execute([$codigoValido['id_codigo']]);

                        if ($stmt->rowCount() === 1) {
                            $stmt = $pdo->prepare('DELETE FROM tentativas_acesso WHERE ip_usuario = ?');
                            $stmt->execute([$ipUsuario]);
                            $pdo->commit();

                            session_regenerate_id(true);
                            $_SESSION['paciente_id'] = (int) $codigoValido['id_paciente'];
                            $_SESSION['ultima_atividade'] = time();
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                            header('Location: portal_paciente.php');
                            exit;
                        }

                        $pdo->rollBack();
                        $erroPaciente = 'Este código já foi utilizado ou expirou.';
                    } else {
                        $erroPaciente = 'Código inválido ou expirado. Solicite um novo código.';
                        $stmt = $pdo->prepare('INSERT INTO tentativas_acesso (ip_usuario) VALUES (?)');
                        $stmt->execute([$ipUsuario]);
                    }
                }
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Erro ao validar codigo no acesso unificado: ' . $e->getMessage());
            $erroPaciente = 'Não foi possível validar o código. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso | Caminhos SUS</title>
    <?php require __DIR__ . '/../includes/estilo.php'; ?>
    <style>
        .abas-acesso {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }

        .aba-btn {
            background: #eef2f5;
            color: #263238;
            border: 1px solid #cbd5e1;
        }

        .aba-btn[aria-selected="true"] {
            background: #075b50;
            color: #ffffff;
            border-color: #075b50;
        }

        .painel-aba[hidden] {
            display: none;
        }

        .bloco-secundario {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .codigo-destaque {
            font-size: 1.75rem;
            letter-spacing: 0.2em;
            margin: 8px 0;
        }
    </style>
</head>
<body>
<main class="container">
    <header class="cabecalho">
        <div class="marca-header">
            <svg class="logo-estetoscopio" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <path d="M9 5v7a7 7 0 0 0 14 0V5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                <path d="M9 5h3M20 5h3" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                <path d="M16 19v4.5a5 5 0 0 0 10 0V19" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                <circle cx="26" cy="17" r="2.5" stroke="currentColor" stroke-width="2.2"/>
            </svg>
            <div>
                <h1>Caminhos SUS</h1>
                <p>Entrada unificada para equipes de saúde e pacientes</p>
            </div>
        </div>
        <svg class="caminho-trilha" viewBox="0 0 1200 10" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 5 C 240 5, 320 1, 560 5 S 920 9, 1200 5" />
        </svg>
    </header>

    <section class="formulario">
        <div class="abas-acesso" role="tablist" aria-label="Tipo de acesso">
            <button
                type="button"
                class="aba-btn"
                id="tab-trabalhador"
                role="tab"
                aria-selected="<?= $abaAtiva === 'trabalhador' ? 'true' : 'false' ?>"
                aria-controls="painel-trabalhador"
            >
                Área do trabalhador
            </button>
            <button
                type="button"
                class="aba-btn"
                id="tab-paciente"
                role="tab"
                aria-selected="<?= $abaAtiva === 'paciente' ? 'true' : 'false' ?>"
                aria-controls="painel-paciente"
            >
                Área do paciente
            </button>
        </div>

        <div
            id="painel-trabalhador"
            class="painel-aba"
            role="tabpanel"
            aria-labelledby="tab-trabalhador"
            <?= $abaAtiva !== 'trabalhador' ? 'hidden' : '' ?>
        >
            <h2>Entrar como trabalhador</h2>
            <p>Acesse o painel de regulação, cadastro de pacientes e movimentações.</p>

            <?php if ($erroTrabalhador): ?>
                <p class="mensagem-erro"><?= escaparAcesso($erroTrabalhador) ?></p>
            <?php endif; ?>

            <form method="POST" action="acesso.php?aba=trabalhador">
                <input type="hidden" name="csrf_token" value="<?= escaparAcesso($token) ?>">
                <input type="hidden" name="acao" value="login_trabalhador">

                <label for="email">E-mail institucional:</label>
                <input type="email" id="email" name="email" required autocomplete="username">

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required autocomplete="current-password">

                <button type="submit">Entrar no painel</button>
            </form>
        </div>

        <div
            id="painel-paciente"
            class="painel-aba"
            role="tabpanel"
            aria-labelledby="tab-paciente"
            <?= $abaAtiva !== 'paciente' ? 'hidden' : '' ?>
        >
            <h2>Acompanhar solicitações</h2>
            <p>Valide um código de 6 dígitos para abrir o portal ou gere um novo pelo CPF.</p>

            <?php if ($erroPaciente): ?>
                <p class="mensagem-erro"><?= escaparAcesso($erroPaciente) ?></p>
            <?php endif; ?>

            <?php if ($mensagemPaciente): ?>
                <div class="mensagem-sucesso">
                    <p><?= escaparAcesso($mensagemPaciente) ?></p>
                    <?php if ($codigoGerado): ?>
                        <p class="codigo-destaque"><?= escaparAcesso($codigoGerado) ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="acesso.php?aba=paciente">
                <input type="hidden" name="csrf_token" value="<?= escaparAcesso($token) ?>">
                <input type="hidden" name="acao" value="validar_codigo_paciente">

                <label for="codigo">Código de acesso (6 dígitos):</label>
                <input
                    type="text"
                    id="codigo"
                    name="codigo"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    placeholder="000000"
                    required
                >

                <button type="submit">Acessar portal do paciente</button>
            </form>

            <div class="bloco-secundario">
                <h3>Ainda não tem código ativo?</h3>
                <form method="POST" action="acesso.php?aba=paciente">
                    <input type="hidden" name="csrf_token" value="<?= escaparAcesso($token) ?>">
                    <input type="hidden" name="acao" value="gerar_codigo_paciente">

                    <label for="cpf">CPF do paciente:</label>
                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        maxlength="14"
                        value="<?= escaparAcesso($cpfPreenchido) ?>"
                        placeholder="Digite o CPF"
                        required
                    >

                    <button type="submit">Gerar código de acesso</button>
                </form>
            </div>
        </div>
    </section>
</main>

<script>
    const tabTrabalhador = document.getElementById('tab-trabalhador');
    const tabPaciente = document.getElementById('tab-paciente');
    const painelTrabalhador = document.getElementById('painel-trabalhador');
    const painelPaciente = document.getElementById('painel-paciente');

    function ativarAba(alvo) {
        const ehPaciente = alvo === 'paciente';

        tabTrabalhador.setAttribute('aria-selected', ehPaciente ? 'false' : 'true');
        tabPaciente.setAttribute('aria-selected', ehPaciente ? 'true' : 'false');

        painelTrabalhador.hidden = ehPaciente;
        painelPaciente.hidden = !ehPaciente;
    }

    tabTrabalhador.addEventListener('click', () => ativarAba('trabalhador'));
    tabPaciente.addEventListener('click', () => ativarAba('paciente'));
</script>
</body>
</html>