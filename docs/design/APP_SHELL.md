# App Shell progressivo — JZL-09A

A JZL-09A adiciona navegação dinâmica ao protótipo sem substituir as rotas PHP tradicionais. Cada URL continua entregando um documento HTML completo quando aberta diretamente, recarregada ou usada sem JavaScript. Quando o cliente está habilitado e o destino é elegível, o mesmo Controller pode entregar uma resposta parcial em JSON, e o navegador substitui somente a região da página.

Não há framework frontend, cache de páginas, prefetch, Service Worker, renderização por viewport ou estado de domínio persistente nesta etapa.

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

Antes de aplicar uma resposta, o cliente valida status, tipo de conteúdo, ausência de redirecionamento, caminho esperado, versão, campos, cinco destinos e HTML sem elementos de shell ou scripts. A inserção é atômica: conteúdo, título, cabeçalho, navegações e identificação são sincronizados somente depois que o contrato inteiro é aceito.

Navegações iniciadas pelo usuário usam `pushState`; voltar e avançar reutilizam `popstate` sem criar nova entrada. A posição de rolagem da entrada atual é registrada antes da saída e restaurada após duas etapas de renderização. A URL exibida nunca contém o marcador interno de fragmento.

## Concorrência e recuperação

Cada nova navegação cancela a requisição anterior com `AbortController`, possui timeout de 12 segundos e um número sequencial que impede respostas obsoletas de alterar a tela. O conteúdo atual permanece visível durante o carregamento, com `aria-busy` e indicação visual discreta.

Em falha de rede, timeout, JSON inválido ou contrato incompatível, a URL e o conteúdo permanecem coerentes. A região permanente de feedback oferece um link real para abrir o destino pelo carregamento tradicional. Se a falha ocorrer ao responder a voltar/avançar, o navegador abre a URL histórica de forma nativa.

## Ciclo de vida e acessibilidade

`prototype.js` expõe inicialização repetível por meio do evento `jzl:initialize`. `WeakSet` impede listeners duplicados para imagens, ações da Home e detalhes. Após cada troca, imagens, filtros e interações demonstrativas do conteúdo novo são inicializados novamente; o estado local em memória continua limitado à página renderizada.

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

O ambiente de automação disponível não permitiu desabilitar JavaScript nem interceptar rede para impor atraso, resposta inválida ou falha. O fallback sem JavaScript e os ramos de concorrência/erro são cobertos pelo HTML do servidor, testes estruturais e revisão do código; a homologação manual permanece pendente.

## Evolução delimitada

A JZL-09B poderá avaliar cache limitado de páginas sobre este contrato. Prefetch, carregamento por viewport, dados compartilhados e atualizações otimistas continuam em etapas posteriores e exigem contratos próprios. Esta implementação não guarda documentos ocultos nem antecipa essas decisões.
