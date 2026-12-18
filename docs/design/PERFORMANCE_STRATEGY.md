# Estratégia de desempenho

Este documento registra a direção arquitetural definida na JZL-08A e detalhada na JZL-08B. A JZL-09A implementa o App Shell progressivo e a JZL-09B acrescenta cache limitado das páginas visitadas. Prefetch, renderização por viewport e dados compartilhados continuam planejados.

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

A JZL-09A.1 deduplica a operação pendente idêntica e estabiliza concorrência. A percepção de espera usa limiar de 200 ms sem atraso mínimo: respostas rápidas não mostram indicador e respostas lentas preservam o conteúdo com sua aparência normal.

Na JZL-09B, a página inicial e fragmentos validados já aplicados podem ser reaproveitados como os mesmos nós DOM. Somente a página ativa permanece no documento; até seis inativas ficam desacopladas, expiram após cinco minutos e usam LRU. A JZL-09B.1 alinha a identidade à semântica PHP: equipara apenas o cenário padrão implícito/expresso e parâmetros escalares únicos reconhecidos, preservando a ordem em queries ambíguas; revisitas à página ativa respeitam o TTL e respostas são validadas contra a URL interna solicitada. Hits não consultam PHP nem mostram carregamento. Misses mantêm o fluxo anterior e respostas inválidas ou canceladas não são armazenadas. Limites, identidade e métricas estão documentados em `PAGE_CACHE.md`.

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

Permanecem PHP, MySQL e JavaScript puro, compatibilidade com HostGator e ausência de framework frontend obrigatório. Redis não é requisito inicial. IndexedDB e Service Worker dependem de avaliação posterior. A JZL-09B não implementa prefetch, Service Worker, persistência do cache, renderização progressiva por área visível ou infraestrutura especulativa.

## Transição para a fundação de desempenho

Com a homologação visual JZL-08C, o PR #8 e a integração da JZL-09A/JZL-09A.1 pelo PR #9, o transporte parcial e o ciclo de navegação formam a base do cache da JZL-09B. A escrita de rolagem no histórico passa a ser limitada, preservando identidade por entrada e restauração de posições. Métricas locais de hit e miss são diagnósticas, não calculam percentual de ganho e não garantem desempenho de produção. As etapas seguintes continuam sujeitas a contratos próprios.
