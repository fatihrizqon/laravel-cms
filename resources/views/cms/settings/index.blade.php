@php
$page_title    = 'Pengaturan Website';
$page_subtitle = 'Konfigurasi umum, SEO, dan tampilan website.';
@endphp

<x-dashboard-layout>
    <div class="grid grid-cols-1 gap-6">
        <div class="grid space-y-2">
            <h1 class="page-title">{{ $page_title }}</h1>
            <p class="page-subtitle">{{ $page_subtitle }}</p>
        </div>

        <x-alert-message />

        <form action="{{ route('cms.settings.save') }}" method="POST">
            @csrf

            <!-- Tab Navigation -->
            <div class="border-b border-gray-200 dark:border-neutral-700 mb-6">
                <nav class="flex gap-6" id="settings-tabs">
                    <button type="button" data-tab="general"
                        class="tab-btn pb-3 text-sm font-medium border-b-2 border-blue-600 text-blue-600 -mb-px">
                        Umum
                    </button>
                    <button type="button" data-tab="seo"
                        class="tab-btn pb-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 dark:text-neutral-400 dark:hover:text-neutral-200 -mb-px">
                        SEO
                    </button>
                    <button type="button" data-tab="appearance"
                        class="tab-btn pb-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 dark:text-neutral-400 dark:hover:text-neutral-200 -mb-px">
                        Tampilan
                    </button>
                </nav>
            </div>

            <!-- General Tab -->
            <div id="tab-general" class="tab-content space-y-6">
                <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-4">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Informasi Website</h3>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Nama Website *" /></div>
                        <div class="col-span-2">
                            <x-text-input name="general[site_name]" type="text" class="block w-full"
                                value="{{ $general['site_name'] ?? '' }}" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Deskripsi Website" /></div>
                        <div class="col-span-2">
                            <textarea name="general[site_description]" rows="3"
                                class="block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500">{{ $general['site_description'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Logo URL" /></div>
                        <div class="col-span-2">
                            <x-text-input name="general[site_logo]" type="text" class="block w-full"
                                value="{{ $general['site_logo'] ?? '' }}" placeholder="https://..." />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Post per Halaman" /></div>
                        <div class="col-span-2">
                            <x-text-input name="general[posts_per_page]" type="number" class="block w-full"
                                value="{{ $general['posts_per_page'] ?? 10 }}" min="1" max="100" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Teks Footer" /></div>
                        <div class="col-span-2">
                            <x-text-input name="general[footer_text]" type="text" class="block w-full"
                                value="{{ $general['footer_text'] ?? '' }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEO Tab -->
            <div id="tab-seo" class="tab-content hidden space-y-6">
                <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-4">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">SEO Default</h3>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Default Meta Title" /></div>
                        <div class="col-span-2">
                            <x-text-input name="seo[default_meta_title]" type="text" class="block w-full"
                                value="{{ $seo['default_meta_title'] ?? '' }}" placeholder="Maks 70 karakter" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Default Meta Description" /></div>
                        <div class="col-span-2">
                            <textarea name="seo[default_meta_description]" rows="3"
                                class="block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm focus:border-blue-500"
                                placeholder="Maks 160 karakter...">{{ $seo['default_meta_description'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Google Analytics ID" /></div>
                        <div class="col-span-2">
                            <x-text-input name="seo[google_analytics_id]" type="text" class="block w-full"
                                value="{{ $seo['google_analytics_id'] ?? '' }}" placeholder="G-XXXXXXXXXX" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Google Search Console" /></div>
                        <div class="col-span-2">
                            <x-text-input name="seo[google_search_console]" type="text" class="block w-full"
                                value="{{ $seo['google_search_console'] ?? '' }}" placeholder="Meta verification token" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2">
                            <x-input-label value="Blokir Semua Robot" />
                            <p class="text-xs text-gray-400 mt-1">Aktifkan ini di lingkungan staging.</p>
                        </div>
                        <div class="col-span-2 pt-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="seo[robots_disallow_all]" value="0">
                                <input type="checkbox" name="seo[robots_disallow_all]" value="1"
                                    {{ ($seo['robots_disallow_all'] ?? '0') === '1' ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700 dark:text-neutral-300">Larang semua crawler (noindex semua)</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Robots.txt Custom Rules" /></div>
                        <div class="col-span-2">
                            <textarea name="seo[robots_custom_rules]" rows="4"
                                class="block w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-900 dark:text-neutral-200 text-sm font-mono focus:border-blue-500"
                                placeholder="Disallow: /private/">{{ $seo['robots_custom_rules'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appearance Tab -->
            <div id="tab-appearance" class="tab-content hidden space-y-6">
                <div class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-lg p-6 space-y-4">
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Warna & Tampilan</h3>

                    <div class="grid grid-cols-3 items-start gap-4">
                        <div class="col-span-1 pt-2"><x-input-label value="Warna Utama" /></div>
                        <div class="col-span-2 flex items-center gap-3">
                            <input type="color" name="appearance[primary_color]"
                                value="{{ $appearance['primary_color'] ?? '#2563eb' }}"
                                class="w-12 h-10 rounded border border-gray-200 dark:border-neutral-600 cursor-pointer">
                            <x-text-input name="appearance[primary_color_text]" type="text" class="block w-full"
                                value="{{ $appearance['primary_color'] ?? '#2563eb' }}" placeholder="#2563eb" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="mt-6 flex justify-end">
                <button type="submit"
                    class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>

@push('script')
<script>
    // Simple tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const tab = this.dataset.tab;

            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('border-blue-600', 'text-blue-600');
                b.classList.add('border-transparent', 'text-gray-500');
            });

            document.getElementById('tab-' + tab).classList.remove('hidden');
            this.classList.add('border-blue-600', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');
        });
    });
</script>
@endpush
