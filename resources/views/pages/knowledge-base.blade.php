@extends('layouts.public')

@section('title', ($pageData['hero']['title'] ?? 'Knowledge Base') . ' - AU Media Fellowship')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
    @include('partials.cms-page-shell', ['pageData' => $pageData, 'link' => $link])

    <section class="content-section">
        <div class="section-header">
            <h2>Published Resource Library</h2>
        </div>
        <div class="fellowship-grid">
            @forelse($categories as $category)
                <article class="fellowship-card">
                    <span class="fellowship-tag">{{ $category->name }}</span>
                    <h3>{{ $category->description ?: 'Published documents and references.' }}</h3>
                    <p>{{ $category->documents->count() }} published item{{ $category->documents->count() !== 1 ? 's' : '' }}</p>
                    <div class="fellowship-meta-row" style="display:block;">
                        @foreach($category->documents->take(4) as $document)
                            <div style="margin-bottom:10px;">
                                <a href="{{ route('knowledge.download', $document->slug) }}" style="font-weight:600;color:#832a38;">
                                    {{ $document->title }}
                                </a>
                                @if($document->summary)
                                    <div style="font-size:13px;color:#58606b;margin-top:4px;">
                                        {{ \Illuminate\Support\Str::limit($document->summary, 110) }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </article>
            @empty
                <article class="fellowship-card">
                    <h3>No published resources yet</h3>
                    <p>Add categories and publish documents from the admin knowledge base.</p>
                </article>
            @endforelse
        </div>
    </section>

    @if($latestDocuments->isNotEmpty())
        <section class="content-section">
            <div class="section-header">
                <h2>Latest Documents</h2>
            </div>
            <div class="fellowship-grid">
                @foreach($latestDocuments as $document)
                    <article class="fellowship-card">
                        @if($document->category)
                            <span class="fellowship-tag">{{ $document->category->name }}</span>
                        @endif
                        <h3>{{ $document->title }}</h3>
                        <p>{{ $document->summary ?: 'Published knowledge-base document.' }}</p>
                        <div class="fellowship-meta-row">
                            <span>{{ strtoupper($document->type ?: 'file') }}</span>
                            <span>{{ $document->downloads }} downloads</span>
                        </div>
                        <a href="{{ route('knowledge.download', $document->slug) }}" class="dir-search-btn" style="display:inline-flex;margin-top:16px;">
                            <i class="fa-solid fa-download"></i> Open Resource
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
