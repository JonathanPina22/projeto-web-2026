# BasketHub

## Descrição do projeto

O BasketHub é um website informativo dedicado à Proliga Portuguesa de basquetebol, dando especial destaque à equipa Académica EFAPEL.

O seu objetivo é reunir num único espaço informações sobre as equipas participantes, jogadores, calendário de jogos, resultados, classificações e notícias da competição.

É dada particular atenção à Académica EFAPEL, através da divulgação de informações sobre a equipa, os seus jogadores, estatísticas individuais e jogos.

O website apresenta uma interface simples, intuitiva e responsiva, adaptada a computadores, tablets e telemóveis.

## Autores

- 2021149567 — Jonathan Pina
- 2022140169 — Simão Lourenço

## Tecnologias utilizadas

- HTML5
- Tailwind CSS v4
- JavaScript
- PHP
- SQLite
- JSON

## Requisitos

Para executar o projeto, é necessário ter:

- PHP instalado no computador.
- Extensão PDO_SQLite do PHP ativa.
- Extensão DOM do PHP ativa.
- Extensão Fileinfo do PHP ativa, para o carregamento de fotografias.
- Ligação à Internet para carregar o Tailwind CSS e atualizar os dados externos.

## Como executar o projeto

1. Descarregar ou clonar este repositório.
2. Abrir a pasta do projeto no Visual Studio Code.
3. Abrir o terminal na pasta principal do projeto.
4. Executar o seguinte comando:

```bash
php -S localhost:8080
```

5. Abrir o navegador e aceder a:

```text
http://localhost:8080/index.php
```

Nota: O servidor PHP deve permanecer em execução enquanto se utiliza o website.

## Base de dados

O projeto utiliza SQLite para armazenar os dados.

A base de dados encontra-se na pasta `db/`, no ficheiro `jogadores.db`.

As principais tabelas utilizadas são:

- `jogadores` — Informação dos jogadores, incluindo nome, número, posição e fotografia.
- `estatisticas` — Estatísticas individuais dos jogadores.
- `equipas` — Equipas participantes na competição.
- `jogos` — Calendário, resultados e informações dos jogos.
- `noticias` — Informação relativa às notícias.

A ligação à base de dados é realizada através de PHP PDO, utilizando o ficheiro `db/ligacao.php`.

## Atualização dos dados

O projeto possui dois processos de atualização automática que consultam fontes externas e guardam os dados diretamente na base de dados SQLite.

### Atualização dos resultados

Para atualizar o calendário, os resultados e os estados dos jogos, aceder a:

```text
http://localhost:8080/atualizar-resultados.php
```

Este processo consulta os dados da TugaBasket e atualiza os jogos existentes na tabela `jogos`.

### Atualização da equipa

Para atualizar as estatísticas individuais dos jogadores, aceder a:

```text
http://localhost:8080/atualizar-equipa.php
```

Este processo consulta as estatísticas disponíveis na página da Federação Portuguesa de Basquetebol (FPB) e atualiza a tabela `estatisticas`.

Os dados pessoais dos jogadores, como nome, número, posição e fotografia, não são alterados por este processo.

## Painel de administração

O projeto inclui um painel de administração que permite gerir informações da equipa.

As funcionalidades disponíveis incluem:

- Consultar, adicionar, editar e eliminar jogadores.
- Consultar e editar jogos existentes.
- Atualizar informações dos jogadores e dos jogos através dos respetivos formulários.

O acesso ao painel é realizado através da opção de entrada disponível no website.

Nota: Os ficheiros JSON mantêm-se no projeto como ficheiros auxiliares, de importação ou de cópia de segurança. As páginas dinâmicas e os processos de atualização utilizam a base de dados SQLite.
