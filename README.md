# 🩺 Caminhos SUS

### Tecnologia para conectar informação, cuidado e transparência.

O **Caminhos SUS** é uma plataforma web desenvolvida para apoiar o acompanhamento e a gestão administrativa de solicitações de encaminhamento para consultas e procedimentos especializados no Sistema Único de Saúde (SUS).

A solução busca facilitar a organização das solicitações, proporcionar maior visibilidade sobre seu andamento e melhorar o acesso às informações tanto para profissionais da saúde quanto para pacientes.

O projeto foi idealizado e desenvolvido individualmente por **Júlia Rodrigues Dani**, no contexto de um hackathon da **Tech Girls**, com o propósito de aplicar a tecnologia na construção de uma solução voltada a desafios da saúde pública.

> **Importante:** O Caminhos SUS é uma solução complementar aos processos existentes. Não substitui sistemas oficiais de regulação, como o SISREG, nem realiza diretamente o agendamento de consultas ou procedimentos.

---

## 💡 O problema

O encaminhamento de pacientes para consultas e procedimentos especializados envolve diferentes etapas administrativas.

Durante esse processo, podem surgir dificuldades como:

- Falta de visibilidade sobre o andamento das solicitações;
- Dificuldade dos pacientes para acompanhar seus encaminhamentos;
- Necessidade de organizar e atualizar informações administrativas;
- Dificuldade para consultar o histórico das movimentações;
- Necessidade de indicadores que auxiliem no acompanhamento das solicitações.

Esses desafios demonstram a importância de ferramentas digitais que contribuam para uma gestão mais organizada, acessível e transparente.

---

## 🎯 A solução

O **Caminhos SUS** centraliza informações administrativas relacionadas aos encaminhamentos em uma plataforma web.

O sistema possui dois ambientes principais:

### 🏥 Área administrativa

Destinada aos profissionais responsáveis pelo acompanhamento e gerenciamento das solicitações.

Permite:

- Cadastrar pacientes;
- Registrar solicitações de encaminhamento;
- Visualizar indicadores administrativos;
- Consultar solicitações cadastradas;
- Atualizar o status dos encaminhamentos;
- Concluir solicitações;
- Consultar o histórico das movimentações.

### 💚 Portal do paciente

Destinado aos pacientes que desejam acompanhar seus encaminhamentos.

Permite:

- Acessar o portal por meio de um código de seis dígitos;
- Consultar as solicitações vinculadas ao paciente;
- Visualizar o número do protocolo;
- Identificar a especialidade solicitada;
- Consultar a unidade de origem;
- Verificar a data de registro;
- Acompanhar o status atual;
- Visualizar o histórico das movimentações.

A proposta é proporcionar maior transparência ao paciente e apoiar a organização das equipes administrativas.

---

## 👥 Público-alvo

O Caminhos SUS foi pensado para dois públicos principais.

### Profissionais e equipes administrativas de saúde

Pessoas responsáveis pelo cadastro, organização e acompanhamento administrativo dos encaminhamentos.

A plataforma oferece recursos para facilitar a visualização das solicitações e o registro de suas movimentações.

### Pacientes do SUS

Pessoas que precisam acompanhar informações relacionadas aos seus encaminhamentos para consultas e procedimentos especializados.

O portal busca oferecer uma maneira mais simples de consultar essas informações.

---

## ⚙️ Funcionalidades

### 🔐 1. Acesso ao sistema

A plataforma possui uma página inicial com duas opções de acesso.

**Área do trabalhador:**

- Login com e-mail institucional e senha;
- Acesso ao painel administrativo.

**Área do paciente:**

- Acesso por código de seis dígitos;
- Opção de geração de código por meio do CPF;
- Entrada no portal de acompanhamento.

### 📊 2. Dashboard administrativo

O painel administrativo reúne informações sobre as solicitações cadastradas.

Apresenta indicadores como:

- Solicitações em andamento;
- Solicitações aguardando regulação;
- Solicitações em análise;
- Solicitações aguardando agendamento.

Também disponibiliza:

