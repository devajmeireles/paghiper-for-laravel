import { mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import { dirname, join } from 'node:path'
import { type DefaultTheme, defineConfig } from 'vitepress'

const url = 'https://devajmeireles.github.io/paghiper-for-laravel'

const sidebar: DefaultTheme.SidebarItem[] = [
  { text: 'Boas-vindas', link: '/' },
  {
    text: 'Iniciando',
    collapsed: false,
    items: [
      { text: 'Detalhes Técnicos', link: '/iniciando/detalhes-tecnicos' },
      { text: 'Instalação', link: '/iniciando/instalacao' },
      { text: 'Agentes de IA', link: '/iniciando/agentes-ia' },
    ],
  },
  {
    text: 'Recursos',
    collapsed: false,
    items: [
      {
        text: 'Boleto Bancário',
        collapsed: true,
        items: [
          { text: 'Criando', link: '/recursos/boleto/criando' },
          { text: 'Status', link: '/recursos/boleto/status' },
          { text: 'Cancelando', link: '/recursos/boleto/cancelando' },
          { text: 'Listando', link: '/recursos/boleto/listando' },
          { text: 'PDF de Múltiplos Boletos', link: '/recursos/boleto/pdf' },
          { text: 'Retorno Automático', link: '/recursos/boleto/retorno' },
        ],
      },
      {
        text: 'PIX',
        collapsed: true,
        items: [
          { text: 'Criando', link: '/recursos/pix/criando' },
          { text: 'Status', link: '/recursos/pix/status' },
          { text: 'Cancelando', link: '/recursos/pix/cancelando' },
          { text: 'Estornando', link: '/recursos/pix/estornando' },
          { text: 'Listando', link: '/recursos/pix/listando' },
          { text: 'Retorno Automático', link: '/recursos/pix/retorno' },
        ],
      },
      {
        text: 'Conta',
        collapsed: true,
        items: [
          { text: 'Contas Bancárias', link: '/recursos/conta/contas-bancarias' },
          { text: 'Notas Fiscais', link: '/recursos/conta/notas-fiscais' },
          { text: 'Saque', link: '/recursos/conta/saque' },
        ],
      },
      {
        text: 'Utilidades',
        collapsed: true,
        items: [
          { text: 'Casts', link: '/recursos/utilidades/casts' },
          { text: 'Filtros', link: '/recursos/utilidades/filtros' },
        ],
      },
    ],
  },
  {
    text: 'Tratamento de Erros',
    collapsed: false,
    items: [{ text: 'Exceções', link: '/erros/excessoes' }],
  },
  {
    text: 'Repositório',
    collapsed: false,
    items: [{ text: 'Contribuição', link: '/repositorio/contribuicao' }],
  },
]

type Page = { section: string; text: string; link: string }

function pages(items: DefaultTheme.SidebarItem[], section = ''): Page[] {
  return items.flatMap((item) => {
    if (item.link) {
      return [{ section, text: item.text ?? '', link: item.link }]
    }

    return pages(item.items ?? [], [section, item.text].filter(Boolean).join(' > '))
  })
}

function source(link: string): string {
  return link === '/' ? 'index.md' : `${link.slice(1)}.md`
}

export default defineConfig({
  lang: 'pt-BR',
  title: 'PagHiper for Laravel',
  description: 'Integração da PagHiper com Laravel',
  base: '/paghiper-for-laravel/',
  srcExclude: ['README.md'],
  cleanUrls: true,
  lastUpdated: true,
  appearance: 'force-dark',
  head: [['link', { rel: 'icon', type: 'image/png', href: '/paghiper-for-laravel/logo.png' }]],

  markdown: {
    container: {
      infoLabel: 'INFORMAÇÃO',
      noteLabel: 'NOTA',
      tipLabel: 'DICA',
      warningLabel: 'ATENÇÃO',
      dangerLabel: 'PERIGO',
      detailsLabel: 'Detalhes',
      importantLabel: 'IMPORTANTE',
      cautionLabel: 'CUIDADO',
    },
  },

  // AI agents read Markdown better than HTML, so every page is also published as .md,
  // plus llms.txt (index) and llms-full.txt (whole docs), following https://llmstxt.org.
  buildEnd({ srcDir, outDir }) {
    const index = pages(sidebar)

    for (const page of index) {
      const target = join(outDir, source(page.link))

      mkdirSync(dirname(target), { recursive: true })
      writeFileSync(target, readFileSync(join(srcDir, source(page.link)), 'utf-8'))
    }

    const sections = [...new Set(index.map((page) => page.section))]

    const llms = [
      '# PagHiper for Laravel',
      '',
      '> Pacote Laravel para integração com a API da PagHiper: Boleto Bancário, PIX e Conta. Documentação em português.',
      '',
      ...sections.flatMap((section) => [
        `## ${section || 'Início'}`,
        '',
        ...index
          .filter((page) => page.section === section)
          .map((page) => `- [${page.text}](${url}/${source(page.link)})`),
        '',
      ]),
    ]

    const full = index.map((page) => readFileSync(join(srcDir, source(page.link)), 'utf-8').trim())

    writeFileSync(join(outDir, 'llms.txt'), llms.join('\n'))
    writeFileSync(join(outDir, 'llms-full.txt'), full.join('\n\n---\n\n') + '\n')
  },

  themeConfig: {
    logo: { src: '/logo.png', alt: 'PagHiper for Laravel' },
    siteTitle: false,

    sidebar,

    socialLinks: [{ icon: 'github', link: 'https://github.com/devajmeireles/paghiper-for-laravel' }],

    editLink: {
      pattern: 'https://github.com/devajmeireles/paghiper-for-laravel/edit/main/docs/:path',
      text: 'Editar esta página no GitHub',
    },

    search: {
      provider: 'local',
      options: {
        locales: {
          root: {
            translations: {
              button: { buttonText: 'Buscar', buttonAriaLabel: 'Buscar' },
              modal: {
                displayDetails: 'Exibir lista detalhada',
                resetButtonTitle: 'Limpar busca',
                backButtonTitle: 'Fechar busca',
                noResultsText: 'Nenhum resultado para',
                footer: {
                  selectText: 'selecionar',
                  selectKeyAriaLabel: 'enter',
                  navigateText: 'navegar',
                  navigateUpKeyAriaLabel: 'seta para cima',
                  navigateDownKeyAriaLabel: 'seta para baixo',
                  closeText: 'fechar',
                  closeKeyAriaLabel: 'esc',
                },
              },
            },
          },
        },
      },
    },

    outline: { level: [2, 3], label: 'Nesta página' },
    docFooter: { prev: 'Anterior', next: 'Próxima' },
    lastUpdated: { text: 'Atualizado em' },
    sidebarMenuLabel: 'Menu',
    returnToTopLabel: 'Voltar ao topo',
    langMenuLabel: 'Idioma',
    notFound: {
      title: 'PÁGINA NÃO ENCONTRADA',
      quote: 'A página que você procura não existe ou foi movida.',
      linkLabel: 'Voltar para o início',
      linkText: 'Voltar para o início',
    },
  },
})
