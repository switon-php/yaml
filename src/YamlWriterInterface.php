<?php

declare(strict_types=1);

namespace Switon\Yaml;

use Switon\Core\Attribute\AiEntry;

/**
 * Emit PHP arrays as Switon YAML subset documents.
 *
 * Use {@see YamlReaderInterface::parse()} to keep placeholders when editing a template.
 * Formatting and comments are lost when the document is converted to an array.
 *
 * Compact heuristics (default line width 80): scalar-only lists may use flow
 * <code>[...]</code>; associative arrays stay block; multiline strings prefer
 * double-quoted one-liners when they fit, otherwise literal <code>|</code>.
 *
 * Road-signs:
 * - preserve placeholder text before editing: YamlReaderInterface::parse()
 * - file aliases and writes: FilesystemInterface
 *
 * @see YamlWriter
 * @see YamlReaderInterface
 */
#[AiEntry('yaml-writer', 'yaml-dump')]
interface YamlWriterInterface
{
    /**
     * Emit a root mapping. A top-level PHP list produces numeric mapping keys.
     * Place a list under a mapping key to emit a YAML sequence. An empty root produces an empty string.
     *
     * @param array<int|string, mixed> $data
     * @param int $baseIndent Number of two-space indentation levels.
     * @param int $lineWidth Preferred byte limit for choosing compact or block layout.
     */
    public function dump(array $data, int $baseIndent = 0, int $lineWidth = 80): string;

    /**
     * Dump <code>$data</code> and write it to <code>$file</code> via the filesystem.
     *
     * Ensures the written file ends with a trailing newline when non-empty.
     *
     * @param array<int|string, mixed> $data
     * @param int $baseIndent Number of two-space indentation levels.
     * @param int $lineWidth Preferred byte limit for choosing compact or block layout.
     */
    public function write(string $file, array $data, int $baseIndent = 0, int $lineWidth = 80): void;

    /**
     * Always emit a YAML single-quoted scalar (<code>'</code> escaped as <code>''</code>).
     */
    public function singleQuoted(string $value): string;
}
