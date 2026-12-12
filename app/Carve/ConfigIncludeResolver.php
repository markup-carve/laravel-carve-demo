<?php

declare(strict_types=1);

namespace App\Carve;

use MarkupCarve\Carve\Include\IncludeResolver;
use MarkupCarve\Carve\Include\IncludeRequest;
use MarkupCarve\Carve\Include\IncludeResponse;
use MarkupCarve\Carve\Include\IncludeFailure;

/**
 * Serves include directives from snippets kept in configuration instead of files.
 */
final class ConfigIncludeResolver implements IncludeResolver
{
    /** @var array<string, array{path: string, resolved: bool}> */
    private array $dependencies = [];

    /** @param array<string, string> $snippets */
    public function __construct(private readonly array $snippets)
    {
    }

    public function resolve(IncludeRequest $request): IncludeResponse
    {
        $path = $request->path;
        $source = $this->snippets[$path] ?? null;
        $this->dependencies['config:' . $path] = ['path' => 'config:' . $path, 'resolved' => $source !== null];

        return $source === null
            ? new IncludeResponse(failure: IncludeFailure::NotFound)
            : new IncludeResponse(text: $source, id: 'config:' . $path);
    }

    /** @return list<array{path: string, resolved: bool}> */
    public function dependencies(): array
    {
        return array_values($this->dependencies);
    }
}
