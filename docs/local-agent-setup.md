# Local Agent Setup

Este projeto versiona apenas arquivos compartilháveis. Configurações locais de agente, IDE e runtime ficam fora do git.

## Arquivos locais que nao devem ser versionados

- `.mcp.json`
- `.ai/mcp/mcp.json`
- `.codex/config.toml`
- `.gemini/settings.json`
- `.claude/settings.local.json`
- `.vscode/`
- `.idea/`
- `.serena/`

## Quando criar esses arquivos

Crie esses arquivos apenas na sua maquina quando precisar integrar o projeto com um agente local, editor ou cliente MCP.

## Laravel Boost MCP

Todos os clientes devem apontar para o comando do Laravel Boost MCP deste projeto:

```bash
php artisan boost:mcp
```

Se voce usa Sail no dia a dia, ajuste o comando local do seu cliente para algo equivalente a:

```bash
./vendor/bin/sail artisan boost:mcp
```

Escolha o formato exigido pela sua ferramenta. O ponto importante e manter o comando portavel e evitar caminhos absolutos pessoais como `/home/...`.

## Exemplos por ferramenta

### `.mcp.json`

```json
{
  "mcpServers": {
    "laravel-boost": {
      "command": "./vendor/bin/sail",
      "args": ["artisan", "boost:mcp"]
    }
  }
}
```

### `.codex/config.toml`

```toml
[mcp_servers.laravel-boost]
command = "./vendor/bin/sail"
args = ["artisan", "boost:mcp"]
cwd = "."
```

### `.gemini/settings.json`

```json
{
  "mcpServers": {
    "laravel-boost": {
      "command": "./vendor/bin/sail",
      "args": ["artisan", "boost:mcp"]
    }
  }
}
```

## O que deve continuar versionado

Estes arquivos sao compartilhaveis e fazem parte do projeto:

- `AGENTS.md`
- `CLAUDE.md`
- `GEMINI.md`
- `.ai/guidelines/`
- `.agents/skills/`
- `.claude/skills/`
- `.codex/skills/`
- `.github/skills/`

## Outros artefatos locais ignorados

- `.env`
- `bootstrap/cache/*.php`
- `storage/framework/*`
- `storage/logs/*`
- `.phases/.progress`
- `.phases/logs/`

Os arquivos de fases em Markdown e prompts em `.phases/` podem ser versionados quando fizerem parte da entrega e forem uteis para o time.
