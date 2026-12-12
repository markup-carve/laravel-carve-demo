<?php

declare(strict_types=1);

namespace App\Carve;

use MarkupCarve\Carve\Carve;
use MarkupCarve\Carve\Ast\Node\Document;
use MarkupCarve\Carve\Ast\Node\Heading;
use MarkupCarve\Carve\Ast\Node;
use MarkupCarve\Carve\Options;
use MarkupCarve\Carve\Output\OutputWriter;

/**
 * A host output target: the heading outline of a document, one indented line per heading.
 */
final class OutlineWriter implements OutputWriter
{
    /** @var list<string> */
    private array $lines = [];

    public function target(): string
    {
        return 'outline';
    }

    public function write(Document $tree, ?Options $options = null): string
    {
        $this->lines = [];
        $this->collectHeadings($tree);

        return implode("\n", $this->lines)."\n";
    }

    private function collectHeadings(Node $node): void
    {
        if ($node instanceof Heading) {
            $this->lines[] = str_repeat('  ', $node->level - 1).'- '.Carve::plainText($node->children);
            return;
        }
        foreach ($node->children ?? [] as $child) {
            if ($child instanceof Node) {
                $this->collectHeadings($child);
            }
        }
    }
}