- Cadastro de novos pacientes;
- Registro de novas solicitações;
- Consulta de pacientes;
- Listagem de solicitações;
- Atualização de status;
- Conclusão de encaminhamentos;
- Visualização de solicitações concluídas.

Na listagem, os profissionais podem consultar:

- Protocolo;
- Paciente;
- Especialidade;
- Unidade de origem;
- Status atual.

### 📝 3. Gerenciamento de pacientes

O sistema permite cadastrar e consultar pacientes.

Os registros são armazenados no banco de dados MySQL e utilizados para vincular pacientes às solicitações de encaminhamento.

### 🩺 4. Gerenciamento de solicitações

Permite registrar e acompanhar solicitações de encaminhamento para consultas e procedimentos especializados.

Cada solicitação possui um protocolo de identificação.

Os status utilizados pelo sistema são:

1. **Aguardando regulação:** solicitação registrada e aguardando regulação;
2. **Em análise:** solicitação em processo de análise;
3. **Aguardando agendamento:** solicitação aguardando agendamento;
4. **Concluída:** solicitação finalizada no sistema.

A atualização do status é realizada pela área administrativa.

### 📜 5. Histórico de movimentações

As alterações realizadas nas solicitações são registradas automaticamente no banco de dados.

O histórico permite acompanhar:

- Registro inicial da solicitação;
- Alterações de status;
- Conclusão de solicitações;
- Descrição das movimentações;
- Data e horário das alterações;
- Origem da movimentação.

Essa funcionalidade contribui para a rastreabilidade das solicitações e a transparência das informações.

### 👤 6. Portal do paciente

O portal disponibiliza um ambiente específico para acompanhamento dos encaminhamentos.

Após acessar o sistema por meio de um código de seis dígitos, o paciente pode consultar suas solicitações.

Cada solicitação apresenta:

- Número do protocolo;
- Especialidade solicitada;
- Unidade de origem;
- Data de registro;
- Status atual;
- Histórico das movimentações.

O histórico apresenta os registros das alterações, incluindo datas, horários e descrições.

O objetivo é proporcionar maior visibilidade sobre o andamento dos encaminhamentos.

---

## 🛠️ Tecnologias utilizadas

O Caminhos SUS foi desenvolvido utilizando as seguintes tecnologias:

| Tecnologia | Aplicação |
|------------|-----------|
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| JavaScript | Interações na interface |
| PHP | Processamento e lógica do sistema |
| MySQL | Banco de dados relacional |
| Apache | Servidor web |

### Ferramentas de desenvolvimento

- **Visual Studio Code:** desenvolvimento e edição do código;
- **MySQL Workbench:** gerenciamento do banco de dados;
- **GitHub:** versionamento e disponibilização do projeto;
- **HostGator:** hospedagem prevista para publicação.

### 🤖 Ferramentas de inteligência artificial

Durante o desenvolvimento do Caminhos SUS, foram utilizadas ferramentas de inteligência artificial como apoio ao processo de aprendizagem, planejamento, programação, resolução de problemas e documentação.

**Ferramentas utilizadas:**

- **Microsoft Copilot:** apoio à organização do projeto, documentação, orientações técnicas e preparação das entregas.
<<<<<<< HEAD
- **Claude:** apoio ao aperfeiçoamento de css
- **ChatGPT:** estruturação de demandas
- **Gemini:** apoio quanto à hospedagem
=======
- **[Adicionar outras ferramentas de IA utilizadas e suas finalidades.]**
>>>>>>> ecc55f6 (style: atualiza estilo.css)

As ferramentas de inteligência artificial foram utilizadas como recursos auxiliares ao desenvolvimento.

A concepção da solução, as decisões sobre as funcionalidades, a integração dos componentes e a validação do projeto permaneceram sob responsabilidade da desenvolvedora.

---

## 📂 Estrutura do projeto

