# JZL Movies

JZL Movies é um aplicativo pessoal, gratuito e em evolução para descobrir, organizar, acompanhar e registrar filmes, séries e animes.

> Encontrar. Adicionar. Assistir. Marcar.

O baseline usa PHP 8.2+, MySQL, Composer, HTML, CSS e JavaScript, com uma arquitetura simples compatível com hospedagem compartilhada HostGator. A interface demonstrativa atual comprova apenas a fundação técnica; as funcionalidades do produto descritas no roadmap ainda não estão implementadas.

## Estado atual

- JZL-00 aprovada; JZL-01 (fundação visual) planejada para execução delimitada.
- Implementado: roteamento HTTP, controllers, views, sessão, CSRF, validação, tratamento de erros, logs, suporte PDO, testes e mirror HostGator herdados da base técnica.
- Não implementado: catálogo, TMDB, autenticação, coleção, acompanhamento, perfis, recursos sociais e banco de domínio.

Consulte [o projeto](docs/project/PROJECT.md), [os requisitos](docs/project/REQUIREMENTS.md), [o roadmap](docs/project/ROADMAP.md) e [o estado factual](docs/project/PROJECT_STATE.md).

## Requisitos

- Git
- PHP 8.2 ou superior com PDO e `pdo_mysql`
- Composer 2
- MySQL 8+ ou MariaDB compatível quando o domínio passar a persistir dados

## Instalação local

```bash
git clone https://github.com/JosielViega/jzl-movies.git
cd jzl-movies
composer install
composer setup
composer port:status
composer serve
```

O setup cria o `.env` local quando necessário e reserva uma porta exclusiva sem interromper processos de outros projetos. O banco permanece sem configuração nesta etapa. Veja [desenvolvimento local](docs/LOCAL_DEVELOPMENT.md).

## Comandos principais

```bash
composer check:changed
composer check
composer docs:check
composer project:status
composer deploy:hostgator
composer deploy:verify
```

O mirror local de produção é gerado em `deploy/hostgator/mirror/`; isso não envia arquivos, não executa migrations e não altera o servidor remoto.

## Estrutura

```text
app/                 Núcleo e controllers
bootstrap/           Inicialização da aplicação
config/              Configuração derivada do ambiente
database/            Espaço para migrations e seeds futuros
docs/                Produto, arquitetura, segurança e workflow
public/              Document Root público
resources/views/     Layout e páginas PHP
routes/              Rotas HTTP
tests/               Testes automatizados
```

## Governança

O projeto preserva o fluxo Host-Driven: o usuário decide o produto, o ChatGPT Host planeja e revisa, e o Codex executa tarefas delimitadas. Os contratos `HD-*` presentes em `docs/workflow/tasks/` são exemplos históricos e inativos do template; não representam tarefas do JZL Movies.

Licença MIT.
