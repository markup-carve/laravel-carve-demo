@extends('layouts.app')

@section('title', 'Carve Syntax & What is New')

@section('body')
<div class="card">
    <h1>Carve Syntax &amp; What is New</h1>
    <p>Carve is a lightweight markup language with one syntax, one meaning, and the same HTML
       from every implementation. This page opens with the late Carve 0.2 additions -
       <strong>snippets</strong>, the <strong>leaf extension line</strong>,
       <strong>typed metadata blocks</strong> and the <strong>glued div name</strong> -
       followed by inline literals and the convergence behaviors worth knowing when you
       author Carve. Every sample below is rendered live through the
       <code>syntax</code> converter profile.</p>
</div>

@foreach ($samples as $sample)
<div class="card">
    <h2>{{ $sample['title'] }}</h2>
    <p>{{ $sample['blurb'] }}</p>
    <div class="columns">
        <div>
            <h3>Carve source</h3>
            <pre><code>{{ $sample['source'] }}</code></pre>
        </div>
        <div>
            <h3>Rendered</h3>
            <div class="rendered carve">{!! $sample['html'] !!}</div>
        </div>
    </div>
</div>
@endforeach
@endsection
