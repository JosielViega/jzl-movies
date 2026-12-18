# Cache de páginas — JZL-09B

A JZL-09B acrescenta ao App Shell um cache local e limitado de páginas efetivamente visitadas. Ele existe somente na memória do documento atual: uma recarga completa reinicia o mecanismo, não há persistência, telemetria externa ou antecipação de destinos.

## Política experimental

Os limites ficam centralizados em `prototype-navigation.js` e são parâmetros experimentais:

- no máximo 6 páginas inativas;
- a página ativa não entra nesse limite;
- expiração 5 minutos após a obtenção do conteúdo;
- remoção LRU ao ultrapassar a capacidade;
- no máximo 20 amostras locais por tipo de tempo de navegação.

A página HTML inicial é registrada diretamente a partir dos nós já renderizados, sem requisição adicional. Respostas de fragmento só entram no cache depois de validar o contrato versão 1 e aplicar a navegação. Falhas, cancelamentos, timeouts, respostas tardias e conteúdo inválido nunca são armazenados.

## Modelo de páginas

Apenas a página ativa permanece dentro de `[data-prototype-page-region]`. Ao trocar de destino, seus nós DOM são desacoplados e armazenados; não são clonados nem mantidos ocultos no documento. Um hit recoloca os mesmos nós, preservando identidade, listeners e estados demonstrativos locais, além de título, cabeçalho e navegação. A inicialização `jzl:initialize` ocorre somente para conteúdo novo obtido pela rede.

Entradas removidas por expiração, substituição ou capacidade perdem as referências mantidas pelo cache. O mapa de inativas usa a ordem de inserção como LRU: retirar uma página em um hit e armazená-la novamente ao deixá-la promove seu uso recente.

## Identidade e validade

A chave deriva da origem, caminho autorizado e parâmetros GET ordenados por nome. A ordem original de valores duplicados do mesmo parâmetro é preservada, pois pode alterar a interpretação no servidor. Assim, cenário, pesquisa, filtros, ordenação e o identificador presente na rota de detalhes permanecem isolados, enquanto a ordem textual equivalente entre nomes diferentes não cria uma segunda identidade.

Âncoras legítimas continuam na URL pública e sob comportamento nativo, mas não alteram a identidade do conteúdo. O marcador interno `__jzl_fragment` nunca integra a chave. Respostas expiradas são descartadas e geram uma nova requisição; não existe uso silencioso de conteúdo vencido.

O protótipo ainda não possui autenticação. Quando identidade de usuário existir, o cache deverá ser isolado e invalidado em mudanças de sessão. Sincronização de estado de domínio entre páginas pertence às JZL-09E e JZL-09F e não é simulada por este cache.

## Navegação, histórico e acessibilidade

Hits cancelam operações obsoletas antes da restauração, não iniciam `fetch`, não aplicam `aria-busy` e não exibem indicador de carregamento. Misses reutilizam integralmente cancelamento, deduplicação, timeout, validação e recuperação nativa da JZL-09A.1.

Cada visita ainda recebe identidade própria no histórico, mesmo quando reutiliza a mesma página. Foco, anúncio acessível e posições independentes de rolagem são restaurados como antes. Posições ficam em memória a cada frame consolidado, enquanto `history.replaceState` é limitado a uma gravação a cada 250 ms e forçado em transições e `pagehide`. O mapa de rolagem continua limitado às 40 entradas recentes.

## Métricas locais

`data-jzl-navigation-metrics` expõe somente diagnóstico no documento atual:

- hits, misses, expirações e remoções por capacidade;
- páginas inativas atuais e referências de nós liberadas;
- requisições HTTP de fragmentos;
- últimas 20 durações de hits e misses, com o último valor de cada tipo;
- gravações de estado do histórico e métricas anteriores do App Shell.

Os tempos incluem a navegação completa observada pelo cliente; misses incluem a espera da requisição. Não há percentual de melhoria, baseline de produção ou envio externo.

## Evidência local

No QA em navegador a 375 px, o primeiro acesso a Explorar foi um miss de 27,7 ms e o retorno à Home foi um hit de 7,2 ms, sem aumentar a contagem de requisições. Ao fim do roteiro integrado, cinco misses geraram cinco GETs de fragmento e sete hits não geraram nenhum GET adicional. O estado local de um card permaneceu em 100%, voltar restaurou 700 px e avançar reutilizou Perfil e Histórico. Em 375, 422 e 1200 px não houve overflow global nem erro no console. São medições diagnósticas de uma execução local, sem percentual de ganho ou garantia de produção.

## Limites

Não há prefetch, Service Worker, IndexedDB, `localStorage`, virtualização, carregamento por viewport, banco, TMDB ou sincronização entre abas. O contrato JSON versão 1, os cabeçalhos `private, no-store` e o fallback PHP permanecem inalterados.
