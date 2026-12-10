# Agentes de IA

Se você usa um agente de IA para programar, como Claude Code, Cursor, Codex ou Copilot, copie a instrução abaixo e 
envie para ele. Ela orienta o agente a instalar o pacote e a consultar esta documentação antes de escrever código.

```text
Instale e use o pacote PagHiper for Laravel (devajmeireles/paghiper-for-laravel) neste projeto Laravel.

Instalação:
1. composer require devajmeireles/paghiper-for-laravel
2. php artisan paghiper:install
3. Preencha PAGHIPER_API e PAGHIPER_TOKEN no .env com as credenciais da conta PagHiper.
   Não escreva credenciais no código nem as envie para repositórios.

Documentação (em português, em Markdown):
- Índice de todas as páginas: https://devajmeireles.github.io/paghiper-for-laravel/llms.txt
- Documentação completa em um único arquivo: https://devajmeireles.github.io/paghiper-for-laravel/llms-full.txt
- Qualquer página da documentação pode ser lida em Markdown adicionando .md ao final do endereço, por exemplo:
  https://devajmeireles.github.io/paghiper-for-laravel/recursos/pix/criando.md

Regras:
- Antes de escrever código com o pacote, leia o índice e as páginas do recurso que você vai usar.
- Use apenas os métodos e objetos descritos na documentação. Não invente métodos nem parâmetros.
- Use a Facade pelo namespace completo: DevAjMeireles\PagHiper\Facades\PagHiper.
- Para criar Boleto ou PIX, uma URL de notificação (retorno automático) é obrigatória.
- Respostas recusadas pela PagHiper lançam DevAjMeireles\PagHiper\Exceptions\PagHiperRejectException.
```

## Documentação em Markdown

Toda página desta documentação também está disponível em Markdown: basta adicionar `.md` ao final do endereço. 
Por exemplo, esta página está em [agentes-ia.md](https://devajmeireles.github.io/paghiper-for-laravel/iniciando/agentes-ia.md).

Também publicamos dois arquivos no formato [llms.txt](https://llmstxt.org), feitos para agentes de IA:

- [`llms.txt`](https://devajmeireles.github.io/paghiper-for-laravel/llms.txt): índice com o link de todas as páginas
- [`llms-full.txt`](https://devajmeireles.github.io/paghiper-for-laravel/llms-full.txt): toda a documentação em um único arquivo
