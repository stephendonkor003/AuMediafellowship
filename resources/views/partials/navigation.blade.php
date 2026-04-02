@php
    $hrefFor = function (string $url) {
        if ($url === '#') {
            return '#';
        }

        return str_starts_with($url, '/') ? url($url) : $url;
    };

    $isActive = function (?string $url) {
        if (! $url || ! str_starts_with($url, '/')) {
            return false;
        }

        $current = request()->path() === '/' ? '/' : '/' . trim(request()->path(), '/');
        $target = $url === '/' ? '/' : rtrim($url, '/');

        return $current === $target || ($target !== '/' && str_starts_with($current, $target . '/'));
    };
@endphp

<nav class="main-nav" id="mainNav">
    <ul>
        @forelse($navLinks as $link)
            @php
                $children = collect($link->children ?? [])->filter(fn ($child) => $child->is_active)->values();
                $active = $isActive($link->url) || $children->contains(fn ($child) => $isActive($child->url));
            @endphp
            <li class="{{ $children->isNotEmpty() ? 'has-dropdown nav-has-children' : '' }}">
                <a href="{{ $children->isNotEmpty() && $link->url === '#' ? '#' : $hrefFor($link->url) }}"
                   class="{{ $active ? 'active' : '' }}"
                   @if($link->open_in_new_tab) target="_blank" rel="noopener" @endif>
                    <span>{{ $link->label }}</span>
                    @if($children->isNotEmpty())
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    @endif
                </a>

                @if($children->isNotEmpty())
                    <div class="mega-dropdown menu-dropdown">
                        <div class="dropdown-column">
                            @if($link->url !== '#')
                                <a href="{{ $hrefFor($link->url) }}"
                                   class="nav-dropdown-overview {{ $isActive($link->url) ? 'active' : '' }}"
                                   @if($link->open_in_new_tab) target="_blank" rel="noopener" @endif>
                                    <span class="nav-dropdown-label">{{ $link->label }}</span>
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            @endif

                            <ul class="nav-dropdown-links">
                                @foreach($children as $child)
                                    <li>
                                        <a href="{{ $hrefFor($child->url) }}"
                                           class="{{ $isActive($child->url) ? 'active' : '' }}"
                                           @if($child->open_in_new_tab) target="_blank" rel="noopener" @endif>
                                            <span class="nav-dropdown-label">{{ $child->label }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </li>
        @empty
            <li><a href="{{ route('home') }}">Home</a></li>
        @endforelse
    </ul>
</nav>
