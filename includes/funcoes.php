<?php
// ARQUIVO NOVO — funções e constantes usadas por várias páginas.
// Antes, cada página repetia essas listas e funções.

// Status de uma solicitação que ainda está em andamento (aparecem no painel)
const STATUS_ANDAMENTO = [
    'Aguardando regulação',
    'Em análise',
    'Aguardando agendamento'
];

// Status final: a solicitação sai do painel principal
const STATUS_CONCLUIDA = 'Concluída';

// Protege textos antes de mostrar na tela (evita injeção de HTML/JS)
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Devolve a classe CSS (cor) de cada status
function classeStatus(string $status): string
{
    $classes = [
        'Aguardando regulação'   => 'status-regulacao',
        'Em análise'             => 'status-analise',
        'Aguardando agendamento' => 'status-agendamento',
        'Concluída'              => 'status-concluida'
    ];

    return $classes[$status] ?? 'status-regulacao';
}