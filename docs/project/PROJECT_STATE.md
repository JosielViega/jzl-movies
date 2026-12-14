# Estado atual — JZL Movies

## Estado estruturado

<!-- project-state:start -->
current_stage=JZL-03
status=AUTOMATED_TESTS_PASSED
base_branch=main
work_branch=feat/jzl-03-navigation
last_reviewed_implementation_sha=9a0da5da5f23cbb7421640ca864bd36cd5c58d84
manual_validation=PENDING
<!-- project-state:end -->

- JZL-00 aprovada; JZL-01 e JZL-01.1 homologadas e integradas pelo PR #1 no SHA `f4db03f2469bd2ce2a0af817fc557fb8a7688e38`, com CI pós-merge 49301918982 aprovada.
- JZL-02: revisão do Host no SHA `9a0da5da5f23cbb7421640ca864bd36cd5c58d84` confirma 20 arquivos dentro do contrato, contrato JZL-01 inalterado, ausência de dependências novas e preservação da main.
- CI [49336053975](https://github.com/JosielViega/jzl-movies/actions/runs/49336053975) aprovada em PHP 8.2 Windows/Linux: 168 testes, 861/868 assertions e 3/0 skips respectivamente; 53 arquivos de produção, zero não classificados/conflitos e mirror de 148 arquivos íntegro.
- Usuário aprovou a Home contextual em 2026-12-14 após envio de capturas mobile dos três cenários (ativo, novo, em-dia). O Host revisou código e capturas, não reexecutou testes locais nem verificou diretamente o desktop. Aprovação do protótipo não equivale a homologação de funcionalidades reais.
- Melhorias não bloqueantes encaminhadas à JZL-03: fallback sobreposto ao tipo, scrollbar discreta, datas futuras neutras, colunas de episódios conforme espaço útil, coerência das fixtures em-dia e omissão individual de seções vazias.
- O PR #2 foi integrado pelo Host à `main` no SHA `8d3f18253c24bda2e4dc2cfcd92c749a2f818f9a`; a CI pós-merge [49339529381](https://github.com/JosielViega/jzl-movies/actions/runs/49339529381) foi aprovada antes do início da JZL-03.
- JZL-03 implementada em `feat/jzl-03-navigation`: cinco rotas GET explícitas, layout e navegação compartilhados, cenários preservados entre páginas, estados vazios úteis e refinamentos visuais da revisão anterior. Testes automatizados passaram; homologação visual mobile e desktop permanece pendente.
- Evidência local JZL-03: 178 testes, 949 asserções e 3 testes ignorados; 61 arquivos de produção, zero arquivos não classificados ou conflitos e mirror HostGator íntegro com 156 arquivos.
- Protótipo multipágina sob `/prototipo`, porta local reportada 8015, sem banco, TMDB ou persistência.
- Nome comercial, marca definitiva, estados funcionais da coleção, MVP detalhado e arquitetura de domínio continuam pendentes. Contratos HD-* são referências históricas inativas.
