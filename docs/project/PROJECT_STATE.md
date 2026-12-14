# Estado atual — JZL Movies

## Estado estruturado

<!-- project-state:start -->
current_stage=JZL-01
status=AUTOMATED_TESTS_PASSED
base_branch=main
work_branch=feat/jzl-01-visual-foundation
last_reviewed_implementation_sha=f73d1576ebd4e3447f5917194347939383dd1d80
manual_validation=PENDING
<!-- project-state:end -->

- JZL-00 concluída: derivação, identidade técnica provisória, documentação e ambiente local próprios. O Host revisou o delta de 18 arquivos desde `1f21a6899557a2901730e1dda2bd7326c836bb83`, sem desvios de escopo ou alterações de versões de dependências.
- CI push [49290487197](https://github.com/JosielViega/jzl-movies/actions/runs/49290487197) no SHA revisado: Windows e Linux aprovados em PHP 8.2. Windows: 159 testes, 791 assertions, 3 skips de plataforma; Linux: 159 testes, 798 assertions, zero skips. Mirror: 126 arquivos, verificação independente aprovada nos dois ambientes.
- Evidência local reportada pelo Executor: PHP 8.5.6, porta reservada 8015, HTTP/CSRF aprovados e mirror verificado. O Host não reexecutou os testes locais.
- Usuário aprovou a JZL-00 e o avanço à JZL-01 em 2026-12-14. Não houve homologação visual nesta etapa de baseline.
- A fundação técnica existe; funcionalidades de catálogo, acompanhamento e domínio ainda não foram implementadas. Banco e migrations de domínio continuam pendentes.
- JZL-01: fundação visual experimental, sujeita a Context Pack próprio e homologação pelo usuário. Nome público, paleta definitiva, estados da coleção, MVP e arquitetura de domínio seguem em aberto.
- JZL-01 implementada na branch `feat/jzl-01-visual-foundation`: protótipo isolado em `/prototipo`, sem banco, API externa ou persistência. O Host revisou o SHA `f73d1576ebd4e3447f5917194347939383dd1d80` e confirmou a CI Windows/Linux; a homologação visual pelo usuário permanece pendente.
- JZL-01.1 refina a Home experimental sem ampliar seu domínio: remove o banner institucional, prioriza próximos episódios, compacta os cards, sincroniza o progresso acessível, mantém a ação indisponível sem JavaScript e evita requisição para imagem sabidamente ausente.
- Evidência local JZL-01.1: 162 testes, 815 assertions e 3 skips de plataforma; smoke HTTP 200; sintaxe JavaScript válida; contrato e auditorias direcionadas aprovados; mirror com 145 arquivos verificado sem divergências. QA no navegador confirmou marcação e desfazer com progresso visual/acessível sincronizado, fallback sem `<img>`, ausência de overflow global e console sem erros no viewport desktop; a homologação visual multiviewport continua reservada ao usuário.
- Contratos e evidências HD-* permanecem referências históricas inativas do ModeloPHP, não estado operacional do produto.
