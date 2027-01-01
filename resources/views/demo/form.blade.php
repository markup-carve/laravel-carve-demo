@extends('layouts.app')

@section('title', 'Form Demo')

@section('body')
<div class="card">
    <h1>Form Validation Demo</h1>
    <p>Use the <code>ValidCarve</code> rule in Form Requests to validate Carve markup.</p>
</div>

<div class="columns">
    <div class="card">
        <h2>Article Form</h2>

        @if (config('demo-pages.static_export'))
            <p class="warning">This form works only in a local checkout. Clone the repository and follow its <a href="https://github.com/markup-carve/laravel-carve-demo#installation">installation steps</a>.</p>
        @endif

        <form method="POST" action="{{ route('form.submit') }}">
            @csrf

            <fieldset @disabled(config('demo-pages.static_export'))>

            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" placeholder="Enter article title">
            @error('title')<div class="error">{{ $message }}</div>@enderror

            <label for="body">Body (Carve markup)</label>
            <textarea id="body" name="body" rows="10" placeholder="# My Article&#10;&#10;Write your content using *Carve* markup...">{{ old('body', $article->body) }}</textarea>
            @error('body')<div class="error">{{ $message }}</div>@enderror
            <small style="color: #666;">Supports <a href="https://github.com/markup-carve/carve" target="_blank">Carve markup</a></small>

            <label for="comment">Comment (strict Carve validation, raw HTML off in the preview)</label>
            <textarea id="comment" name="comment" rows="4" placeholder="Optional comment with strict Carve validation">{{ old('comment', $article->comment) }}</textarea>
            @error('comment')<div class="error">{{ $message }}</div>@enderror
            <small style="color: #666;">Uses strict validation and the <code>user_content</code> profile</small>

            <button type="submit">Preview Article</button>
            </fieldset>
        </form>
    </div>

    <div class="card">
        <h2>Code</h2>

        <h3>Form Request</h3>
        <pre><code>use MarkupCarve\LaravelCarve\Rules\ValidCarve;

class ArticleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', new ValidCarve()],
            'comment' => ['nullable', 'string', new ValidCarve(strict: true)],
        ];
    }
}</code></pre>

        <h3>Blade Render</h3>
        <pre><code>{{-- Trusted content --}}
@@carve($article->body, idPrefix: 'body-')

{{-- User content (raw HTML off) --}}
&#123;!! Carve::toHtml($comment, 'user_content', 'comment-') !!&#125;</code></pre>
    </div>
</div>

@if ($preview)
<div class="card">
    <h2>Preview</h2>

    <h3>{{ $preview['title'] }}</h3>

    <div class="rendered carve">
        {!! $preview['body_html'] !!}
    </div>

    @if ($preview['comment_html'])
    <h4>Comment</h4>
    <div class="rendered carve safe">
        <span class="badge badge-safe">raw HTML off</span>
        {!! $preview['comment_html'] !!}
    </div>
    @endif
</div>
@endif
@endsection
