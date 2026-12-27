@extends('layouts.app')

@section('title', 'Extensions Demo')

@section('body')
<div class="card">
    <h1>Extensions Demo</h1>
    <p>Carve supports various extensions to enhance markup capabilities. All bundled markup-carve/carve-php extensions are available - autolink, mentions, table of contents, wikilinks, admonitions, tabs, code groups and more.</p>
</div>

<div class="card">
    <h2>Autolink</h2>
    <p>Automatically converts bare URLs to clickable links.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $autolink_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $autolink_html !!}</div>
        </div>
    </div>
    <pre><code>['type' => 'autolink']</code></pre>
</div>

<div class="card">
    <h2>External Links</h2>
    <p>Adds <code>target="_blank"</code> and <code>rel="noopener noreferrer"</code> to external links.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $external_links_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $external_links_html !!}</div>
        </div>
    </div>
    <pre><code>['type' => 'external_links']</code></pre>
</div>

<div class="card">
    <h2>Smart Quotes</h2>
    <p>Converts straight quotes to typographic ("curly") quotes.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $smart_quotes_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $smart_quotes_html !!}</div>
        </div>
    </div>
    <pre><code>['type' => 'smart_quotes']</code></pre>
</div>

<div class="card">
    <h2>Heading Permalinks</h2>
    <p>Adds anchor links to headings for easy linking.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $heading_permalinks_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $heading_permalinks_html !!}</div>
        </div>
    </div>
    <pre><code>[
    'type' => 'heading_permalinks',
    'symbol' => '#',
    'css_class' => 'heading-anchor',
]</code></pre>
</div>

<div class="card">
    <h2>Mentions</h2>
    <p>Converts @username to clickable profile links. Mentions are core Carve 0.2 syntax; the <code>social</code> setting gives them a URL.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $mentions_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $mentions_html !!}</div>
        </div>
    </div>
    <pre><code>'social' => ['mentionUrl' => 'https://github.com/{name}'],</code></pre>
</div>

<div class="card">
    <h2>Table of Contents</h2>
    <p>Generates a table of contents from headings where a <code>::: toc</code> block stands. Without a placement block, <code>table_of_contents</code> prepends it instead.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $toc_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $toc_html !!}</div>
        </div>
    </div>
    <pre><code>'toc_placement',
['type' => 'heading_permalinks'],</code></pre>
</div>

<div class="card">
    <h2>Wikilinks</h2>
    <p>Links <code>:wiki[Page Name]</code> and <code>:wiki[Page Name|label]</code> through a URL template.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $wikilinks_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $wikilinks_html !!}</div>
        </div>
    </div>
    <pre><code>[
    'type' => 'wikilinks',
    'url_template' => '/extensions?wiki={page}',
    'css_class' => 'wiki-link',
]</code></pre>
</div>

<div class="card">
    <h2>Default Attributes</h2>
    <p>Automatically adds default attributes to elements by type (e.g., lazy loading for images).</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $default_attrs_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered (inspect HTML)</h3>
            <div class="rendered carve">{!! $default_attrs_html !!}</div>
        </div>
    </div>
    <pre><code>[
    'type' => 'default_attributes',
    'defaults' => [
        'image' => ['loading' => 'lazy', 'decoding' => 'async'],
        'table' => ['class' => 'table table-striped'],
        'link' => ['class' => 'styled-link'],
    ],
]</code></pre>
</div>

<div class="card">
    <h2>Frontmatter</h2>
    <p>Recognizes YAML, TOML and JSON frontmatter blocks at the start of documents. <code>meta()</code> decodes JSON, and YAML when <code>symfony/yaml</code> is installed; it returns an empty array for TOML.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $frontmatter_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $frontmatter_html !!}</div>
            <h3>RenderedCarve::meta()</h3>
            <pre><code>{{ json_encode($frontmatter_meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
        </div>
    </div>
    <p>Frontmatter is core Carve 0.2 syntax: it renders nothing, and <code>Carve::render($source)->meta()</code> reads it.</p>
</div>

<div class="card">
    <h2>Semantic Spans</h2>
    <p>Converts span attributes to semantic HTML5 elements: <code>&lt;kbd&gt;</code>, <code>&lt;dfn&gt;</code>, <code>&lt;abbr&gt;</code>.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $semantic_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $semantic_html !!}</div>
        </div>
    </div>
    <pre><code>['type' => 'semantic_span']</code></pre>
</div>

<div class="card">
    <h2>Mermaid Diagrams</h2>
    <p>A <code>mermaid</code> fence renders as a diagram in the browser; in static
       mode the source is preserved (graceful degradation).</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $mermaid_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $mermaid_html !!}</div>
        </div>
    </div>
    <h3>Configuration</h3>
    <pre><code>'with_mermaid' => [
    'extensions' => [
        ['type' => 'mermaid'],
    ],
],</code></pre>
</div>

<div class="card">
    <h2>Code Group</h2>
    <p>Transforms code-group divs into tabbed code block interfaces. Click the tabs below!</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $code_group_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $code_group_html !!}</div>
        </div>
    </div>
    <pre><code>['type' => 'code_group']</code></pre>
</div>

<div class="card">
    <h2>Admonition</h2>
    <p>Styled callout blocks for notes, tips, warnings, etc.</p>
    <div class="columns">
        <div>
            <h3>Source</h3>
            <pre><code>{{ $admonition_source }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $admonition_html !!}</div>
        </div>
    </div>
    <pre><code>['type' => 'admonition']</code></pre>
</div>
@endsection
