<?php
// ARQUIVO NOVO — cabeçalho verde com o logo, igual para todas as páginas.
// Antes, o mesmo bloco de SVG estava copiado em 5 arquivos.
//
// Como usar (antes do require):
//   $subtitulo = 'Texto embaixo do título';
//   $mostrarUsuario = false;   // opcional: esconde "Olá, nome | Sair"

require_once __DIR__ . '/funcoes.php';

$subtitulo = $subtitulo ?? 'Painel de gestão de solicitações';
$mostrarUsuario = $mostrarUsuario ?? true;
?>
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
            <p><?= e($subtitulo) ?></p>
        </div>

        <?php if ($mostrarUsuario && !empty($_SESSION['profissional_id'])): ?>
            <div class="usuario-header">
                <span>Olá, <?= e($_SESSION['profissional_nome'] ?? '') ?></span>
                <a href="sair_trabalhador.php">Sair</a>
            </div>
        <?php endif; ?>
    </div>

    <svg class="caminho-trilha" viewBox="0 0 1200 10" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 5 C 240 5, 320 1, 560 5 S 920 9, 1200 5" />
    </svg>
</header>