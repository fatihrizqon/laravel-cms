<aside id="sidebar" class="fixed lg:static top-0 left-0 h-screen w-[275px] bg-white border-e border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 transform lg:translate-x-0 -translate-x-full transition-transform duration-300 ease-in-out pt-10 z-20">
    <div class="flex flex-col h-full">
        <nav class="flex-1 px-4 pt-4 overflow-y-auto space-y-1 scrollbar-custom">
            <ul class="flex flex-col space-y-1">

                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'nav-active' : '' }}">
                        <i data-lucide="gauge" class="w-4 h-4"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                {{-- User Management --}}
                @can('view_user')
                <li>
                    <a href="{{ route('users.index') }}"
                       class="nav-link {{ str_starts_with(Route::currentRouteName(), 'users') ? 'nav-active' : '' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span class="nav-text">User Management</span>
                    </a>
                </li>
                @endcan

                {{-- ── CMS Section ─────────────────────────── --}}
                @canany(['view_post', 'view_category', 'view_tag', 'view_media', 'manage_site_settings'])
                <li class="pt-4">
                    <p class="px-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider dark:text-neutral-500">
                        Konten
                    </p>
                </li>

                @can('view_post')
                <li>
                    <a href="{{ route('cms.posts.index') }}"
                       class="nav-link {{ str_starts_with(Route::currentRouteName(), 'cms.posts') ? 'nav-active' : '' }}">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span class="nav-text">Posts & Halaman</span>
                    </a>
                </li>
                @endcan

                @can('view_category')
                <li>
                    <a href="{{ route('cms.categories.index') }}"
                       class="nav-link {{ str_starts_with(Route::currentRouteName(), 'cms.categories') ? 'nav-active' : '' }}">
                        <i data-lucide="folder" class="w-4 h-4"></i>
                        <span class="nav-text">Kategori</span>
                    </a>
                </li>
                @endcan

                @can('view_tag')
                <li>
                    <a href="{{ route('cms.tags.index') }}"
                       class="nav-link {{ str_starts_with(Route::currentRouteName(), 'cms.tags') ? 'nav-active' : '' }}">
                        <i data-lucide="tag" class="w-4 h-4"></i>
                        <span class="nav-text">Tag</span>
                    </a>
                </li>
                @endcan

                @can('view_media')
                <li>
                    <a href="{{ route('cms.media.index') }}"
                       class="nav-link {{ str_starts_with(Route::currentRouteName(), 'cms.media') ? 'nav-active' : '' }}">
                        <i data-lucide="image" class="w-4 h-4"></i>
                        <span class="nav-text">Media Library</span>
                    </a>
                </li>
                @endcan

                @can('manage_site_settings')
                <li class="pt-4">
                    <p class="px-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider dark:text-neutral-500">
                        Pengaturan
                    </p>
                </li>
                <li>
                    <a href="{{ route('cms.settings.index') }}"
                       class="nav-link {{ str_starts_with(Route::currentRouteName(), 'cms.settings') ? 'nav-active' : '' }}">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        <span class="nav-text">Pengaturan Website</span>
                    </a>
                </li>
                @endcan

                @endcanany

            </ul>
        </nav>
    </div>
</aside>
