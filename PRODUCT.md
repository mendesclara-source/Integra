# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Organizações sem fins lucrativos: ONGs, projetos sociais e entidades sem fins lucrativos que precisam de presença na web ou de um sistema para organizar o próprio trabalho, e que normalmente não têm equipe de tecnologia.

## Product Purpose

Integra+ é uma fábrica de software formada por estudantes do IFSP. Desenvolve sites, landing pages e sistemas web sob medida para organizações sem fins lucrativos. O site existe para explicar o que a equipe faz, para quem, quem são as pessoas e como entrar em contato. Sucesso: uma organização entende em segundos se pode pedir ajuda e manda uma mensagem.

## Positioning

Equipe estudantil do IFSP (Instituto Federal de São Paulo) que nasceu de um projeto da disciplina de Extensão, com pesquisa de campo, e atende exclusivamente organizações sem fins lucrativos. Não é uma plataforma de trilhas de aprendizado (posicionamento anterior, descartado).

## Capabilities and Constraints

- Ações de extensão (exigidas pela atividade 1.5 do IFSP, iguais para todas as startups): Consultoria, Capacitação, Prestação de Serviço e Projetos de Engenharia. Os serviços de software (sites e landing pages; sistemas web sob medida) ficam dentro de Prestação de Serviço.
- Contato: formulário (Nome, E-mail, Assunto, Conteúdo) enviado por `contato.php`, que grava na tabela MySQL `mensagens` e envia e-mail ao Scrum Master com `mail()`; WhatsApp +55 11 97952-8422 como alternativa.
- Fora do escopo (não anunciar): apps mobile, automações/integrações, trilhas de treinamento corporativo.
- Site estático: `index.html` (início, missão/visão/valores, ações, equipe, localização, dúvidas, contato) e `quem-somos.html` (história e detalhe de cada ação, com âncoras). Hospedagem final com PHP e MySQL; credenciais em `config.php` (fora do git, modelo em `config.example.php`). No GitHub Pages o formulário não funciona.
- Indefinido (não inventar): preços/gratuidade, prazos, clientes atendidos, depoimentos, números.

## Brand Commitments

- Nome: Integra+.
- Logo: símbolo de integral (∫) com três barras azul (#1D72F3), verde-água (#0FA39C) e roxa (#6E38F7) e a palavra "Integra+" (arquivo de referência: `2a09c5247577440dbf138e82f9b47e97.jpg`; versão SVG no código).
- Idioma: português do Brasil.
- Visual fixado pelo usuário: manter o esquema de cores (navy #131B36, azul #1D72F3, verde-água #0FA39C, roxo #6E38F7, fundos #F8FAFC / #0B1120), o tema claro/escuro e a estrutura geral da página única (cabeçalho fixo, hero com foto da equipe, seções, página individual de cada integrante, contato, rodapé). Revamp é de conteúdo e limpeza, não de mundo visual.

## Evidence on Hand

- Equipe real (5 pessoas, fotos em `images/`): Carlos Alexandre (estratégia, levantamento de requisitos), Fernando (tecnologia, arquitetura web, performance, acessibilidade), Isaac Menezes (produto, usabilidade, testes com usuários), Larissa Costa (pesquisa UX, entrevistas, pesquisa de campo), Maria Clara Lopes Mendes (scrum master, líder; estudante de Análise e Desenvolvimento de Sistemas; bio própria escrita por ela).
- Foto do grupo: `images/fotogrupo.jpeg` (horizontal, 1264×848), exibida inteira no hero no lugar do antigo cartão "O que dá para construir". O usuário optou por não exibir o aviso de imagem gerada com IA.
- História: começou em 2026 como projeto da disciplina de Extensão no IFSP, com pesquisa de campo.
- Contato: contatointegramaisedubr@gmail.com; IFSP Campus Guarulhos, Av. Salgado Filho, 3501, Vila Rio de Janeiro, Guarulhos/SP.
- Ausentes (não fabricar): portfólio de projetos entregues, depoimentos, métricas, preços.

## Product Principles

- Falar como gente: texto direto, sem jargão de marketing nem promessas vagas.
- Só afirmar o que é verdade hoje; o que for exemplo é rotulado como exemplo.
- A organização atendida não precisa entender de tecnologia para pedir ajuda.
- Mostrar as pessoas da equipe, não uma marca anônima.
