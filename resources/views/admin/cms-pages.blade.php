@extends('layouts.admin')

@section('title', 'Pages CMS')
@section('page-title', 'Pages CMS')

@section('content')
    <div class="page-header-banner">
        <div class="page-header-text">
            <h1><i class="fa-solid fa-file-pen"></i> Pages CMS</h1>
            <p>Manage the public page structure, page content, and the modules connected to each live page.</p>
        </div>
    </div>

    <div class="settings-card">
        <div class="settings-card-header">
            <h3>Core Public Pages</h3>
        </div>
        <div class="settings-card-body">
            <table class="admin-table compact">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Path</th>
                        <th>Status</th>
                        <th>Content</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registry as $page)
                        <tr>
                            <td>{{ $page['label'] }}</td>
                            <td>{{ $page['path'] }}</td>
                            <td>{{ $page['is_active'] ? 'Live' : 'Draft' }}</td>
                            <td>{{ $page['has_content'] ? 'Configured' : 'Needs setup' }}</td>
                            <td>{{ $page['description'] }}</td>
                            <td style="display:flex;gap:8px;flex-wrap:wrap;">
                                @if($page['link'])
                                    <a href="{{ route('admin.public.nav.design', $page['link']) }}" class="action-icon-btn" title="Design page">
                                        <i class="fa-solid fa-palette"></i>
                                    </a>
                                    <a href="{{ route('admin.public.nav.edit', $page['link']) }}" class="action-icon-btn" title="Edit navigation link">
                                        <i class="fa-solid fa-link"></i>
                                    </a>
                                @endif
                                <a href="{{ url($page['path']) }}" class="action-icon-btn" title="Open public page" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                @if($page['module_route'])
                                    <a href="{{ route($page['module_route']) }}" class="action-icon-btn" title="Manage records">
                                        <i class="fa-solid fa-database"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="settings-card" style="margin-top:14px;">
        <div class="settings-card-header">
            <h3>Footer CMS Pages</h3>
        </div>
        <div class="settings-card-body">
            <table class="admin-table compact">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Section</th>
                        <th>Path</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($footerPages as $page)
                        <tr>
                            <td>{{ $page->label }}</td>
                            <td>{{ $page->section }}</td>
                            <td>{{ $page->url }}</td>
                            <td>{{ $page->is_active ? 'Live' : 'Draft' }}</td>
                            <td style="display:flex;gap:8px;flex-wrap:wrap;">
                                <a href="{{ route('admin.public.footer.design', $page) }}" class="action-icon-btn" title="Design page">
                                    <i class="fa-solid fa-palette"></i>
                                </a>
                                <a href="{{ route('admin.public.footer.edit', $page) }}" class="action-icon-btn" title="Edit footer link">
                                    <i class="fa-solid fa-link"></i>
                                </a>
                                <a href="{{ url($page->url) }}" class="action-icon-btn" title="Open public page" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No internal footer pages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
