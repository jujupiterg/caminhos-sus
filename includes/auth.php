<?php
// ARQUIVO NOVO — exige que o trabalhador esteja logado.
// Use DEPOIS de session_start(). Se não houver login, volta para a tela de acesso.
//
// Antes, qualquer pessoa que soubesse o endereço do dashboard.php
// conseguia abrir o painel (com CPF de pacientes) sem fazer login.

if (empty($_SESSION['profissional_id'])) {
    header('Location: acesso.php?aba=trabalhador');
    exit;
}