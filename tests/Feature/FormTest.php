<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class FormTest extends TestCase
{
    public function test_leading_spaces_reach_the_renderer(): void
    {
        $response = $this->post('/form', [
            'title' => ' Test ',
            'body' => "  = Heading\n  prose",
            'comment' => "  - one\n  - two",
        ]);

        $response->assertRedirect('/form')->assertSessionHasNoErrors();
        $response->assertSessionHas('article.title', 'Test');
        $response->assertSessionHas('article.body', "  = Heading\n  prose");
        $preview = session('article.preview');
        $this->assertStringContainsString('<p>prose</p>', $preview['body_html']);
        $this->assertMatchesRegularExpression('#<li>one</li>\s*<li>two</li>#', $preview['comment_html']);
    }

    public function test_a_blank_body_is_rejected(): void
    {
        foreach (["  \r\n ", "\u{A0}"] as $blank) {
            $this->post('/form', ['title' => 'Test', 'body' => $blank])
                ->assertSessionHasErrors(['body' => 'The body field is required.']);
        }
    }

    public function test_a_zero_comment_is_shown(): void
    {
        $this->post('/form', ['title' => 'Test', 'body' => 'Hello', 'comment' => '0']);

        $this->assertSame('<p>0</p>', trim(session('article.preview')['comment_html']));
    }
}
