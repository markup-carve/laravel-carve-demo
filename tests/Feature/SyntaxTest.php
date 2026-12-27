<?php

declare(strict_types=1);

namespace Tests\Feature;

use MarkupCarve\Carve\Carve;
use Tests\TestCase;

class SyntaxTest extends TestCase
{
    public function test_syntax_page_renders_successfully(): void
    {
        $response = $this->get('/syntax');

        $response->assertStatus(200);
        $response->assertSee('Carve Syntax');
    }

    public function test_the_plus_line_is_described_as_the_engine_reads_it(): void
    {
        $this->get('/syntax')->assertOk()->assertDontSee('no + continuation marker')->assertSee('A line holding only a +');

        $this->assertSame("- a\n\n  > b\n", Carve::format("- a\n+\n> b\n"));
        $this->assertStringContainsString('<blockquote>', Carve::render("- outer\n  - a\n+\n> b\n"));
        $this->assertStringNotContainsString('<blockquote>', Carve::render("- outer\n  - a\n  +\n  > b\n"));
    }

    public function test_late_carve_0_2_syntax_renders(): void
    {
        $response = $this->get('/syntax');

        $response->assertStatus(200);
        $response->assertSee("<p>Carve 0.2.0 is out.</p>\n<p>0.2.0</p>", escape: false);
        $response->assertSee('<div class="ext-badge demo">New</div>', escape: false);
        $response->assertSee('<div class="ext-youtube" title="Demo">dQw4w9WgXcQ</div>', escape: false);
        $response->assertSee('<aside class="admonition note" aria-label="Note">', escape: false);
        $response->assertSee('<p>The release page.</p>', escape: false);
        $response->assertDontSee('<p>audience: framework users</p>', escape: false);
        $response->assertDontSee('owner = &quot;docs&quot;</p>', escape: false);
    }

    public function test_layout_loads_the_carve_csv_and_tsv_highlighters(): void
    {
        $response = $this->get('/syntax');

        $response->assertSeeInOrder([
            'highlight.min.js',
            'carve-grammars@0.2.5/highlightjs/carve.js',
            'carve-grammars@0.2.5/highlightjs/delimited.js',
            'hljs.highlightElement',
        ], escape: false);
    }

    public function test_inline_literal_renders_delimiters_as_literal_text(): void
    {
        $response = $this->get('/syntax');

        // !`*strong*` renders the raw delimiters as literal text, with no
        // <strong> and no <code> styling around them.
        $response->assertSee('*strong*');
        $response->assertDontSee('<strong>strong</strong>', escape: false);
    }

    public function test_definition_list_renders_as_dl(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee(': A lightweight markup language');
        $response->assertDontSee(':  A lightweight markup language');
        $response->assertSee('<dl>', escape: false);
        $response->assertSee('<dt>Carve</dt>', escape: false);
    }

    public function test_preferred_ordered_list_marker_renders_as_an_ordered_list(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('. First item');
        $response->assertSee("<ol>\n  <li>First item</li>", escape: false);
    }

    public function test_canonical_table_headers_render_without_a_separator_row(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('|= Lang |= Status |');
        $this->assertDoesNotMatchRegularExpression(
            '/^\|(?:\s*:?-+:?\s*\|)+$/m',
            $response->getContent(),
        );
        $response->assertSee('<th scope="col">Lang</th>', escape: false);
        $response->assertSee('<th scope="col">Status</th>', escape: false);
    }

    public function test_braced_cell_alignment_renders_column_and_cell_alignment(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('|= Item |={>} Qty |={~} Note |');
        $response->assertSee('<th scope="col" style="text-align: right;">Qty</th>', escape: false);
        $response->assertSee('<td style="text-align: center;">fresh</td>', escape: false);
        $response->assertSee('<td style="text-align: left;">3</td>', escape: false);
    }

    public function test_span_markers_render_rowspan_and_colspan(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('| Total | 46 | < |');
        $response->assertSee('<td rowspan="2">North</td>', escape: false);
        $response->assertSee('<td colspan="2">46</td>', escape: false);
    }

    public function test_continuation_row_appends_to_the_row_above(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('+ | the orchard |');
        $response->assertSee('<td>fresh from the orchard</td>', escape: false);
    }

    public function test_comment_line_keeps_the_list_tight(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('%% TODO: link the release notes');
        $response->assertSee("<li>Install the package</li>\n  <li>Publish the config</li>", escape: false);
        $response->assertDontSee('<p>Install the package</p>', escape: false);
    }

    public function test_extension_examples_use_canonical_table_headers(): void
    {
        $response = $this->get('/extensions');

        $response->assertSee('|= Name |= Role |');
        $this->assertDoesNotMatchRegularExpression(
            '/^\|(?:\s*:?-+:?\s*\|)+$/m',
            $response->getContent(),
        );
    }

    public function test_footnotes_render_endnotes_section(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('role="doc-endnotes"', escape: false);
    }

    public function test_escaped_block_marker_stays_literal(): void
    {
        $response = $this->get('/syntax');

        // The escaped "=== This stays literal" must not become an <h3>, while
        // the unescaped heading must.
        $response->assertDontSee('<h3>This stays literal', escape: false);
        $response->assertSee('\=== This stays literal');
        $response->assertSee('This is a real heading');
    }

    public function test_continuation_marker_attaches_the_quote_to_the_item(): void
    {
        $response = $this->get('/syntax');

        $response->assertSeeInOrder(['<li>Install the package', '<blockquote><p>Run composer from the project root.</p></blockquote>', '</li>'], escape: false);
    }

    public function test_csv_and_tsv_fences_render_as_tables(): void
    {
        $response = $this->get('/syntax');

        $response->assertSee('<td>Pear, green</td>', escape: false);
        $response->assertSee('<th scope="col">Lang</th>', escape: false);
    }
}
