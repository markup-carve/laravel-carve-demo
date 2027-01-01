<?php

declare(strict_types=1);

namespace Tests\Feature;

use Dom\Element;
use Dom\HTMLDocument;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Reads the HTML of every example page: each id is there once, and each link, label and ARIA reference has a target.
 */
class PageReferencesTest extends TestCase
{
    private const ID_REFERENCES = [
        'for', 'form', 'list', 'headers', 'popovertarget',
        'aria-activedescendant', 'aria-controls', 'aria-describedby', 'aria-details',
        'aria-errormessage', 'aria-flowto', 'aria-labelledby', 'aria-owns',
    ];

    public function test_every_page_has_unique_ids_and_reachable_references(): void
    {
        $pages = [];
        foreach (array_keys(config('demo-pages.pages')) as $name) {
            $pages[route($name, absolute: false)] = (string) $this->get(route($name))->assertOk()->getContent();
        }

        $this->assertSame([], self::problems($pages));
    }

    public function test_form_preview_keeps_the_ids_of_body_and_comment_apart(): void
    {
        $text = "= Notes\n\nSee [Notes](#Notes).[^1]\n\n::: tip \"Title\"\nText\n:::\n\n[^1]: A note.";
        $this->post('/form', ['title' => 'Notes', 'body' => $text, 'comment' => $text])->assertRedirect('/form');
        $html = (string) $this->get('/form')->assertOk()->getContent();

        $this->assertSame(2, substr_count($html, '<aside class="admonition tip"'));
        $this->assertSame([], self::problems(['/form' => $html]));
    }

    /**
     * @param  list<string>  $ids
     */
    #[DataProvider('prefixedIds')]
    public function test_parts_of_a_page_have_their_own_id_prefix(string $path, array $ids): void
    {
        $response = $this->get($path)->assertOk();
        foreach ($ids as $id) {
            $response->assertSee(' id="'.$id.'"', false);
        }
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function prefixedIds(): iterable
    {
        yield 'blade directive' => ['/blade-directive', ['article-Features', 'comment-User-Comment']];
        yield 'service' => ['/service', ['comment-User-Comment']];
        yield 'authoring' => ['/authoring', ['post-Release-notes', 'import-markdown-Imported-Markdown', 'import-html-Imported-HTML']];
        yield 'static mode' => ['/static-mode', ['interactive-codegroup-1-tab-1']];
        yield 'includes' => ['/includes', ['file-adm-1', 'dynamic-adm-1']];
        yield 'extensions' => ['/extensions', ['permalinks-Introduction', 'toc-Chapter-1', 'frontmatter-Document-Title', 'code-group-codegroup-1-tab-1']];
        yield 'syntax' => ['/syntax', ['footnotes-fn1', 'escaped_markers-This-is-a-real-heading']];
        yield 'options' => ['/options', ['default-Über-uns']];
        yield 'extension catalog' => ['/extension-catalog', ['tabs-tabs-1-0', 'glossary-gloss-profile']];
    }

    public function test_the_check_reports_duplicates_and_missing_targets(): void
    {
        $html = '<!DOCTYPE html><p id="a"></p><p id="a"></p><a href="#b"></a><a href="#a"></a><a href="/other#c"></a><a href="other#g"></a><a href="?view=full#h"></a>'
            .'<a href="https://example.com/#d"></a><label for="e"></label><p aria-labelledby="a f"></p><a href="#%C3%BC"></a><p id="ü"></p>';

        $this->assertSame([
            '/page: id "a" occurs 2 times',
            '/page: href "#b" has no target',
            '/page: href "/other#c" has no target',
            '/page: href "other#g" has no target',
            '/page: href "?view=full#h" has no target',
            '/page: for "e" has no target',
            '/page: aria-labelledby "f" has no target',
        ], self::problems(['/page' => $html, '/other' => '<!DOCTYPE html><p id="a"></p>']));
    }

    /**
     * @param  array<string, string>  $pages  HTML by path
     * @return list<string>
     */
    private static function problems(array $pages): array
    {
        $documents = array_map(static fn (string $html): HTMLDocument => HTMLDocument::createFromString($html, LIBXML_NOERROR), $pages);
        $ids = array_map(self::ids(...), $documents);
        $problems = [];
        foreach ($documents as $path => $document) {
            foreach (array_count_values($ids[$path]) as $id => $count) {
                if ($count > 1) {
                    $problems[] = "{$path}: id \"{$id}\" occurs {$count} times";
                }
            }
            foreach ($document->querySelectorAll('*') as $element) {
                $missing = [...self::missingLinkTargets($element, $path, $ids), ...self::missingIdReferences($element, $ids[$path])];
                foreach ($missing as $problem) {
                    $problems[] = "{$path}: {$problem} has no target";
                }
            }
        }

        return $problems;
    }

    /**
     * @return list<string>
     */
    private static function ids(HTMLDocument $document): array
    {
        $ids = [];
        foreach ($document->querySelectorAll('[id]') as $element) {
            $ids[] = (string) $element->getAttribute('id');
        }

        return $ids;
    }

    /**
     * Fragments of links into the checked pages; a link to another site is not followed.
     *
     * @param  array<string, list<string>>  $ids
     * @return list<string>
     */
    private static function missingLinkTargets(Element $element, string $path, array $ids): array
    {
        $missing = [];
        foreach (['href', 'xlink:href'] as $name) {
            $url = (string) $element->getAttribute($name);
            if (! str_contains($url, '#')) {
                continue;
            }
            $root = rtrim(url('/'), '/');
            $link = UriResolver::resolve(new Uri($root.$path), new Uri($url));
            $address = (string) $link->withQuery('')->withFragment('');
            $target = str_starts_with($address.'/', $root.'/') ? substr($address, strlen($root)) ?: '/' : '';
            $fragment = rawurldecode($link->getFragment());
            if ($fragment !== '' && isset($ids[$target]) && ! in_array($fragment, $ids[$target], true)) {
                $missing[] = "{$name} \"{$url}\"";
            }
        }

        return $missing;
    }

    /**
     * @param  list<string>  $ids
     * @return list<string>
     */
    private static function missingIdReferences(Element $element, array $ids): array
    {
        $missing = [];
        foreach (self::ID_REFERENCES as $name) {
            $references = preg_split('/\s+/', (string) $element->getAttribute($name), -1, PREG_SPLIT_NO_EMPTY);
            foreach (array_diff($references ?: [], $ids) as $reference) {
                $missing[] = "{$name} \"{$reference}\"";
            }
        }

        return $missing;
    }
}
