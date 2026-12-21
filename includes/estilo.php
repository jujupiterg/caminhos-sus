<style>
*,
*::before,
*::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --sus-primary: #075b50;
    --sus-primary-dark: #05423a;
    --sus-accent: #5eead4;
    --bg-page: #f4f6f8;
    --bg-surface: #ffffff;
    --text-main: #263238;
    --text-muted: #64748b;
    --border-subtle: #e5e7eb;
}

body {
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
    background: var(--bg-page);
    color: var(--text-main);
    line-height: 1.5;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 28px 24px 48px;
}

header,
.cabecalho {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--sus-primary), var(--sus-primary-dark));
    color: #ffffff;
    padding: 26px 32px 30px;
    border-radius: 12px;
    margin-bottom: 24px;
}

.marca-header {
    display: flex;
    align-items: center;
    gap: 14px;
}

.logo-estetoscopio {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    color: #ffffff;
}

header h1,
.cabecalho h1 {
    font-size: clamp(1.35rem, 2.2vw, 1.75rem);
    margin-bottom: 4px;
    letter-spacing: -0.01em;
}

.cabecalho p,
header p {
    opacity: 0.92;
}

.caminho-trilha {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 10px;
    display: block;
    pointer-events: none;
}

.caminho-trilha path {
    fill: none;
    stroke: var(--sus-accent);
    stroke-width: 2.25;
    stroke-linecap: round;
    stroke-dasharray: 1200;
    stroke-dashoffset: 1200;
    animation: tracar-caminho 1.15s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

@keyframes tracar-caminho {
    to {
        stroke-dashoffset: 0;
    }
}

@media (prefers-reduced-motion: reduce) {
    .caminho-trilha path {
        animation: none;
        stroke-dashoffset: 0;
    }
}

main {
    max-width: 1280px;
    margin: 0 auto;
    padding: 24px 32px;
}

main.container {
    padding: 28px 24px 48px;
}

.indicadores {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.card {
    background: var(--bg-surface);
    padding: 22px 24px;
    border-radius: 12px;
    border: 1px solid var(--border-subtle);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.card h3 {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-muted);
    margin-bottom: 12px;
}

.card p {
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--sus-primary);
    font-variant-numeric: tabular-nums;
}

.tabela,
.tabela-container,
.formulario {
    background: var(--bg-surface);
    padding: 24px;
    border-radius: 12px;
    border: 1px solid var(--border-subtle);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-bottom: 24px;
    overflow-x: auto;
}

.formulario {
    max-width: 640px;
    margin: 0 auto 24px;
}

.tabela h2,
.tabela-container h2,
.formulario h2 {
    font-size: 1.15rem;
    margin-bottom: 18px;
}

.acoes {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 24px;
}

.botao,
button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: var(--sus-primary);
    color: #ffffff;
    text-decoration: none;
    border: none;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.15s ease;
}

.botao:hover,
button:hover {
    background: var(--sus-primary-dark);
}

.botao:active,
button:active {
    transform: translateY(1px);
}

form label {
    display: block;
    font-weight: 600;
    font-size: 0.9rem;
    margin: 14px 0 6px;
}

form input,
form select,
td select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: var(--text-main);
    font-size: 0.95rem;
}

table {
    width: 100%;
    min-width: 620px;
    border-collapse: collapse;
}

th,
td {
    text-align: left;
    padding: 14px 16px;
    border-bottom: 1px solid var(--border-subtle);
    vertical-align: middle;
}

th {
    color: var(--text-muted);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    white-space: nowrap;
}

tbody tr:hover {
    background: #f8fafc;
}

td form {
    display: flex;
    gap: 8px;
    align-items: center;
    min-width: 240px;
}

td select {
    width: auto;
    min-width: 170px;
    padding: 7px 10px;
}

td button {
    padding: 8px 12px;
    font-size: 0.85rem;
    white-space: nowrap;
}

.mensagem-sucesso,
.mensagem-erro {
    padding: 14px 16px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-weight: 500;
}

.mensagem-sucesso {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.mensagem-erro {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.solicitacao-paciente {
    padding: 20px;
    border: 1px solid var(--border-subtle);
    border-left: 4px solid var(--sus-primary);
    border-radius: 10px;
    background: #f8fafc;
    margin-bottom: 18px;
}

.solicitacao-paciente h3 {
    color: var(--sus-primary);
    margin-bottom: 10px;
    font-size: 1.05rem;
}

.solicitacao-paciente p {
    margin-bottom: 6px;
}

.lista-historico {
    list-style: none;
    margin-top: 10px;
    padding-left: 16px;
    border-left: 2px solid #cbd5e1;
}

.lista-historico li {
    position: relative;
    padding: 0 0 14px 12px;
}

.lista-historico li::before {
    content: "";
    position: absolute;
    left: -18px;
    top: 6px;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--sus-primary);
}

.lista-historico small {
    color: var(--text-muted);
}

#btnVerMais {
    margin-top: 16px;
}

@media (max-width: 1024px) {
    .indicadores {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    header,
    .cabecalho {
        padding: 20px 20px 26px;
    }

    main,
    main.container {
        padding: 16px;
    }

    .indicadores {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .tabela,
    .tabela-container,
    .formulario {
        padding: 16px;
    }
}
</style>