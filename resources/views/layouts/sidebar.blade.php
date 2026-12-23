<aside id="sidebar"
        :class="sidebarOpen ? 'visible translate-x-0' : 'invisible -translate-x-full lg:visible lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 flex h-screen w-64 -translate-x-full flex-col border-r border-slate-800 bg-slate-900 transition-[transform,visibility] duration-200 ease-in-out lg:translate-x-0"
        aria-label="{{ __('Sidebar') }}">
    <!-- Brand -->
    <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-slate-800 px-6">
        <a href="{{ route(config('sidebar.brand.route', 'dashboard')) }}" class="flex min-w-0 items-center gap-3 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 focus:ring-offset-slate-900">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600">
                <x-application-logo class="block h-6 w-auto fill-current text-white" />
            </span>
            <span class="truncate text-base font-semibold text-white">
                {{ config('sidebar.brand.label') ?? config('app.name', 'Laravel') }}
            </span>
        </a>

        <button type="button"
                @click="sidebarOpen = false"
                class="-me-2 inline-flex items-center justify-center rounded-md p-2 text-slate-400 hover:bg-slate-800 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 focus:ring-offset-slate-900 lg:hidden"
                aria-label="{{ __('Close sidebar') }}">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-3 py-6" aria-label="{{ __('Sidebar navigation') }}">
        @foreach (config('sidebar.sections', []) as $section)
            <x-sidebar-section :section="$section" :index="$loop->index" />
        @endforeach
    </nav>

    <!-- User -->
    <div class="shrink-0 border-t border-slate-800 p-4">
        <div class="flex items-center gap-3 rounded-lg bg-slate-800 px-3 py-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-purple-600 text-sm font-semibold text-white" aria-hidden="true">
                {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </span>

            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-white">
                    {{ Auth::user()->name }}
                </p>
                <p class="truncate text-xs text-slate-300">
                    {{ Auth::user()->email }}
                </p>
            </div>
        </div>
    </div>
</aside>
