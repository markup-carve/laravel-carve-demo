<?php

declare(strict_types=1);

namespace App\Carve;

use MarkupCarve\Carve\Carve;
use MarkupCarve\Carve\Ast\Node\Document;
use MarkupCarve\Carve\Ast\Node\Heading;
use MarkupCarve\Carve\Ast\Node;
use MarkupCarve\Carve\Ast\BlockNode;
use MarkupCarve\Carve\Ast\NodeWalker;
use MarkupCarve\Carve\Options;
use MarkupCarve\Carve\Output\OutputWriter;

/**
 * A host output target: the heading outline of a document, one indented line per heading.
 */
final class OutlineWriter implements OutputWriter
{
    public function target(): string
    {
        return 'outline';
    }

    public function write(Document $tree, ?Options $options = null): string
    {
        $lines = [];
        self::collectHeadings($tree, new NodeWalker($tree), $lines);

        return implode("\n", $lines)."\n";
    }

    /** @param list<string> $lines */
    private static function collectHeadings(Node $node, NodeWalker $walker, array &$lines): void
    {
        if ($node instanceof Heading) {
            $lines[] = str_repeat('  ', $node->level - 1).'- '.Carve::plainText($node->children);
            return;
        }
        foreach ($walker->children($node) as $child) {
            if ($child instanceof BlockNode) {
                self::collectHeadings($child, $walker, $lines);
            }
        }
    }
}
