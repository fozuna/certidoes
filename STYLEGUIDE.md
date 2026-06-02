# Guia de Estilo

## Paleta Oficial
- `#0d1321`: cor principal do sistema, aplicada em destaque, sidebar, botoes primarios, foco visual e elementos acionaveis.
- `#F5F5DC`: cor secundaria, aplicada em fundos base, estados ativos claros, superficies de contraste e blocos de apoio.
- `#E8D9BB`: cor terciaria, aplicada em superficies auxiliares, destaques suaves e composicao do tema institucional.

## Regras de Aplicacao
- `Sidebar fixa`: largura padrao `296px`, fixa no desktop, com compensacao no conteudo principal por `margin-left` e `width: calc(100% - sidebar-width)`.
- `Mobile`: sidebar vira painel off-canvas com backdrop e botao de abertura/fechamento.
- `Botoes primarios`: usam `#0d1321` com texto claro para manter contraste minimo recomendado.
- `Cards e cabecalhos`: usam base derivada de `#F5F5DC` e `#E8D9BB`, com bordas suaves e sombra discreta.
- `Textos`: devem priorizar tons escuros sobre fundos claros e `#F5F5DC` sobre superficies escuras no tema dark.

## Acessibilidade
- Textos sobre `#0d1321` usam cor clara para manter contraste perceptivel e atender a meta WCAG 4.5:1 em componentes principais.
- Campos em foco usam anel visual com base na cor principal e preservam delimitacao por borda.
- O menu lateral mantem navegacao legivel, sem sobreposicao do conteudo, inclusive em resolucoes menores.

## Validacao Visual Recomendada
- `Chrome` e `Edge`: validar comportamento fixo da sidebar no scroll vertical e horizontal.
- `Firefox`: confirmar consistencia de `position: fixed`, `overflow-y: auto` e backdrop mobile.
- `Safari`: validar largura fixa da sidebar, scroll interno e compensacao do conteudo principal.
- `Resolucao desktop`: 1366x768, 1440x900 e 1920x1080.
- `Tablet/mobile`: 768x1024, 820x1180, 390x844 e 360x800.

## Componentes Cobertos
- Layout autenticado
- Layout de autenticacao
- Topbar
- Sidebar
- Botoes
- Tabelas
- Inputs
- Alertas
- Timeline
- Graficos do dashboard

## Manutencao Futura
- Novos componentes devem reutilizar variaveis CSS globais definidas em `public/assets/css/tailwind.css`.
- Evitar cores hardcoded fora das variaveis de tema, salvo badges de status com funcao semantica especifica.
- Antes de publicar alteracoes visuais, revisar contraste, responsividade e interacao do menu lateral.
