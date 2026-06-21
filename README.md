# Nexus

CMS PHP leve, simples de subir no XAMPP e pensado para evoluir com baixa friccao.

## Estrutura

- `core/`: bootstrap, banco, auth, upload e utilitarios
- `nx-admin/`: area administrativa
- `n-user/`: area publica e uploads
- `index.php`: entrada unica da aplicacao
- `n-setting.php`: configuracao central do sistema
- Cada area principal deve ficar concentrada em um unico arquivo de rota, com subfluxos internos dinamicos. Exemplo: `nx-admin/pages.php` concentra listagem, criacao, edicao e organizacao de pastas inline.
- Pastas nao viram menu separado nem arquivo separado: elas sao criadas dentro da area de paginas e passam a organizar a arvore de conteudo de forma dinamica, igual a uma taxonomia visual simples.
- Cada pasta aparece como collapse na tela de paginas, fechada por padrao e reaberta pelo estado salvo em `localStorage`.
- A listagem principal usa busca com minimo de 3 caracteres e paginação, e serve como molde para paginas e posts com a mesma estrutura de tela.
- A biblioteca `nx-icons` documenta os pontos de extensao, endpoints e regioes de plugin.

## Primeira meta

- Login nativo
- Instalador inicial em `/install`
- Instalador em multi-etapas com dados do site, banco, admin e revisao final
- API publica em `/api/v1`
- Upload separado por mes em `n-user/uploads/YYYY/MM`
- Base simples o bastante para crescer sem virar um framework pesado
- O front controller principal fica em `index.php`
- A configuracao central vive em `n-setting.php`
- O tema pode alternar entre dark e light desde o primeiro acesso
- Tipografia base em Google Sans Flex
- O painel depende do MySQL do XAMPP ativo; sem isso, o Nexus mostra uma tela de preparacao
- Regioes de plugin sao documentadas em `nx-icons.php` e no catalogo de `Plugins::regionCatalog()`

## Conta inicial

O `n-setting.php` cria o admin inicial se a tabela `users` estiver vazia.

- Email: `admin@nexus.local`
- Senha: `admin123`

Troque isso antes de colocar em producao.
