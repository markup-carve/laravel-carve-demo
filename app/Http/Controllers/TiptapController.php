<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TiptapPost;
use Illuminate\View\View;
use MarkupCarve\LaravelCarve\Tiptap\TiptapConverter;

class TiptapController extends Controller
{
    public function __invoke(TiptapConverter $tiptap): View
    {
        $source = <<<'CARVE'
        = Editor release

        Write *strong* text and [read the guide](https://example.com/guide).

        - Review the source
        - Publish the page
        CARVE;
        $editorJson = $tiptap->fromCarve($source);
        $post = new TiptapPost(['body' => $editorJson]);
        $document = $post->body;
        $roundTrip = $document->carve();

        return view('demo.tiptap', [
            'source' => $source,
            'editor_json' => json_encode($editorJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'stored_json' => $post->getAttributes()['body'],
            'round_trip' => $roundTrip,
            'html' => $document->html(),
            'plain_text' => $document->plainText(),
            'lint_count' => count($document->lint()),
        ]);
    }
}