```text
caminhos-sus/
│
├── banco/
│   ├── migracao.sql
│   ├── migracao_parte2.sql
│   └── caminhos_sus_demo_final.sql
│
├── config/
│   └── database.example.php
│
├── css/
│   └── style.css
│
├── includes/
│   ├── auth.php
│   ├── cabecalho.php
│   └── funcoes.php
│
├── js/
│   └── style.js
│
├── migracao/
│   └── migracao.sql
│
├── pages/
│   ├── acesso.php
│   ├── dashboard.php
│   ├── historico.php
│   ├── nova_solicitacao.php
│   ├── novo_paciente.php
│   ├── pacientes.php
│   ├── portal_paciente.php
│   ├── sair_portal.php
│   └── sair_trabalhador.php
│
├── .gitignore
├── README.md
└── index.php
```

A estrutura organiza as páginas, os arquivos de estilo, os scripts, as configurações e os recursos relacionados ao banco de dados.

**Observação:** arquivos locais com credenciais e backups completos não são disponibilizados no repositório público.

---

## 🗄️ Banco de dados

O Caminhos SUS utiliza **MySQL** para armazenar as informações necessárias ao funcionamento da aplicação.

O banco de dados possui oito tabelas principais:

| Tabela | Finalidade |
|--------|------------|
| `pacientes` | Armazenamento dos cadastros de pacientes |
| `profissionais` | Informações dos profissionais cadastrados |
| `unidades_saude` | Cadastro das unidades de saúde |
| `especialidades` | Especialidades e procedimentos disponíveis |
| `solicitacoes` | Registro dos encaminhamentos |
| `movimentacoes` | Histórico das alterações |
| `codigos_acesso` | Gerenciamento dos códigos de acesso |
| `tentativas_acesso` | Registro de tentativas de acesso |

### Banco de demonstração

O projeto disponibiliza um script SQL para demonstração:

`banco/caminhos_sus_demo_final.sql`

Esse arquivo contém a estrutura do banco e registros fictícios para testar as funcionalidades.

A versão de demonstração foi validada em um banco separado, com os seguintes registros:

| Informação | Quantidade |
|------------|------------|
| Unidades de saúde | 3 |
| Especialidades e procedimentos | 40 |
| Pacientes fictícios | 5 |
| Profissionais fictícios | 3 |
| Solicitações | 8 |
| Movimentações | 17 |
| Registros de códigos de acesso | 0 |
| Tentativas de acesso | 0 |

Os profissionais presentes no banco de demonstração possuem autenticação desativada, sem reutilização dos hashes de autenticação do ambiente original.

---

## 💻 Como executar o projeto

### Pré-requisitos

Para executar o Caminhos SUS localmente, é necessário possuir:

- PHP com suporte a PDO MySQL;
- MySQL;
- Apache;
- Navegador web;
- Ambiente configurado para executar aplicações PHP.

### 1. Obter o projeto

Clone o repositório:

```bash
git clone https://github.com/jujupiterg/caminhos-sus.git
```

### 2. Configurar o servidor

Coloque a pasta do projeto no diretório configurado para servir aplicações PHP.

No ambiente Linux utilizado durante o desenvolvimento, o projeto está localizado em:

```text
/var/www/html/caminhos-sus
```

### 3. Criar o banco de dados

Acesse o MySQL e execute:

