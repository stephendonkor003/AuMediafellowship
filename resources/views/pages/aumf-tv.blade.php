@extends('layouts.public')

@section('title', ($pageData['hero']['title'] ?? 'AUMF TV') . ' - AU Media Fellowship')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/aumf-tv.css') }}">
@endpush

@section('content')
    <section class="fellowship-page-hero">
        <div class="hero-image" style="background-image:url('{{ $pageData['hero']['images'][0] ?? asset('images/flagships/au7.jpg') }}');"></div>
        <div class="hero-copy">
            <span class="hero-kicker">{{ $pageData['hero']['label'] ?? 'AUMF TV' }}</span>
            <h1>{{ $pageData['hero']['title'] ?? 'AUMF TV' }}</h1>
            <p>{{ $pageData['hero']['subtitle'] ?? 'Watch approved fellowship videos and explore the platform reading room.' }}</p>
        </div>
    </section>

    <section class="content-section aumf-tv-section">
        <div class="fellowship-shell">
            <div class="tv-browser">
                <div class="tv-browser-head">
                    <div>
                        <span class="tv-kicker">Media Hub</span>
                        <h2>Browse AUMF TV without the clutter</h2>
                        <p>Switch between videos and the reading room, filter the library quickly, and sort content by what matters.</p>
                    </div>
                    <div class="tv-browser-stats">
                        <div class="tv-stat-tile">
                            <strong>{{ count($videos) }}</strong>
                            <span>Approved Videos</span>
                        </div>
                        <div class="tv-stat-tile">
                            <strong>{{ count($books) }}</strong>
                            <span>Reading Items</span>
                        </div>
                    </div>
                </div>

                <div class="tv-toolbar">
                    <div class="tv-tab-group" id="tvPanelTabs">
                        <button type="button" class="tv-tab active" data-panel="videos">Video Hub</button>
                        <button type="button" class="tv-tab" data-panel="books">Reading Room</button>
                    </div>
                    <div class="tv-toolbar-tools">
                        <div class="tv-search">
                            <input type="search" id="tvSearch" placeholder="Search videos, fellows, cohorts, books">
                        </div>
                        <button type="button" class="tv-ghost-btn" id="tvClearSearch">Clear</button>
                    </div>
                </div>

                <section class="tv-panel active" id="tvVideosPanel" data-panel="videos">
                    <div class="tv-filter-bar">
                        <div class="tv-filter-group">
                            <label class="tv-filter-control">
                                <span>Cohort</span>
                                <select id="tvVideoFilter"></select>
                            </label>
                            <label class="tv-filter-control">
                                <span>Sort</span>
                                <select id="tvVideoSort">
                                    <option value="newest">Newest First</option>
                                    <option value="oldest">Oldest First</option>
                                    <option value="title">Title A-Z</option>
                                    <option value="author">Fellow A-Z</option>
                                </select>
                            </label>
                        </div>
                        <p class="tv-results-note" id="tvVideoStatus">{{ count($videos) }} videos available</p>
                    </div>

                    <div class="tv-panel-grid">
                        <div class="tv-main-stage">
                            <div class="tv-stage-head">
                                <div>
                                    <span class="tv-kicker">Now Showing</span>
                                    <h2 id="tvVideoTitle">Loading featured video...</h2>
                                    <p id="tvVideoMeta">Preparing stream</p>
                                </div>
                            </div>

                            <div class="tv-player-frame" id="tvPlayerFrame"></div>
                            <div class="tv-summary-block">
                                <h3>About this video</h3>
                                <p class="tv-summary" id="tvVideoSummary"></p>
                            </div>
                        </div>

                        <aside class="tv-library-panel">
                            <div class="tv-playlist-head">
                                <h3>Video Library</h3>
                                <span id="tvVideoCount">{{ count($videos) }} items</span>
                            </div>
                            <div class="tv-playlist-list" id="tvVideoRail"></div>
                        </aside>
                    </div>
                </section>

                <section class="tv-panel" id="tvBooksPanel" data-panel="books">
                    <div class="tv-filter-bar">
                        <div class="tv-filter-group">
                            <label class="tv-filter-control">
                                <span>Category</span>
                                <select id="tvBookFilter"></select>
                            </label>
                            <label class="tv-filter-control">
                                <span>Sort</span>
                                <select id="tvBookSort">
                                    <option value="newest">Newest First</option>
                                    <option value="oldest">Oldest First</option>
                                    <option value="title">Title A-Z</option>
                                    <option value="category">Category A-Z</option>
                                </select>
                            </label>
                        </div>
                        <p class="tv-results-note" id="tvBookStatus">{{ count($books) }} reading items available</p>
                    </div>

                    <div class="tv-panel-grid">
                        <div class="tv-reader-panel">
                            <div class="tv-stage-head">
                                <div>
                                    <span class="tv-kicker">Reading Room</span>
                                    <h2 id="tvBookTitle">Loading reading room...</h2>
                                    <p id="tvBookMeta">Choose a document to open it here.</p>
                                </div>
                                <div class="tv-reader-controls">
                                    <button type="button" class="tv-ghost-btn" id="tvPrevPage">Prev Page</button>
                                    <span id="tvPageCount">Page 1</span>
                                    <button type="button" class="tv-ghost-btn" id="tvNextPage">Next Page</button>
                                </div>
                            </div>

                            <div class="tv-reader-frame" id="tvReaderFrame"></div>
                            <div class="tv-reader-actions">
                                <a href="#" id="tvOpenDocument" target="_blank" rel="noopener" class="tv-open-link">Open document</a>
                            </div>
                        </div>

                        <aside class="tv-library-panel">
                            <div class="tv-playlist-head">
                                <h3>Books & Documents</h3>
                                <span id="tvBookCount">{{ count($books) }} items</span>
                            </div>
                            <div class="tv-book-list" id="tvBookRail"></div>
                        </aside>
                    </div>
                </section>
            </div>
        </div>
    </section>

    <script type="application/json" id="aumfTvPayload">
        {!! json_encode(['videos' => $videos, 'books' => $books], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@push('scripts')
<script>
(function () {
    const payloadNode = document.getElementById('aumfTvPayload');
    if (!payloadNode) return;

    const payload = JSON.parse(payloadNode.textContent || '{}');
    const state = {
        videos: (payload.videos || []).map((item) => ({
            ...item,
            sort_date: Number(item.sort_date || 0),
        })),
        books: (payload.books || []).map((item) => ({
            ...item,
            sort_date: Number(item.sort_date || 0),
        })),
        filteredVideos: [],
        filteredBooks: [],
        videoIndex: 0,
        bookIndex: 0,
        bookPage: 1,
        activePanel: 'videos',
        videoFilter: 'all',
        videoSort: 'newest',
        bookFilter: 'all',
        bookSort: 'newest'
    };

    const els = {
        tabs: Array.from(document.querySelectorAll('#tvPanelTabs [data-panel]')),
        panels: Array.from(document.querySelectorAll('.tv-panel')),
        player: document.getElementById('tvPlayerFrame'),
        videoTitle: document.getElementById('tvVideoTitle'),
        videoMeta: document.getElementById('tvVideoMeta'),
        videoSummary: document.getElementById('tvVideoSummary'),
        videoRail: document.getElementById('tvVideoRail'),
        videoCount: document.getElementById('tvVideoCount'),
        videoStatus: document.getElementById('tvVideoStatus'),
        videoFilter: document.getElementById('tvVideoFilter'),
        videoSort: document.getElementById('tvVideoSort'),
        bookTitle: document.getElementById('tvBookTitle'),
        bookMeta: document.getElementById('tvBookMeta'),
        bookRail: document.getElementById('tvBookRail'),
        bookCount: document.getElementById('tvBookCount'),
        bookStatus: document.getElementById('tvBookStatus'),
        bookFilter: document.getElementById('tvBookFilter'),
        bookSort: document.getElementById('tvBookSort'),
        reader: document.getElementById('tvReaderFrame'),
        openDocument: document.getElementById('tvOpenDocument'),
        pageCount: document.getElementById('tvPageCount'),
        prevPage: document.getElementById('tvPrevPage'),
        nextPage: document.getElementById('tvNextPage'),
        search: document.getElementById('tvSearch'),
        clearSearch: document.getElementById('tvClearSearch')
    };

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[character]));
    }

    function normalize(value) {
        return String(value || '').trim().toLowerCase();
    }

    function setPanel(panel) {
        state.activePanel = panel;
        els.tabs.forEach((button) => {
            button.classList.toggle('active', button.dataset.panel === panel);
        });
        els.panels.forEach((section) => {
            section.classList.toggle('active', section.dataset.panel === panel);
        });
    }

    function buildSelectOptions() {
        const videoOptions = Array.from(new Set(state.videos.map((item) => item.cohort).filter(Boolean))).sort();
        const bookOptions = Array.from(new Set(state.books.map((item) => item.category).filter(Boolean))).sort();

        els.videoFilter.innerHTML = '<option value="all">All Cohorts</option>' + videoOptions.map((value) => '<option value="' + escapeHtml(value) + '">' + escapeHtml(value) + '</option>').join('');
        els.bookFilter.innerHTML = '<option value="all">All Categories</option>' + bookOptions.map((value) => '<option value="' + escapeHtml(value) + '">' + escapeHtml(value) + '</option>').join('');
    }

    function sortItems(items, sortKey, type) {
        const sorted = [...items];

        sorted.sort((left, right) => {
            if (sortKey === 'oldest') {
                return left.sort_date - right.sort_date;
            }
            if (sortKey === 'title') {
                return String(left.title || '').localeCompare(String(right.title || ''));
            }
            if (sortKey === 'author' && type === 'videos') {
                return String(left.author || '').localeCompare(String(right.author || ''));
            }
            if (sortKey === 'category' && type === 'books') {
                return String(left.category || '').localeCompare(String(right.category || ''));
            }

            return right.sort_date - left.sort_date;
        });

        return sorted;
    }

    function updateStatusText() {
        els.videoStatus.textContent = state.filteredVideos.length + ' of ' + state.videos.length + ' videos';
        els.bookStatus.textContent = state.filteredBooks.length + ' of ' + state.books.length + ' reading items';
    }

    function applyFilters() {
        const query = normalize(els.search.value);

        state.filteredVideos = sortItems(state.videos.filter((item) => {
            const matchesQuery = [item.title, item.summary, item.author, item.cohort].join(' ').toLowerCase().includes(query);
            const matchesFilter = state.videoFilter === 'all' || item.cohort === state.videoFilter;
            return matchesQuery && matchesFilter;
        }), state.videoSort, 'videos');

        state.filteredBooks = sortItems(state.books.filter((item) => {
            const matchesQuery = [item.title, item.summary, item.category, item.published_at].join(' ').toLowerCase().includes(query);
            const matchesFilter = state.bookFilter === 'all' || item.category === state.bookFilter;
            return matchesQuery && matchesFilter;
        }), state.bookSort, 'books');

        state.videoIndex = Math.min(state.videoIndex, Math.max(0, state.filteredVideos.length - 1));
        state.bookIndex = Math.min(state.bookIndex, Math.max(0, state.filteredBooks.length - 1));
        state.bookPage = 1;

        updateStatusText();
        renderVideoPlayer();
        renderVideoRail();
        renderBookViewer();
        renderBookRail();
    }

    function renderVideoPlayer() {
        const item = state.filteredVideos[state.videoIndex];
        if (!item) {
            els.player.innerHTML = '<div class="tv-empty">No videos available.</div>';
            els.videoTitle.textContent = 'No videos available';
            els.videoMeta.textContent = '';
            els.videoSummary.textContent = '';
            return;
        }

        els.videoTitle.textContent = item.title;
        els.videoMeta.textContent = [item.author, item.cohort, item.published_at].filter(Boolean).join(' · ');
        els.videoSummary.textContent = item.summary || '';

        const isEmbed = item.embed_url && item.embed_url.includes('youtube.com/embed');
        if (isEmbed) {
            els.player.innerHTML = '<iframe src="' + item.embed_url + '" title="' + item.title.replace(/"/g, '&quot;') + '" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
            return;
        }

        els.player.innerHTML = '<video controls preload="metadata" poster="' + item.thumbnail + '"><source src="' + (item.video_url || '') + '"></video>';
    }

    function renderVideoRail() {
        els.videoCount.textContent = state.filteredVideos.length + ' items';
        els.videoRail.innerHTML = state.filteredVideos.map((item, index) => {
            return '<button class="tv-card ' + (index === state.videoIndex ? 'active' : '') + '" data-video-index="' + index + '">' +
                '<img src="' + escapeHtml(item.thumbnail) + '" alt="' + escapeHtml(item.title) + '">' +
                '<div class="tv-card-copy">' +
                    '<strong>' + escapeHtml(item.title) + '</strong>' +
                    '<span>' + escapeHtml([item.author, item.cohort, item.published_at].filter(Boolean).join(' · ')) + '</span>' +
                '</div>' +
            '</button>';
        }).join('');

        els.videoRail.querySelectorAll('[data-video-index]').forEach((button) => {
            button.addEventListener('click', () => {
                state.videoIndex = Number(button.getAttribute('data-video-index')) || 0;
                renderVideoPlayer();
                renderVideoRail();
            });
        });
    }

    function renderBookViewer() {
        const item = state.filteredBooks[state.bookIndex];
        if (!item) {
            els.reader.innerHTML = '<div class="tv-empty">No documents available.</div>';
            els.bookTitle.textContent = 'No documents available';
            els.bookMeta.textContent = '';
            els.pageCount.textContent = 'Page 1';
            els.openDocument.href = '#';
            els.prevPage.disabled = true;
            els.nextPage.disabled = true;
            return;
        }

        els.bookTitle.textContent = item.title;
        els.bookMeta.textContent = [item.category || 'Reading Room', item.published_at].filter(Boolean).join(' · ');
        els.openDocument.href = item.file_url || '#';
        els.pageCount.textContent = 'Page ' + state.bookPage;
        els.prevPage.disabled = state.bookPage <= 1;
        els.nextPage.disabled = !item.is_pdf;

        if (!item.is_pdf) {
            els.reader.innerHTML = '<div class="tv-empty">This document is not a PDF. Use the open button to read it in a new tab.</div>';
            return;
        }

        const readerUrl = item.file_url + '#toolbar=0&page=' + state.bookPage;
        els.reader.innerHTML = '<iframe src="' + readerUrl + '" loading="lazy" title="' + escapeHtml(item.title) + '"></iframe>';
    }

    function renderBookRail() {
        els.bookCount.textContent = state.filteredBooks.length + ' items';
        els.bookRail.innerHTML = state.filteredBooks.map((item, index) => {
            return '<button class="tv-book-card ' + (index === state.bookIndex ? 'active' : '') + '" data-book-index="' + index + '">' +
                '<div class="tv-book-cover"><span>' + (item.is_pdf ? 'PDF' : 'DOC') + '</span></div>' +
                '<div class="tv-card-copy">' +
                    '<strong>' + escapeHtml(item.title) + '</strong>' +
                    '<span>' + escapeHtml([item.category || 'Reading Room', item.published_at].filter(Boolean).join(' · ')) + '</span>' +
                '</div>' +
            '</button>';
        }).join('');

        els.bookRail.querySelectorAll('[data-book-index]').forEach((button) => {
            button.addEventListener('click', () => {
                state.bookIndex = Number(button.getAttribute('data-book-index')) || 0;
                state.bookPage = 1;
                renderBookViewer();
                renderBookRail();
            });
        });
    }

    els.tabs.forEach((button) => {
        button.addEventListener('click', () => setPanel(button.dataset.panel));
    });
    els.search.addEventListener('input', applyFilters);
    els.clearSearch.addEventListener('click', () => {
        els.search.value = '';
        applyFilters();
    });
    els.videoFilter.addEventListener('change', () => {
        state.videoFilter = els.videoFilter.value;
        state.videoIndex = 0;
        applyFilters();
    });
    els.videoSort.addEventListener('change', () => {
        state.videoSort = els.videoSort.value;
        state.videoIndex = 0;
        applyFilters();
    });
    els.bookFilter.addEventListener('change', () => {
        state.bookFilter = els.bookFilter.value;
        state.bookIndex = 0;
        applyFilters();
    });
    els.bookSort.addEventListener('change', () => {
        state.bookSort = els.bookSort.value;
        state.bookIndex = 0;
        applyFilters();
    });
    els.prevPage.addEventListener('click', () => {
        state.bookPage = Math.max(1, state.bookPage - 1);
        renderBookViewer();
    });
    els.nextPage.addEventListener('click', () => {
        state.bookPage += 1;
        renderBookViewer();
    });

    buildSelectOptions();
    setPanel(state.activePanel);
    applyFilters();
})();
</script>
@endpush
