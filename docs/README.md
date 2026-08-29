# YAML Package {#yaml-package}

Do you need the document as written, or the settings for this run? That choice
determines when to resolve placeholders. Switon also reads YAML metadata from Markdown.

## Installation {#installation}

Requires PHP 8.3+ and `ext-json`.

```bash
composer require switon/yaml
```

## Which method should I use? {#quick-start}

| Task | Method | Result |
| --- | --- | --- |
| Edit a template | `YamlReaderInterface::parse()` | PHP array with placeholder text intact |
| Resolve values later | `YamlReaderInterface::interpolate()` | A new array with substitutions in string values |
| Load settings from text or a file | `YamlReaderInterface::read()` or `load()` | Parsed and interpolated array |
| Generate text or save a file | `YamlWriterInterface::dump()` or `write()` | YAML text or a filesystem write |
| Split Markdown metadata and body | `FrontmatterReaderInterface::parse()` or `read()` | A document or `null` when the fence is missing |

Inject these interfaces in services. Standalone `new YamlReader()` and `new YamlWriter()`
work for in-memory operations. File methods require an injected filesystem.

## How do I load a list of servers? {#subset-shape}

```php
require 'vendor/autoload.php';

$yaml = <<<'YAML'
servers:
  - name: primary
    host: ${DB_HOST:-localhost}
    port: 5432
    tags: [read, write]
  - name: replica
    host: replica.internal
    port: 5432
YAML;

$reader = new Switon\Yaml\YamlReader();
$config = $reader->read($yaml, ['DB_HOST' => 'db.internal']);
echo $config['servers'][0]['host']; // db.internal
```

Align `host` with `name`. A dash on its own line followed by an indented mapping
works too. Use inline lists for scalar items and indented blocks for nested data.
For multiline text, `|` preserves line breaks and `>` folds ordinary lines. Use `|-` or
`>-` to drop the final line break, including before the next key.

## Where do variables come from? {#placeholders}

The reader uses the array you pass. Switon’s Kernel builds that array from the
environment and then applies scalar entries from the root `parameters` mapping.
Calling the reader directly leaves that choice to you.

| YAML value | Variables | PHP result |
| --- | --- | --- |
| `5432` | none | `5432` (int) |
| `${PORT}` | `['PORT' => 5432]` | `'5432'` (string) |
| `${DEBUG:-true}` | `['DEBUG' => false]` | `'false'` (string) |
| `${HOST:-localhost}` | `['HOST' => '']` | `'localhost'` |
| `${TOKEN}` | none | `YamlParseException` |

Names start with a letter and contain letters, digits or underscores. Values are
substituted once. Keys stay unchanged. Quotes do not disable interpolation.

## How do I update a template? {#write-config-yaml}

Follow the [parse, edit and dump example](../README.md#quick-start). Use `parse()`
before editing so that a machine’s resolved settings stay out of the saved template.
The writer generates fresh formatting from the array. Comments and original quote
styles are lost. Use `write()` to save through the injected filesystem.

## How do I read Markdown frontmatter? {#frontmatter}

Given this file, call `$frontmatter->read($file)` on an injected
`FrontmatterReaderInterface`. For Markdown already in memory, call `parse($text)`.

```markdown
---
name: reviewer
description: Review ${PROJECT}
---
Check the changes.
```

The document’s `meta['description']` is the literal string `Review ${PROJECT}`.
Its `body` is `Check the changes.` with surrounding whitespace trimmed.
Start the file with a line containing `---` and close it with a separate `---` line.
Adjacent fences give empty metadata. A line such as `---more` does not close the block.
Malformed YAML inside the fences raises `Switon\Yaml\Exception\YamlParseException`.

## Next {#next}

- [Check syntax and scalar rules](../subset.md)
- [Diagnose unexpected values](faq.md#placeholder-strings)
- [Why parsing and interpolation are separate](design.md#parsing-interpolation-separate)
