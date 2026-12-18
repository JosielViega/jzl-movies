# App Shell progressivo — JZL-09A

A JZL-09A adiciona navegação dinâmica ao protótipo sem substituir as rotas PHP tradicionais. Cada URL continua entregando um documento HTML completo quando aberta diretamente, recarregada ou usada sem JavaScript. Quando o cliente está habilitado e o destino é elegível, o mesmo Controller pode entregar uma resposta parcial em JSON, e o navegador substitui somente a região da página.

Não há framework frontend, prefetch, Service Worker, renderização por viewport ou estado de domínio persistente. Desde a JZL-09B, páginas efetivamente visitadas podem ser reaproveitadas pelo cache limitado descrito em `PAGE_CACHE.md`.

## Limites do shell

O documento inicial mantém durante a navegação:

- elemento raiz, sprite de ícones e folhas CSS;
- identificação, cabeçalho, sidebar e navegação inferior;
- região permanente de feedback acessível;
- scripts já carregados.

Somente `[data-prototype-page-region]` é substituído. O fragmento usa `page-region.php`, a mesma composição de conteúdo e rodapé demonstrativo da renderização completa, evitando duas implementações da página.

## Contrato de fragmento

O cliente acrescenta `__jzl_fragment=1` apenas à requisição interna. O parâmetro nunca integra a URL pública do histórico. O servidor aceita exclusivamente esse valor escalar e responde com `Content-Type: application/json; charset=UTF-8` e `Cache-Control: private, no-store`.

O objeto de sucesso contém exatamente:

```text
version, title, heading, contentOwnsHeading, scenario, navigation, html
```

`version` é `1`; `navigation` contém os cinco destinos validados; `html` contém somente a região substituível. Um título desconhecido retorna 404 JSON com `version` e `error=not_found`. Valor ausente, diferente de `1` ou em formato de array mantém a resposta HTML completa.

## Navegação e histórico

`prototype-navigation.js` intercepta somente cliques primários e formulários GET das rotas conhecidas, na mesma origem. Links externos, downloads, destinos especiais, modificadores de teclado, âncoras e URLs não reconhecidas permanecem nativos.

Antes de aplicar uma resposta, o cliente valida status, tipo de conteúdo, ausência de redirecionamento e a URL interna efetivamente solicitada — origem, caminho, parâmetros e marcador de fragmento — além de versão, campos, cinco destinos e HTML sem elementos de shell ou scripts. A comparação usa a serialização enviada pelo cliente, sem confundi-la com a URL pública pretendida. A inserção é atômica: conteúdo, título, cabeçalho, navegações e identificação são sincronizados somente depois que o contrato inteiro é aceito.

Navegações iniciadas pelo usuário usam `pushState`; voltar e avançar reutilizam `popstate` sem criar nova entrada. A URL exibida nunca contém o marcador interno de fragmento nem identificadores do shell.

Desde a JZL-09A.1, cada entrada gerenciada recebe um identificador estável dentro de `history.state.jzl`. O estado separa a entrada renderizada, a URL selecionada pelo navegador e o destino pendente. Propriedades de `history.state` que não pertencem ao JZL são preservadas ao atualizar a entrada selecionada. A posição vertical é associada ao identificador, permitindo duas visitas à mesma URL com rolagens independentes; um mapa limitado às 40 entradas mais recentes evita crescimento ilimitado e o próprio estado mantém o fallback da posição.

`replaceState` só registra a rolagem quando URL, identificador selecionado e conteúdo renderizado correspondem. Na JZL-09B, a posição é atualizada em memória durante a rolagem, mas a gravação no histórico é limitada a uma janela de 250 ms e consolidada nas transições e em `pagehide`. Durante `popstate`, os dados da página abandonada nunca sobrescrevem a entrada que o navegador acabou de selecionar. Fragmentos de âncora legítimos permanecem na URL e navegações exclusivamente por âncora continuam nativas, incluindo o skip link.

## Concorrência e recuperação

Cada operação registra destino, identificador, modo `push`/`pop`, sequência e `AbortController`. Uma intenção diferente cancela e invalida a anterior; uma repetição para o mesmo destino e contexto reutiliza a promessa pendente, sem nova requisição, timer ou entrada de histórico. Retornar ao conteúdo já visível cancela a navegação concorrente antes de qualquer retorno antecipado. Respostas obsoletas não podem alterar conteúdo, metadados, feedback, URL ou rolagem.

O timeout permanece em 12 segundos. `aria-busy` é aplicado imediatamente, mas a aparência da página não muda. Somente após 200 ms o ponto de estado existente recebe uma animação discreta; respostas mais rápidas cancelam o timer sem mostrar indicador. Não há atraso artificial, redução de opacidade nem mensagem visual de sucesso. O anúncio de conclusão permanece disponível ao leitor de tela em modo visualmente oculto. Indicadores são removidos em sucesso, falha e cancelamento, respeitando `prefers-reduced-motion`.

Em falha de rede, timeout, JSON inválido ou contrato incompatível durante uma navegação comum e coerente, o conteúdo atual permanece e a região permanente de feedback oferece um link real para abrir o destino tradicionalmente. Se a URL já tiver mudado por `popstate`, ou uma nova intenção tiver começado nesse intervalo, a recuperação usa carregamento tradicional para o destino pretendido. Isso evita manter URL e conteúdo divergentes sem criar entradas artificiais ou ciclos de fallback.

