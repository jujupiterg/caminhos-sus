<?php
// ALTERADO — cadastro de paciente.
// CORRIGIDO: havia dois cabeçalhos e um <header> fora do <html>/<head>.
// NOVO: exige login do trabalhador.
// A lógica de validação e gravação continua a mesma.

session_start();

require_once '../config/database.php';
require_once '../includes/funcoes.php';
require_once '../includes/auth.php';

// Criar token de segurança
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagemSucesso = '';
$mensagemErro = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validar token CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Requisição inválida.');
    }

    // Receber dados
    $nome = trim($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $dataNascimento = $_POST['data_nascimento'] ?? '';

    // Validar campos
    if ($nome === '' || $cpf === '' || $telefone === '' || $dataNascimento === '') {

        $mensagemErro = 'Preencha todos os campos.';

    } elseif (strlen($cpf) !== 11) {

        $mensagemErro = 'O CPF deve conter 11 números.';

    } else {

        // Validar data
        $data = DateTime::createFromFormat('!Y-m-d', $dataNascimento);

        if (
            !$data ||
            $data->format('Y-m-d') !== $dataNascimento ||
            $data > new DateTime('today')
        ) {

            $mensagemErro = 'Informe uma data de nascimento válida.';

        } else {

            try {

                // Verificar CPF existente
                $consulta = $pdo->prepare('SELECT id_paciente FROM pacientes WHERE cpf = ?');
                $consulta->execute([$cpf]);

                if ($consulta->fetch()) {

                    $mensagemErro = 'Este CPF já está cadastrado.';

                } else {

                    // Inserir paciente
                    $sql = $pdo->prepare("
                        INSERT INTO pacientes
                        (cpf, nome, telefone, data_nascimento)
                        VALUES (?, ?, ?, ?)
                    ");

                    $sql->execute([$cpf, $nome, $telefone, $dataNascimento]);

                    $mensagemSucesso = 'Paciente cadastrado com sucesso!';

                    // Novo token após cadastro
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }

            } catch (PDOException $erro) {

                if ($erro->getCode() == '23000') {
                    $mensagemErro = 'Este CPF já está cadastrado.';
                } else {
                    error_log('Erro ao cadastrar paciente: ' . $erro->getMessage());
                    $mensagemErro = 'Erro ao cadastrar paciente.';
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Caminhos SUS | Novo Paciente</title>

<?php require __DIR__ . '/../includes/estilo.php'; ?>
</head>

<body>

<main class="container">

    <?php
    $subtitulo = 'Cadastro de pacientes';
    require '../includes/cabecalho.php';
    ?>

    <section class="formulario">

        <h2>Novo paciente</h2>

        <?php if ($mensagemSucesso): ?>
            <p class="mensagem-sucesso"><?= e($mensagemSucesso) ?></p>
        <?php endif; ?>

        <?php if ($mensagemErro): ?>
            <p class="mensagem-erro"><?= e($mensagemErro) ?></p>
        <?php endif; ?>

        <form method="POST" action="">

            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <label for="nome">Nome completo:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="cpf">CPF:</label>
            <input type="text" id="cpf" name="cpf" maxlength="14" required>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" required>

            <label for="data_nascimento">Data de nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento" required>

            <button type="submit">Cadastrar paciente</button>

        </form>

        <a href="dashboard.php" class="link-voltar">← Voltar ao painel de gestão</a>

    </section>

</main>

</body>
</html>