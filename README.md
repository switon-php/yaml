# Switon YAML Package

[![YAML CI](https://img.shields.io/github/actions/workflow/status/switon-php/yaml/ci.yml?branch=main&label=YAML%20CI)](https://github.com/switon-php/yaml/actions/workflows/ci.yml) [![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4)](https://www.php.net/)

Need to edit a config file without replacing `${DB_HOST}` with a machine-specific value?
Parse the document, change the setting and dump it. Resolve placeholders only when the
application needs the values.

## Installation

```bash
composer require switon/yaml
```

## Quick Start

```php
require 'vendor/autoload.php';

$reader = new Switon\Yaml\YamlReader();
$writer = new Switon\Yaml\YamlWriter();

$yaml = <<<'YAML'
databases:
  - host: ${DB_HOST:-localhost}
    port: 5432
YAML;

$config = $reader->parse($yaml);
$config['databases'][0]['port'] = 5433;
echo $writer->dump($config); // Keeps the placeholder.

$runtime = $reader->interpolate($config, ['DB_HOST' => 'db.internal']);
echo $runtime['databases'][0]['host']; // db.internal
```

Use `read()` when you already have the variables. For Markdown documents,
`FrontmatterReaderInterface` returns the metadata and body separately.

## Documentation

- [Choose a method](docs/README.md#quick-start) and [check supported syntax](subset.md).
- [Design rationale](docs/design.md) explains why parsing and variable expansion are separate steps.
- [FAQ](docs/faq.md) helps diagnose unexpected value types and placeholder expansion.

## License

MIT.
