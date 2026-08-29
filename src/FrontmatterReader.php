<?php

declare(strict_types=1);

namespace Switon\Yaml;

use Switon\Core\Attribute\Autowired;
use Switon\Core\FilesystemInterface;

use function preg_match;
use function strlen;
use function substr;
use function trim;

/**
 * Default frontmatter splitter backed by {@see YamlReaderInterface}.
 *
 * @see FrontmatterDocument
 */
class FrontmatterReader implements FrontmatterReaderInterface
{
    #[Autowired] protected YamlReaderInterface $yamlReader;
    #[Autowired] protected FilesystemInterface $filesystem;

    public function read(string $file): ?FrontmatterDocument
    {
        return $this->parse($this->filesystem->read($file));
    }

    public function parse(string $markdown): ?FrontmatterDocument
    {
        $split = $this->split($markdown);
        if ($split === null) {
            return null;
        }

        /** @var array<string, mixed> $meta */
        $meta = $this->yamlReader->parse($split['yaml']);

        return new FrontmatterDocument($meta, $split['body']);
    }

    /**
     * @return array{yaml: string, body: string}|null
     */
    protected function split(string $raw): ?array
    {
        if (!preg_match('/^---[ \t]*\r?\n/', $raw, $open)) {
            return null;
        }

        $offset = strlen($open[0]);
        if (!preg_match('/^---[ \t]*\r?$/m', $raw, $match, PREG_OFFSET_CAPTURE, $offset)) {
            return null;
        }

        $end = $match[0][1];
        $yaml = substr($raw, $offset, $end - $offset);
        $bodyStart = $end + 3;

        return [
            'yaml' => $yaml,
            'body' => trim(substr($raw, $bodyStart)),
        ];
    }
}
