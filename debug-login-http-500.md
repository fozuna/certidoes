# Debug Session: login-http-500

Status: OPEN

Contexto:
- Ambiente afetado: producao
- Sintoma: erro HTTP 500 ao tentar login com usuario cadastrado
- URL base informada: https://certidoes.appmadeplant.com

Hipoteses iniciais:
- H1: o `config/config.php` criado manualmente contem erro de sintaxe, chave ausente ou valor invalido, causando falha fatal no bootstrap ou no redirecionamento pos-login.
- H2: o login autentica, mas falha ao regenerar sessao, gravar sessao ou redirecionar por causa de permissao/caminho invalido em `storage/sessions` ou configuracao de sessao.
- H3: a conexao PDO com o banco em producao falha de forma nao tratada durante a autenticacao ou ao consultar o usuario.
- H4: a `URL_BASE` com formato incorreto ou com espacos/caracteres extras quebra roteamento, `redirect()` ou resolucao de path na aplicacao.
- H5: o servidor em producao nao consegue ler `config/config.php` por permissao de arquivo/pasta, gerando erro fatal durante o bootstrap.

Plano inicial:
1. Inspecionar bootstrap, fluxo de login, carregamento de config e redirecionamento.
2. Verificar mensagens de erro locais e pontos provaveis de falha com configuracao de producao.
3. Instrumentar apenas o fluxo necessario para capturar evidencia caso a causa nao fique provada por analise e validacao dirigida.

Evidencias coletadas:
- `config/config.php` local possui sintaxe valida em `php -l`.
- O fluxo de login nao tratava excecoes em `AuthController::login()`, especialmente em `markLastLogin()` e `ActivityLog()->add()`.
- O redirect pos-login depende de `URL_BASE` em `core/helpers.php`; antes nao havia saneamento para espacos/crases.
- O carregamento do dashboard depende de tabelas e consultas adicionais (`settings`, `activity_logs`, `certificates` e agregacoes), o que explica 500 apos login quando a importacao do banco esta incompleta.
- Validacao local confirmou conexao PDO ativa, usuario localizado e normalizacao correta de `URL_BASE` com entrada contendo espacos/crases.

Status das hipoteses:
- H1: parcialmente confirmada como risco real. `URL_BASE` mal formatada pode quebrar redirecionamentos; foi mitigada por saneamento.
- H2: plausivel. Permissao/caminho de sessao continua sendo um ponto de verificacao obrigatorio em producao.
- H3: nao confirmada localmente. A conexao PDO e consulta ao usuario funcionaram com o `config.php` atual.
- H4: confirmada como vulnerabilidade de configuracao. O codigo agora tolera `URL_BASE` com espacos/crases acidentais.
- H5: ainda pendente de confirmacao em producao, pois depende das permissoes reais do servidor.