```sql
CREATE DATABASE caminhos_sus
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 4. Importar os dados de demonstração

No terminal, dentro da pasta principal do projeto, execute:

```bash
mysql -u root -p caminhos_sus < banco/caminhos_sus_demo_final.sql
```

Esse comando importa a estrutura e os dados fictícios de demonstração.

**Atenção:** utilize um banco vazio destinado à instalação. O script contém comandos de recriação de tabelas e não deve ser executado sobre um banco com dados que precisam ser preservados.

### 5. Configurar a conexão

Na pasta `config`, copie:

```text
database.example.php
```

E renomeie a cópia para:

```text
database.php
```

Abra o arquivo e configure:

- Host do banco;
- Nome do banco;
- Usuário MySQL;
- Senha MySQL.

O arquivo `database.php` contém configurações locais e não deve ser enviado ao GitHub.

### 6. Iniciar os serviços

Certifique-se de que Apache e MySQL estejam em execução.

### 7. Acessar a aplicação

Abra o navegador e acesse:

```text
http://localhost/caminhos-sus/
```

### Observação sobre autenticação

O banco de demonstração não disponibiliza credenciais administrativas funcionais.

Para utilizar as funcionalidades que exigem autenticação, é necessário configurar uma conta administrativa de teste com um hash de senha válido, compatível com a autenticação implementada no sistema.

---

## 🔐 Segurança e privacidade

Por lidar com informações relacionadas à saúde, o Caminhos SUS considera a importância da proteção dos dados e do controle de acesso.

A plataforma possui ambientes diferenciados para trabalhadores e pacientes.

Entre os recursos identificados no projeto estão:

- Autenticação para acesso administrativo;
- Acesso do paciente por código;
- Armazenamento de hashes de autenticação;
- Registro de movimentações;
- Separação entre configurações locais e arquivos públicos.

O repositório disponibiliza um banco de demonstração com dados fictícios e sem credenciais de autenticação existentes.

> **Aviso:** O Caminhos SUS é um protótipo desenvolvido em contexto de hackathon. Não é um sistema homologado para utilização com dados reais de pacientes.

Antes de qualquer utilização em ambiente real, seriam necessárias avaliações adicionais de segurança, privacidade e conformidade com a Lei Geral de Proteção de Dados Pessoais (LGPD).

---

## 🌱 Impacto esperado

O Caminhos SUS busca demonstrar como a tecnologia pode contribuir para melhorar processos administrativos relacionados à saúde pública.

Entre os benefícios esperados estão:

- Maior organização das informações;
- Melhor acompanhamento dos encaminhamentos;
- Mais transparência para os pacientes;
- Maior rastreabilidade das movimentações;
- Apoio à gestão administrativa;
- Melhoria da experiência de acompanhamento.

A proposta valoriza a tecnologia como ferramenta de apoio aos serviços públicos e às pessoas que dependem deles.

---

## 🚀 Contexto do projeto

O Caminhos SUS foi desenvolvido para um **hackathon da Tech Girls**.

O desafio representa uma oportunidade de aplicar conhecimentos de desenvolvimento web, banco de dados e experiência do usuário na construção de uma solução voltada a um problema social.

O projeto possui uma versão funcional com:

- Banco de dados estruturado;
- Dashboard administrativo;
- Cadastro de pacientes;
- Registro de solicitações;
- Indicadores administrativos;
- Atualização de status;
- Histórico de movimentações;
- Portal do paciente;
- Controle de acesso;
- Testes das funcionalidades.

A solução foi desenvolvida como um protótipo demonstrativo, utilizando dados fictícios.

---

## 👩‍💻 Desenvolvedora

### Júlia Rodrigues Dani

**Idealização e desenvolvimento integral do Caminhos SUS.**

Projeto individual desenvolvido para o hackathon da Tech Girls.

Responsável por:

- Concepção e planejamento da solução;
- Estruturação do banco de dados;
- Desenvolvimento das funcionalidades;
- Implementação das interfaces;
- Integração entre PHP e MySQL;
- Testes e validação;
- Documentação e preparação da apresentação.

---

## 🌐 Demonstração

**Repositório GitHub:**

https://github.com/jujupiterg/caminhos-sus

**Acesso à plataforma:**

<<<<<<< HEAD
[em andamento]
=======
[Adicionar link após publicação na HostGator]
>>>>>>> ecc55f6 (style: atualiza estilo.css)

---

## 💚 Visão do projeto

O acesso à informação é uma parte importante da experiência de cuidado.

Com o Caminhos SUS, a proposta é demonstrar como soluções digitais podem aproximar pacientes das informações sobre seus encaminhamentos e apoiar o trabalho das equipes administrativas.

O projeto busca contribuir para uma experiência mais organizada, transparente e acessível no acompanhamento das solicitações.

### 🩺 Caminhos SUS

<<<<<<< HEAD
**Tecnologia para conectar informação, cuidado e transparência.**
=======
**Tecnologia para conectar informação, cuidado e transparência.**
>>>>>>> ecc55f6 (style: atualiza estilo.css)
