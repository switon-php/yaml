<?php

declare(strict_types=1);

namespace Switon\Yaml;

use Switon\Core\Attribute\AiEntry;

/**
 * Split Markdown metadata from the body without expanding placeholders.
 *
 * Road-signs:
 * - parsed metadata and trimmed body: FrontmatterDocument
 * - optional placeholder expansion: YamlReaderInterface::interpolate()
 *
 * @see \Switon\Yaml\FrontmatterDocument
 * @see \Switon\Yaml\YamlReaderInterface
 */
#[AiEntry('frontmatter', 'front-matter', 'markdown-metadata')]
interface FrontmatterReaderInterface
{
    /**
     * Read the file and apply `parse()`. Missing frontmatter returns `null`.
     *
     * @throws \Switon\Core\Exception\FileNotFoundException The file is missing or unreadable.
     * @throws \Switon\Yaml\Exception\YamlParseException The fenced metadata contains invalid YAML.
     */
    public function read(string $file): ?FrontmatterDocument;

    /**
     * Read frontmatter starting at the beginning of the Markdown. Keep placeholders
     * literal in metadata and trim surrounding whitespace from the remaining body.
     *
     * @return FrontmatterDocument|null Null if the opening or closing `---` line is missing.
     *
     * @throws \Switon\Yaml\Exception\YamlParseException The fenced metadata contains invalid YAML.
     */
    public function parse(string $markdown): ?FrontmatterDocument;
}
