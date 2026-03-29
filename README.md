# Workshop Clã Beer and Code

Projeto base do workshop do Clã Beer and Code para construção de aplicações com Laravel 13 e práticas de engenharia de IA.

## Proposta

Este repositório foi preparado para servir como ambiente de laboratório durante o workshop. A ideia é usar agentes de IA como apoio de engenharia, mantendo um fluxo de trabalho disciplinado:

- entender o contexto antes de alterar código;
- fazer mudanças pequenas e verificáveis;
- usar testes como critério de segurança;
- documentar decisões com clareza;
- aproveitar ferramentas de IA sem abrir mão de revisão técnica.

## Objetivos do Workshop

- estruturar um projeto Laravel moderno;
- acelerar desenvolvimento com agentes de IA;
- aplicar boas práticas de engenharia em prompts, contexto e validação;
- usar Laravel Boost para dar contexto real ao agente;
- aprender um fluxo prático de implementação, revisão e teste.

## Stack

- PHP 8.4
- Laravel 13
- Pest 4
- Laravel Boost
- Laravel Sail
- Vite
- Tailwind CSS 4

## Engenharia de IA no Projeto

Neste workshop, IA não é usada como atalho cego. O foco é usar o agente como copiloto técnico com contexto, restrições e critérios de qualidade.

Boas práticas esperadas:

- definir a tarefa com objetivo claro;
- informar arquivos, regras e limites do projeto;
- pedir mudanças incrementais;
- validar resultado com testes e leitura de diff;
- revisar o que foi gerado antes de seguir.

Fluxo sugerido:

1. Descreva a tarefa com contexto suficiente.
2. Peça análise do código existente antes de editar.
3. Solicite implementação objetiva.
4. Rode testes e formatter.
5. Revise impacto, riscos e próximos passos.

## Como Subir o Projeto

### Pré-requisitos

- Docker
- Docker Compose

### Instalação

```bash
composer install
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
```

### Ambiente de desenvolvimento

```bash
./vendor/bin/sail up -d
```

Esse comando inicia os containers definidos no projeto, incluindo:

- aplicação Laravel;
- banco de dados;
- Redis;
- Mailpit.

Para trabalhar no dia a dia, execute os comandos sempre via Sail:

```bash
./vendor/bin/sail artisan queue:listen --tries=1 --timeout=0
./vendor/bin/sail artisan pail --timeout=0
./vendor/bin/sail npm run dev
```

## Comandos Úteis

```bash
./vendor/bin/sail test
./vendor/bin/sail artisan test --compact
./vendor/bin/sail bin pint --dirty --format agent
./vendor/bin/sail npm run build
./vendor/bin/sail stop
```

## Estrutura Base

O projeto começa propositalmente simples para ser evoluído durante o workshop:

- `routes/web.php`: rota inicial da aplicação;
- `resources/views/welcome.blade.php`: interface base;
- `app/`: código de domínio e serviços;
- `tests/`: testes automatizados com Pest.

## Uso com Agentes

Se você estiver usando Codex, Claude, Cursor ou outro agente, trabalhe com instruções como estas:

- "Leia o projeto e explique a estrutura antes de alterar qualquer arquivo."
- "Implemente a funcionalidade em passos pequenos e rode os testes relevantes."
- "Revise este diff e aponte riscos, regressões e lacunas de teste."
- "Ajuste o código seguindo as convenções já existentes no repositório."

Quanto melhor o contexto enviado ao agente, melhor tende a ser a resposta.

## Critérios de Qualidade

Durante o workshop, priorize:

- código legível;
- mudanças pequenas;
- testes cobrindo comportamento;
- consistência com o padrão do projeto;
- validação humana antes de aprovar qualquer entrega.

## Licença

Este projeto é usado para fins educacionais no Workshop do Clã Beer and Code.
