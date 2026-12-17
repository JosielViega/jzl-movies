# Estratégia de desempenho planejada

Este documento registra a direção arquitetural definida na JZL-08A e detalhada na JZL-08B. Ele não descreve recursos já implementados: o protótipo continua multipágina, renderizado em PHP e com navegação HTML nativa.

## Princípios

- **Mobile First** e **Content First:** priorizar o conteúdo útil no espaço e na conexão mais restritos.
- **Performance First** e **Viewport First:** entregar primeiro o essencial e a área visível, sem atraso mínimo artificial.
- **App-like Experience:** reduzir recarregamentos perceptíveis preservando URLs, histórico e fallback tradicional.
- **Load on Demand:** carregar seções secundárias e recursos visuais conforme a necessidade.
- **Smart Prefetch:** antecipar de modo controlado apenas destinos e itens com probabilidade útil.
- **Cache First:** reaproveitar respostas e dados válidos antes de repetir trabalho.
- **Optimistic UI:** refletir ações pessoais imediatamente, com confirmação e recuperação de falha.

## Navegação futura

A JZL-09 poderá introduzir um App Shell permanente e navegação JavaScript com sensação de aplicativo nativo. Páginas previamente carregadas poderão ser reaproveitadas em um cache limitado, com preservação de rolagem, URLs individuais e compatibilidade com voltar e avançar. As rotas PHP tradicionais permanecem como fallback e fonte da renderização inicial.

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

Permanecem PHP, MySQL e JavaScript puro, compatibilidade com HostGator e ausência de framework frontend obrigatório. Redis não é requisito inicial. IndexedDB e Service Worker dependem de avaliação posterior. Nenhuma infraestrutura especulativa, App Shell, cache de páginas, prefetch ou renderização progressiva foi implementada pela JZL-08B.

## Transição para a fundação de desempenho

Com a homologação visual JZL-08C em 2026-12-17, a próxima etapa planejada é JZL-09A, condicionada à integração e à CI da base. A estratégia permanece planejada. Cada implementação exige escopo e critérios de aceitação próprios, preservando a fundação visual homologada e as rotas PHP como fallback. Nenhum resultado de desempenho da arquitetura futura foi medido ou garantido nesta homologação.
