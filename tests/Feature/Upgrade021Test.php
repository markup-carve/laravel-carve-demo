<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Carve\OutlineWriter;
use App\Models\TiptapPost;
use MarkupCarve\Carve\Carve;
use Tests\TestCase;

class Upgrade021Test extends TestCase
{
    public function test_typed_ast_options_and_long_arrows_are_visible(): void
    {
        $options = $this->get('/options')->assertOk();
        $this->assertStringContainsString('"astVersion": "3.0"', $options->viewData('ast_json'));
        $this->assertStringContainsString('"id": "demo-document"', $options->viewData('ast_json'));
        $this->assertStringContainsString('"id": "demo-title"', $options->viewData('ast_json'));
        $this->assertStringContainsString('id="uber-uns"', $options->viewData('typed_html'));

        $syntax = $this->get('/syntax')->assertOk();
        $syntax->assertSee('Forward →, implies ⇒, equivalent ⇔, and comparison &lt;=&gt;.', escape: false);
    }

    public function test_php_js_and_carve_fences_reach_the_browser_highlighter(): void
    {
        $page = $this->get('/code-lines')->assertOk();
        foreach (['language-php', 'language-js', 'language-carve'] as $language) {
            $page->assertSee($language);
        }
    }

    public function test_tiptap_cast_accepts_unfinished_editor_states(): void
    {
        $emptyHeading = new TiptapPost(['body' => ['type' => 'doc', 'content' => [['type' => 'heading', 'attrs' => ['level' => 2]]]]]);
        $leadingSpace = new TiptapPost(['body' => ['type' => 'doc', 'content' => [
            ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => ' Hello']]],
        ]]]);

        $this->assertSame('', trim($emptyHeading->body->carve()));
        $this->assertSame("Hello\n", $leadingSpace->body->carve());
    }

    public function test_tiptap_cast_round_trip_keeps_source_and_renders_html(): void
    {
        $page = $this->get('/tiptap')->assertOk();
        $page->assertSee('= Editor release');
        $page->assertSee('<strong>strong</strong>', escape: false);
        $page->assertSee('"astVersion": "3.0"');
        $page->assertSee('Lint findings: 0');
        $page->assertSee('Tiptap JSON for setContent()');
    }

    public function test_typed_outline_writer_keeps_nested_headings(): void
    {
        $source = "= Top\n\n> == In quote\n\n::: note\n== In div\n:::\n\n- Item\n\n  == In list\n";
        $writer = new OutlineWriter();
        $tree = Carve::parse($source);
        $this->assertSame(
            "- Top\n  - In quote\n  - In div\n  - In list\n",
            $writer->write($tree),
        );
        $this->assertSame("- Top\n  - In quote\n  - In div\n  - In list\n", $writer->write($tree));
    }
}
