<p align="center"><img src="../art/cover.png" alt="PagHiper for Laravel"></p>

# Documentação do Usuário

Estes arquivos são a fonte da documentação publicada em https://devajmeireles.github.io/paghiper-for-laravel/. 
**Leia o guia abaixo para saber como realizar um ajuste na documentação.**

## Detalhes Técnicos

A documentação é feita com [VitePress](https://vitepress.dev/). As páginas são arquivos Markdown dentro desta pasta, 
e a configuração, incluindo o menu lateral, fica em `.vitepress/config.mts`.

### Local

1. Clone o repositório
2. Instale o [Node.js](https://nodejs.org/) 20 ou superior
3. Dentro da pasta `docs`, instale as dependências:

```bash
npm install
```

4. Rode o servidor local para ver as mudanças em tempo real:

```bash
npm run docs:dev
```

5. Para gerar o build e conferir o resultado final, incluindo as versões em Markdown e os arquivos `llms.txt`:

```bash
npm run docs:build
npm run docs:preview
```

### Contribuindo

Ao criar uma página nova, adicione o link dela em `sidebar`, no arquivo `.vitepress/config.mts`. É esse menu que 
também define a ordem das páginas no `llms.txt` e no `llms-full.txt`.

Crie um PR para a branch `main`. A documentação é publicada automaticamente no GitHub Pages após o merge.

Em caso de dúvida ou dificuldade, [abra um issue no repositório](https://github.com/devajmeireles/paghiper-for-laravel/issues).
