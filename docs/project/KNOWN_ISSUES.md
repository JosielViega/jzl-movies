# Problemas conhecidos e limites

- **Baseline sem domínio:** a aplicação ainda não implementa catálogo, TMDB, autenticação, coleção, acompanhamento, perfis ou recursos sociais.
- **Banco pendente:** não existe banco local de domínio nem migrations próprias. Configuração e schema dependem de decisão futura de arquitetura.
- **Identidade provisória:** JZL Movies e Cinematic Minimal são nomes/direções de trabalho, não identidade comercial homologada.
- **Compatibilidade:** a CI herdada cobre Windows e Linux em PHP 8.2; macOS, outras versões e produção HostGator real não estão homologados por este baseline.
- **Mirror local:** hashes detectam divergência operacional, mas não são assinatura de autenticidade nem comprovam execução na HostGator. O mirror não faz upload, migration ou exclusão remota.
- **Validação direcionada:** `check:changed` ignora arquivos ignorados e não substitui o gate completo; `docs:check` verifica estrutura, não coerência semântica; `project:status` não concede aprovação.
- **Contratos históricos:** arquivos `HD-*` permanecem como exemplos do template e não podem ser executados como contratos ativos deste produto.

Registrar aqui apenas limites comprovados. Hipóteses e escolhas futuras pertencem ao plano ou a uma tarefa delimitada.
