<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CarvePost;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use MarkupCarve\Carve\Carve as Engine;
use MarkupCarve\Carve\Diagnostics\Diagnostic;
use MarkupCarve\LaravelCarve\Facades\Carve;
use MarkupCarve\LaravelCarve\Rules\ValidCarve;

class AuthoringController extends Controller
{
    public function __invoke(): View
    {
        $source = <<<'CARVE'
        ---json
        {"title": "Release notes", "author": "Demo editor"}
        ---

        == Release notes

        Store the /source/ and render it when needed.

        === Review checklist

        - Check the original markup.
        - Read the rendered output.
        CARVE;
        $post = new CarvePost(['body' => $source]);
        $commentSource = "= Reader heading\n\nThanks for the /clear/ explanation.";
        $lintSource = 'Use **bold** in Markdown.';
        $suppressedSource = "%% carve-lint-disable-next-line markdown-strong-double-star\n".$lintSource;
        $markdown = "## Imported Markdown\n\nA **bold** word and an *italic* word.";
        $alert = "> [!TIP]\n> A **bold** reminder: run `php artisan carve:lint` before you commit.";
        $html = '<h2>Imported HTML</h2><p>A <strong>bold</strong> word.</p>';
        $imports = [
            'Markdown' => ['input' => $markdown, 'source' => Carve::fromMarkdown($markdown)],
            'GitHub alert' => ['input' => $alert, 'source' => Carve::fromMarkdown($alert, 'gfm')],
            'HTML' => ['input' => $html, 'source' => Carve::fromHtml($html)],
        ];
        foreach ($imports as $format => &$import) {
            $import['rendered'] = Carve::render($import['source'], idPrefix: 'import-'.Str::slug($format).'-');
        }
        unset($import);

        $validation = [];
        foreach ([
            'Comment' => 'Thanks for the /clear/ explanation.',
            'Heading' => '= A heading is not comment markup',
            'Character boundary' => str_repeat('é', 80),
            'Character limit' => str_repeat('é', 81),
            'Markdown spelling' => $lintSource,
        ] as $label => $input) {
            $validator = Validator::make(['body' => $input], [
                'body' => ['required', 'string', ValidCarve::preset('comment')->maxLength(80)->lint()],
            ]);
            $validation[] = [
                'label' => $label,
                'source' => $input,
                'accepted' => $validator->passes(),
                'errors' => $validator->errors()->all(),
            ];
        }

        return view('demo.authoring', [
            'document' => Carve::render($source, idPrefix: 'post-'),
            'post' => $post,
            'document_view' => view()->file(resource_path('carve/authoring-guide.crv'))->render(),
            'comment_source' => $commentSource,
            'comment' => Carve::render($commentSource, 'comment', 'comment-'),
            'validation' => $validation,
            'imports' => $imports,
            'lint_source' => $lintSource,
            'lint_findings' => self::findings($lintSource),
            'suppressed_source' => $suppressedSource,
            'suppressed_findings' => self::findings($suppressedSource),
        ]);
    }

    /**
     * @return list<array{line: int, column: int, code: string, message: string}>
     */
    private static function findings(string $source): array
    {
        return array_map(static function (Diagnostic $finding) use ($source): array {
            $position = Engine::positionOf($source, $finding->range?->startOffset ?? 0);
            return [
                'line' => $position->line,
                'column' => $position->column,
                'code' => $finding->code->value,
                'message' => $finding->message,
            ];
        }, Carve::lint($source));
    }
}
