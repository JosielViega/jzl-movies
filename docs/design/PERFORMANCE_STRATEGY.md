# Estratégia de desempenho

Este documento registra a direção arquitetural definida na JZL-08A e detalhada na JZL-08B. A JZL-09A implementa a primeira fundação: App Shell progressivo e navegação dinâmica sobre as rotas PHP tradicionais. Cache de páginas, prefetch, renderização por viewport e dados compartilhados continuam planejados.

## Princípios

- **Mobile First** e **Content First:** priorizar o conteúdo útil no espaço e na conexão mais restritos.
- **Performance First** e **Viewport First:** entregar primeiro o essencial e a área visível, sem atraso mínimo artificial.
- **App-like Experience:** reduzir recarregamentos perceptíveis preservando URLs, histórico e fallback tradicional.
- **Load on Demand:** carregar seções secundárias e recursos visuais conforme a necessidade.
- **Smart Prefetch:** antecipar de modo controlado apenas destinos e itens com probabilidade útil.
- **Cache First:** reaproveitar respostas e dados válidos antes de repetir trabalho.
- **Optimistic UI:** refletir ações pessoais imediatamente, com confirmação e recuperação de falha.

## Navegação implementada na JZL-09A

O App Shell mantém identificação, cabeçalho, navegações, feedback, CSS e scripts, substituindo somente a região de conteúdo por uma resposta parcial validada. URLs individuais, voltar, avançar, posição de rolagem, foco e fallback tradicional são preservados. Requisições obsoletas são canceladas e respostas tardias não podem sobrescrever a navegação atual. O contrato e as evidências estão em `APP_SHELL.md`.

A JZL-09A.1 deduplica somente a operação pendente idêntica; isso não constitui cache. O estado de rolagem é limitado por entrada de histórico e não mantém páginas ou carrosséis ocultos. A percepção de espera usa limiar de 200 ms sem atraso mínimo: respostas rápidas não mostram indicador e respostas lentas preservam o conteúdo com sua aparência normal.

Não existe cache de páginas nesta etapa. Uma navegação dinâmica sempre consulta a rota PHP; páginas previamente visitadas não são mantidas ocultas nem reaproveitadas como documento.

## Carregamento inicial e progressivo

Uma abertura estilizada só deve existir quando houver espera real; não haverá atraso mínimo artificial. O conteúdo essencial e visível tem prioridade, enquanto seções secundárias podem carregar independentemente.

O cliente não deve baixar ou renderizar indiscriminadamente todo o conteúdo. A estratégia deverá considerar a área visível real, antecipar inicialmente dois ou três itens além dela e separar metadados básicos, recursos visuais e detalhes. Lazy loading e carregamento incremental são preferidos; virtualização depende de medições que comprovem sua necessidade.

## Prefetch controlado

O prefetch futuro deverá deduplicar requisições, limitar concorrência, priorizar a ação atual e cancelar solicitações obsoletas. Conexões limitadas devem reduzir carregamentos especulativos, e páginas ocultas não devem continuar antecipando conteúdo desnecessário.

## Dados compartilhados

Home, Explorar, Minha Lista, Lançamentos, Detalhes, Perfil e Histórico deverão reaproveitar dados identificados por tipo e ID da fonte. Catálogo público e dados pessoais permanecem separados, com invalidação coerente. Atualizações otimistas precisam de confirmação e recuperação de falha. Na fase funcional, MySQL será a fonte de verdade dos dados pessoais.

## Integração futura com TMDB

A integração real com TMDB deve ocorrer somente após a validação da fundação de desempenho. Navegações não devem depender de uma consulta externa por card. Respostas e metadados devem usar cache compartilhado, atualização assíncrona quando apropriado, timeouts controlados, tratamento de indisponibilidade, tamanhos adequados de imagem e respeito aos limites e condições da API.

## Restrições

Permanecem PHP, MySQL e JavaScript puro, compatibilidade com HostGator e ausência de framework frontend obrigatório. Redis não é requisito inicial. IndexedDB e Service Worker dependem de avaliação posterior. A JZL-09A não implementa cache de páginas, prefetch, Service Worker, renderização progressiva por área visível ou infraestrutura especulativa.

## Transição para a fundação de desempenho

Com a homologação visual JZL-08C e a integração pelo PR #8, a JZL-09A estabelece o transporte parcial e o ciclo de navegação. As demais etapas continuam sujeitas a escopo e critérios próprios. As medições locais da JZL-09A são diagnósticas e não garantem desempenho de produção. A JZL-09A.1 foi aprovada tecnicamente e homologada pelo usuário em 2026-12-18. A JZL-09B deverá também limitar a frequência de gravação no histórico durante a rolagem, preservando a identidade por entrada e a restauração da posição.