## Ciclo de vida e acessibilidade

`prototype.js` expõe inicialização repetível por meio do evento `jzl:initialize`. `WeakSet` impede listeners duplicados para imagens, ações da Home e detalhes. Conteúdo novo é inicializado após a troca; hits da JZL-09B recolocam os mesmos nós DOM sem nova inicialização, preservando listeners e estados locais da página visitada.

O cache inclui a página HTML inicial sem requisição extra, mantém somente a página ativa no documento e guarda até seis páginas inativas como DOM desacoplado por cinco minutos. Identidade equipara com segurança o cenário ativo implícito e explícito, ordena apenas escalares únicos conhecidos e preserva a ordem de queries ambíguas. Expiração e LRU removem referências descartadas; revisitas à página ativa também respeitam o TTL sem apagar o conteúdo visível. Hits não usam `fetch`, `aria-busy` ou indicador visual. Misses preservam o fluxo de rede, contrato e recuperação descritos acima.

O shell preserva um único `h1`: páginas comuns usam o cabeçalho permanente, enquanto detalhes mantêm o título dentro do conteúdo. Após a navegação, o foco vai para a área principal, o destino atual é atualizado nas duas navegações e mensagens usam a região `aria-live`. A preferência por movimento reduzido também elimina a animação de carregamento.

## Rotas cobertas

- `/prototipo`;
- `/prototipo/explorar`;
- `/prototipo/minha-lista`;
- `/prototipo/lancamentos`;
- `/prototipo/perfil`;
- `/prototipo/perfil/historico`;
- `/prototipo/titulo/{id}` para IDs reconhecidos.

Parâmetros validados de cenário, busca, filtros, categoria e ordenação continuam processados pelo servidor e preservados pelos formulários GET.

## Evidência local

O QA em navegador confirmou CSS e JavaScript corretos, URL pública, um único `h1`, preservação dos nós permanentes, ausência de overflow global e navegação dinâmica em 320, 375, 422, 430 e 1200 px. Foram exercitados os cinco destinos, pesquisa e filtros, Minha Lista, Perfil/Histórico, detalhes de filme e série, voltar/avançar, restauração de 520 px, cenário `novo`, fallback de imagem e reinicialização das ações.

Em uma sequência aquecida de seis alternâncias entre Home e Explorar a 422 px, os tempos observados foram 18,1; 28,2; 23,8; 30,2; 29,1 e 29,5 ms, com mediana de 28,7 ms e uma única carga completa. Em cinco pares HTTP locais equivalentes de Explorar, a mediana foi 38,1 ms para documento completo e 28,9 ms para fragmento. São medições locais diagnósticas, sem percentual de melhoria ou garantia de produção.

A JZL-09A.1 acrescenta um teste comportamental executado pelo PHPUnit em Node.js, sem dependências externas. O runtime simula DOM, fetch, timers e History API e cobre 14 cenários: A→B→A pendente, A→B→C com B tardio, deduplicação de B, popstate concorrente, nova intenção durante popstate, falha nesse intervalo, duas entradas da mesma URL com rolagens independentes, falhas normal e em popstate, timeout, JSON inválido, origem inesperada e respostas rápida/demorada. Também confirma preservação dos nós permanentes e uma única reinicialização por navegação aplicada.

O navegador local continua sendo usado para os fluxos integrados reais. Quando sua superfície não oferece interceptação ou atraso de rede, esses casos permanecem exercitados pelo runtime determinístico e devem ser repetidos manualmente em DevTools na homologação. Desabilitar JavaScript também permanece parte do roteiro manual; o documento HTML completo continua coberto pelos testes HTTP. O usuário confirmou a homologação manual em 2026-12-18; essa aprovação não constitui uma nova execução automatizada do roteiro nem registra resultados individuais.

No QA integrado da JZL-09A.1, a superfície disponível permaneceu fixa em largura efetiva de 1265 px e não expôs alteração de viewport. Foram confirmados os cinco destinos, detalhes e ação de coleção, cenário `novo`, filtros GET, voltar/avançar, restauração de 496 px, skip link com âncora preservada, ausência de overflow, uma única carga completa e ausência de sucesso visual automático. O ciclo mobile desta revisão não foi observado novamente no navegador; a matriz 320/375/422/430 px da JZL-09A permanece como evidência anterior, não como reexecução da JZL-09A.1.

Roteiro de homologação manual apresentado ao usuário: em 375 ou 422 px, usar throttling para manter B pendente e executar A→B→A, A→B→C e clique repetido em B; repetir durante Voltar/Avançar; visitar a mesma URL duas vezes com rolagens distintas; testar offline em navegação comum e popstate; confirmar indicador apenas após cerca de 200 ms; e desabilitar JavaScript para validar links, formulários, recarga, acesso direto e skip link nativos.

## Evolução delimitada

A JZL-09B implementa cache limitado de páginas sobre este contrato sem guardar documentos ocultos: páginas inativas permanecem desacopladas do documento e sujeitas a TTL/LRU. Prefetch, carregamento por viewport, dados compartilhados e atualizações otimistas continuam em etapas posteriores e exigem contratos próprios.
