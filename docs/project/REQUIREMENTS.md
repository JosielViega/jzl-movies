# Requisitos do JZL Movies

## Fundação implementada

- PHP 8.2+, Composer, PDO MySQL, HTML, CSS e JavaScript sem framework obrigatório.
- Roteamento, controllers, views, validação, sessões, CSRF, escaping, erros e logs.
- Setup local com `.env` ignorado e reserva persistente de porta.
- Testes PHPUnit, auditoria de deploy e mirror HostGator com verificação de integridade.
- Página e formulário demonstrativos, sem persistência de negócio.

## Requisitos pretendidos do produto

- Home, busca e descoberta.
- Minha Lista para filmes, séries e animes.
- Marcação de filmes e episódios assistidos.
- Progresso automático e indicação do próximo episódio.
- Lançamentos pessoais, histórico e estatísticas de tempo assistido.
- Perfil pessoal e público, possibilidade de seguir pessoas e cartões para compartilhamento externo.
- TMDB como fonte principal do catálogo e única fonte de avaliações.
- Experiência gratuita, mobile-first, visual, cinematográfica e minimalista.
- Compatibilidade operacional com hospedagem compartilhada HostGator.

Esses requisitos ainda dependem de detalhamento, contrato e implementação nas etapas futuras do roadmap.

## Fora do escopo inicial

- Monetização de qualquer tipo.
- Avaliações pessoais, reviews e comentários.
- Feed social, chat, gamificação e sistemas sociais complexos.
- Infraestrutura especulativa.

## Restrições de JZL-00

Não implementar autenticação, integração TMDB, banco/migrations de domínio, PWA, Design System, Home definitiva ou dependências adicionais. As restrições acima registram o escopo histórico da JZL-00; cada etapa seguinte exige autorização e escopo próprios.
