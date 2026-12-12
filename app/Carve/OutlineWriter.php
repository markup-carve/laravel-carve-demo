<?php

declare(strict_types=1);

namespace App\Carve;

use MarkupCarve\Carve\Carve;
use MarkupCarve\Carve\Ast\Node\Document;
use MarkupCarve\Carve\Ast\Node\Heading;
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
        foreach ((new NodeWalker($tree))->filter(Heading::class) as $heading) {
            if ($heading instanceof Heading) {
                $lines[] = str_repeat('  ', $heading->level - 1).'- '.Carve::plainText($heading->children);
            }
        }

        return implode("\n", $lines)."\n";
    }
}
