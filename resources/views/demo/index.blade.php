@extends('layouts.app')

@section('title', 'Laravel Carve Demo')

@section('body')
<div class="card">
    <h1>Laravel Carve Demo</h1>
    <p>This application demonstrates the <code>markup-carve/laravel-carve</code> package.</p>
    <p>Laravel Carve 0.2.2 with Carve PHP 0.2.1: typed options, AST 3.0 identity, and corrected long arrows.</p>
    <p>
        <a href="https://github.com/markup-carve/laravel-carve" target="_blank">GitHub</a>
        ·
        <a href="https://github.com/markup-carve/carve" target="_blank">Carve</a>
        ·
        Laravel {{ app()->version() }}
    </p>
</div>

<div class="columns">
    <div class="card">
        <h2>@@carve Directive</h2>
        <p>Convert Carve to HTML using the <code>@@carve</code> Blade directive.</p>
        <pre><code>@@carve($article->body)</code></pre>
        <p><a href="{{ route('blade_directive') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Carve Facade</h2>
        <p>Use <code>Carve::toHtml()</code> for inline strings.</p>
        <pre><code>&#123;!! Carve::toHtml($content) !!&#125;</code></pre>
        <p><a href="{{ route('facade') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Service Injection</h2>
        <p>Inject <code>CarveConverterInterface</code> or <code>CarveManager</code>.</p>
        <pre><code>$html = $carve->toHtml($content);</code></pre>
        <p><a href="{{ route('service') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Authoring</h2>
        <p>Rendered values, model casts, components, document views, profiles and imports.</p>
        <pre><code>$document = Carve::render($source);</code></pre>
        <p><a href="{{ route('authoring') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Form Integration</h2>
        <p>Use <code>ValidCarve</code> rule in Form Requests.</p>
        <pre><code>'body' => [new ValidCarve()]</code></pre>
        <p><a href="{{ route('form') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Safe Rendering</h2>
        <p>XSS protection for untrusted user content.</p>
        <pre><code>'raw_html' => false</code></pre>
        <p><a href="{{ route('safe_mode') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Static Mode</h2>
        <p>Graceful degradation for print, PDF and email targets.</p>
        <pre><code>'mode' => 'static'</code></pre>
        <p><a href="{{ route('static_mode') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Plain Text</h2>
        <p>Extract plain text for indexing or previews.</p>
        <pre><code>@@carveText($article->body)</code></pre>
        <p><a href="{{ route('plain_text') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Includes</h2>
        <p>Render trusted file-backed content or resolve dynamic snippets from application configuration.</p>
        <pre><code>Carve::toHtmlFileWithReport($path)</code></pre>
        <p><a href="{{ route('includes') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Extensions</h2>
        <p>Bundled extensions: autolink, TOC placement, wikilinks, tabs, code groups and more. Mentions and admonitions are core syntax.</p>
        <pre><code>'extensions' => [
    ['type' => 'toc_placement'],
    ['type' => 'wikilinks'],
]</code></pre>
        <p><a href="{{ route('extensions') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Live Diagram Gallery</h2>
        <p>All eight fenced-diagram types drawn live: Mermaid, PlantUML, Graphviz, D2,
           Vega-Lite, WaveDrom, Chart.js and ABC - plus the sanitized SVG image fence.</p>
        <pre><code>['type' => 'fenced_render',
 'language' => 'vega-lite',
 'content_mode' => 'json']</code></pre>
        <p><a href="{{ route('diagrams') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Syntax &amp; What is New</h2>
        <p>Inline literals, definition lists, footnotes, tight vs loose lists, smart
           typography and escaped block markers.</p>
        <pre><code>Type !`*strong*` to show
the literal delimiters.</code></pre>
        <p><a href="{{ route('syntax') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Render Targets</h2>
        <p>One source, four outputs: HTML, plain text, Markdown and ANSI terminal.</p>
        <pre><code>$carve->toMarkdown($src);
$carve->toAnsi($src);</code></pre>
        <p><a href="{{ route('render_targets') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Editor Preview Metadata</h2>
        <p>Trusted symbol replacements and <code>data-source-line</code> markers for editor preview synchronization.</p>
        <pre><code>'symbols' => ['spark' => '✦'],
'source_lines' => true,</code></pre>
        <p><a href="{{ route('editor_preview') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Tiptap Document Round Trip</h2>
        <p>Store editor JSON through <code>AsCarveDocument</code>, then read its Carve source and rendered HTML.</p>
        <pre><code>$post->body = $tiptap->fromCarve($source);</code></pre>
        <p><a href="{{ route('tiptap') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Profiles and Options</h2>
        <p>URL policy, heading ids, sections, labels and strict losses per profile, plus <code>Str</code> macros, the parsed tree, <code>Carve::format()</code> and a custom output writer.</p>
        <pre><code>'url_policy' => ['allow' => ['https']],</code></pre>
        <p><a href="{{ route('options') }}">View Demo &rarr;</a></p>
    </div>

    <div class="card">
        <h2>Extension Catalog</h2>
        <p>Every extension name a profile accepts, each rendered from a sample.</p>
        <pre><code>ExtensionFactory::types()</code></pre>
        <p><a href="{{ route('extension_catalog') }}">View Demo &rarr;</a></p>
    </div>
</div>
@endsection
