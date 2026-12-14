# Desenvolvimento local

## Requisitos

- Git;
- PHP 8.2+ com PDO e `pdo_mysql`;
- Composer 2;
- MySQL/MariaDB somente quando uma etapa futura introduzir persistência de domínio.

## Preparo

```bash
composer install
composer setup
composer port:status
```

`composer setup` cria `.env` a partir de `.env.example` se ele não existir, preserva configuração local existente e reserva uma porta exclusiva no registro normal do ModeloPHP. A identidade local esperada é:

```env
APP_NAME="JZL Movies"
APP_TIMEZONE=America/Sao_Paulo
SESSION_NAME=jzl_movies_session
```

`APP_PORT` e `APP_URL` são definidos pelo setup. Não reutilize nem encerre processos de outro projeto.

## Banco de dados

JZL-00 não possui migrations ou funcionalidades de negócio. Deixe `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` vazios e não execute `composer migrate`. Uma etapa futura deverá definir banco exclusivo, credenciais locais e arquitetura de domínio antes da primeira migration.

## Execução

```bash
composer serve
```

Use exclusivamente a URL exibida por `composer port:status`. O servidor embutido é apenas para desenvolvimento; a produção prevista usa Apache/HostGator.

Smoke tests esperados:

- `GET /` responde 200 e apresenta JZL Movies;
- `GET /health` responde 200 com `{"status":"ok"}`;
- rota inexistente responde 404;
- `POST /example` sem token CSRF válido responde 419;
- envio do formulário com token válido redireciona e exibe mensagem de sucesso.

## Qualidade e mirror

```bash
composer validate --strict
composer check:changed
composer deploy:hostgator
composer deploy:verify
composer project:status
```

O mirror é local e ignorado pelo Git. Nunca copie `.env`, logs, cache, uploads ou dependências de desenvolvimento para produção.
