<?php

declare(strict_types=1);

namespace Switon\Yaml;

use Switon\Core\Attribute\AiEntry;

/**
 * Read-only contract for the Switon YAML subset.
 *
 * Behaviour is defined by <code>subset.md</code>.
 *
 * Parse only applies YAML syntax rules. Placeholder interpolation is an
 * explicit second step over parsed string values.
 *
 * Road-signs:
 * - application parameters and PHP overrides: Config
 * - malformed input or missing variables: YamlParseException
 * - YAML output: YamlWriterInterface
 * - document front matter: FrontmatterReaderInterface
 *
 * @see \Switon\Kernel\Config
 * @see \Switon\Yaml\Exception\YamlParseException
 * @see \Switon\Yaml\YamlWriterInterface
 * @see \Switon\Yaml\FrontmatterReaderInterface
 */
#[AiEntry('yaml', 'yml', 'yaml-reader', 'yaml-parser', 'interpolation')]
interface YamlReaderInterface
{
    /**
     * Read a file through {@see \Switon\Core\FilesystemInterface} and apply `read()`.
     *
     * @param array<string, string|int|float|bool> $variables
     *
     * @return array<int|string, mixed>
     *
     * @throws \Switon\Core\Exception\FileNotFoundException The file is missing or unreadable.
     * @throws \Switon\Yaml\Exception\YamlParseException Parsing or placeholder resolution failed.
     */
    public function load(string $file, array $variables = []): array;

    /**
     * Parse the document and interpolate string values once using only the supplied variables.
     * Use `parse()` alone to keep placeholder text intact.
     *
     * @param array<string, string|int|float|bool> $variables
     *
     * @return array<int|string, mixed>
     *
     * @throws \Switon\Yaml\Exception\YamlParseException Parsing or placeholder resolution failed.
     */
    public function read(string $yaml, array $variables = []): array;

    /**
     * Parse a Switon YAML subset document into a PHP array.
     *
     * Supports block mappings and sequences plus the inline flow-sequence
     * subset defined in subset.md. Sequence mappings may start on the dash line.
     * Use this method before editing a template to preserve placeholder text.
     *
     * @return array<int|string, mixed>
     *
     * @throws Exception\YamlParseException On invalid syntax or duplicate keys.
     */
    public function parse(string $yaml): array;

    /**
     * Expand `${NAME}` or `${NAME:-fallback}` in string values at any depth.
     * Only missing variables and empty strings select the fallback. Numbers and booleans
     * become text, so `0` and `false` expand to `"0"` and `"false"`. Keys and non-string
     * nodes stay unchanged. Quoting has no effect and replacements are never expanded again.
     *
     * @param array<int|string, mixed> $data
     * @param array<string, string|int|float|bool> $variables
     *
     * @return array<int|string, mixed>
     *
     * @throws \Switon\Yaml\Exception\YamlParseException A placeholder is malformed or lacks a value and fallback.
     */
    public function interpolate(array $data, array $variables = []): array;
}
