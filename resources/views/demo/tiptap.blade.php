@extends('layouts.app')

@section('title', 'Tiptap Document Round Trip')

@section('body')
<div class="card">
    <h1>Tiptap document round trip</h1>
    <p>Laravel Carve 0.2.2 includes <code>AsCarveDocument</code> for a Tiptap JSON column. The cast stores editor JSON unchanged and exposes Carve source, HTML, plain text and lint findings through the typed 0.2.2 engine.</p>
    <pre><code>use MarkupCarve\LaravelCarve\Casts\AsCarveDocument;

protected function casts(): array
{
    return ['body' => AsCarveDocument::class];
}</code></pre>
</div>
<div class="columns">
    <div class="card">
        <h2>Carve input</h2>
        <pre><code>{{ $source }}</code></pre>
        <h3>Canonical source after the round trip</h3>
        <pre><code>{{ $round_trip }}</code></pre>
    </div>
    <div class="card">
        <h2>Rendered from the cast</h2>
        <div class="rendered carve">{!! $html !!}</div>
        <h3>Plain text</h3>
        <pre><code>{{ $plain_text }}</code></pre>
        <p>Lint findings: {{ $lint_count }}</p>
    </div>
</div>
<div class="card">
    <h2>Tiptap JSON for setContent()</h2>
    <p><code>TiptapConverter::fromCarve()</code> creates the editor document. Assigning it to the cast checks for content the Carve bridge would lose, then stores the JSON column. Reading the cast gives a <code>CarveDocument</code> that converts it back.</p>
    <details>
        <summary>Show the editor document</summary>
        <pre><code>{{ $editor_json }}</code></pre>
    </details>
    <details>
        <summary>Stored JSON column</summary>
        <pre><code>{{ $stored_json }}</code></pre>
    </details>
</div>
@endsection
