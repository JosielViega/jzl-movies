# Navegação compartilhada — JZL-03

A JZL-03 transforma o protótipo homologado em uma experiência multipágina tradicional. As páginas continuam locais, fictícias e sem domínio, autenticação, persistência ou integração externa.

## Rotas

| Destino | Rota | Conteúdo inicial |
|---|---|---|
| Início | `/prototipo` | Home contextual homologada |
| Explorar | `/prototipo/explorar` | Em alta e seleção editorial |
| Minha Lista | `/prototipo/minha-lista` | Episódios e coleção demonstrativa |
| Lançamentos | `/prototipo/lancamentos` | Agenda futura e disponibilidades recentes |
| Perfil | `/prototipo/perfil` | Identidade demonstrativa e escopo futuro |
| Histórico | `/prototipo/perfil/historico` | Atividade demonstrativa derivada das fixtures |

As rotas são GET explícitos no Router existente. Desde a JZL-09A, links elegíveis e formulários GET podem usar uma resposta parcial interna, mas cada destino continua sendo um link real e uma página completa renderizada pelo servidor. Histórico, voltar, avançar, teclado, acesso direto e funcionamento sem JavaScript permanecem disponíveis.

## Layout e destinos ativos

`layouts/prototype.php` reúne cabeçalho, identificação provisória JZL Movies, navegação lateral, navegação inferior, conteúdo, seletor de cenário, nota de dados fictícios e feedback acessível. Uma única definição de destinos no `PrototypeController` alimenta ambas as navegações.

O Controller determina a página ativa. Cada navegação aplica `aria-current="page"` somente ao link correspondente; o logotipo sempre aponta para Início. Todos os destinos permanecem links reais nos três cenários.

Na subpágina de histórico, Perfil recebe apenas o estilo de seção associada. O link não usa `aria-current="page"`, pois seu destino não corresponde à URL atual; uma ação contextual retorna ao perfil.

## Preservação dos cenários

Os únicos cenários aceitos continuam sendo `ativo`, `novo` e `em-dia`. Cada link interno recebe o cenário já validado, e o formulário GET envia a nova opção para a rota atual. Ausência, arrays e valores arbitrários voltam com segurança para `ativo` e nunca são refletidos no HTML.

Não há sessão adicional, cookie, `localStorage` ou persistência. A marcação demonstrativa de episódio continua existindo somente durante a vida da página.

Na Minha Lista, `categoria`, `tipo` e `ordem` são parâmetros GET independentes com allowlists estritas. Categorias, filtros, ordenação, seletor de cenário e links para detalhes preservam somente valores já validados. O seletor de cenário também preserva os filtros válidos da biblioteca; entrada inválida ou em formato de array retorna aos padrões sem reflexão.

No histórico, `tipo` aceita apenas `todos`, `filmes`, `series` e `animes`. Filtros, seletor de cenário, retorno ao perfil e links para detalhes preservam somente o cenário e o tipo já validados.

## Componentes e estados vazios

- `brand.php`, `header.php`, `navigation.php` e `navigation-items.php` compartilham identidade e destinos.
- `demo-footer.php` compartilha cenário, referência fictícia, limite de persistência e região de feedback.
- `episode-card.php`, `poster-section.php`, `poster-card.php` e `release-card.php` são reutilizados entre Home e páginas independentes.
- Seções vazias são omitidas individualmente na Home.
- Páginas independentes apresentam estado útil e link para Explorar quando sua coleção pertinente está vazia.
- O cenário em dia preserva a coleção, não exibe episódios pendentes e não sugere pendências em disponibilidades recentes.

## Responsividade e refinamentos

No mobile, a navegação inferior permanece fixa e as prateleiras mantêm rolagem horizontal por toque, mouse e teclado, com barras discretas. No desktop, a sidebar permanece fixa e os cards de episódio usam Grid com largura mínima útil, adaptando a quantidade de colunas à área restante após a sidebar.

O fallback de pôster separa o aviso de imagem indisponível da etiqueta de tipo. Datas futuras usam tom neutro; verde permanece reservado para progresso, conclusão e estados positivos.

## Limitações

As páginas validam navegação e composição, não funcionalidades finais. A JZL-07 acrescenta perfil, histórico e estatísticas estritamente demonstrativos; autenticação, edição, persistência, avaliações e recursos sociais continuam fora do protótipo. O usuário informou execução e aprovação do roteiro manual original mobile/desktop em 2026-12-14. O Host confirmou a CI e revisou o código do SHA `561aaa1b7ecde4879f1ef5bd20129f00bf4d845b`, sem executar testes locais independentes; a extensão JZL-07 ainda requer revisão e homologação próprias.

Na JZL-08B, a navegação ainda era exclusivamente multipágina. A JZL-09A acrescenta App Shell progressivo, preservação de rolagem e respostas parciais validadas, mantendo o envio GET, as URLs públicas e o fallback nativo. Recolher ou expandir filtros não muda URL nem perde valores; aplicar pode atualizar a região pelo shell. O contrato detalhado está em `APP_SHELL.md`.

A JZL-09A.1 estabiliza concorrência e histórico: destinos pendentes iguais são deduplicados; intenções diferentes são canceladas; voltar ao conteúdo renderizado invalida a operação anterior; e cada entrada de histórico possui identidade e rolagem próprias. Âncoras, links modificados, downloads, destinos externos e formulários não elegíveis permanecem sob comportamento nativo. O indicador de espera surge somente após 200 ms, sem reduzir a opacidade do conteúdo ou exibir sucesso visual a cada troca.

Na JZL-09B, páginas visitadas retornam pelos mesmos links e entradas de histórico, mas podem reutilizar seus nós DOM sem novo GET de fragmento enquanto a identidade e o TTL forem válidos. Cenário, pesquisa, filtros, ordenação e detalhes pertencem à chave; âncoras e `__jzl_fragment` não. Hits preservam estados locais e não exibem carregamento. Misses, expirações e falhas continuam no fluxo progressivo da JZL-09A.1, com documento completo como fallback.
