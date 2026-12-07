# KaririCode Query

[![CI](https://github.com/KaririCode-PHP/query/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/query/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

Query builder orientado a atributos, com dialetos MySQL, PostgreSQL e SQLite, em desenvolvimento inicial.

[English](README.md)

## Situação

Arquivado em 2026-12-07. O pacote nunca teve release e não está no Packagist.
A [kariricode/database](https://github.com/KaririCode-PHP/database) cobre o
mesmo terreno: conexões independentes de driver, plataformas SQL para MySQL,
MariaDB, PostgreSQL e SQLite e um construtor de consultas.
[`tests/application.php`](tests/application.php) esboça o uso que o pacote
pretendia.

## Requisitos

- PHP ^8.3
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.7
- [kariricode/exception](https://github.com/KaririCode-PHP/exception) ^1.0
- [kariricode/logging](https://github.com/KaririCode-PHP/logging) ^1.1

## Instalação

O pacote não está no Packagist. Acrescente o repositório ao `composer.json` e
depois o requeira:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/KaririCode-PHP/query"}
]
```

```bash
composer require kariricode/query:dev-main
```

## Desenvolvimento

Este pacote não mantém ferramentas de QA no `require-dev`. O [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) instala PHPUnit, PHPStan, Psalm, PHP-CS-Fixer e Rector em `.kcode/` (ignorado pelo git) na primeira vez que um comando precisa deles.

Instale o `kcode` uma vez (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/download/v1.3.1/kcode.phar
chmod +x kcode.phar
sudo mv kcode.phar /usr/local/bin/kcode
```

Na raiz do repositório:

```bash
composer install          # só as dependências de runtime
kcode init                # gera .kcode/ e instala o toolchain (primeira vez)
kcode test                # PHPUnit (--coverage, --suite=Unit, qualquer opção do PHPUnit)
kcode analyse             # PHPStan e depois Psalm
kcode cs:fix              # aplica o estilo de código (--check só relata)
kcode quality             # o gate do CI: cs-fixer, PHPStan, Psalm, PHPUnit
kcode quality --docker    # o mesmo gate dentro do container PHP do kcode
```

Ajustes do projeto ficam em `devkit.php` (`kcode init --config` gera um modelo); rode `kcode init` depois de editá-lo. `kcode clean --all` remove `.kcode/`.

## Segurança

Relate vulnerabilidades em particular pelos
[avisos de segurança do GitHub](https://github.com/KaririCode-PHP/query/security/advisories/new);
não abra issue pública.

## Contribuição

Dúvidas e relatos de bugs vão para as
[issues do GitHub](https://github.com/KaririCode-PHP/query/issues); pull
requests precisam passar em os gates do CI.

## Licença

[MIT](LICENSE) © KaririCode Framework
