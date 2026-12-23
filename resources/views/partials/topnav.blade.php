<div class="nav_menu flex h-[45px] w-full items-center justify-between bg-navbar">
    <div class="toggle w-[70px] md:hidden">
        <button
            type="button"
            @click="toggleSidebar()"
            id="menu_toggle"
            class="cursor-pointer border-0 bg-transparent px-[15px] py-[9px] text-heading hover:no-underline"
            aria-label="Toggle sidebar"
            aria-controls="sidebar"
            :aria-expanded="mobileOpen"
        >
            <i class="fa fa-bars text-[26px]"></i>
        </button>
    </div>

    <ul class="m-0 mr-0 flex list-none items-center p-0">
        <li class="relative" x-data="{ open: false }" @click.outside="open = false">
            <button
                type="button"
                @click="open = !open"
                class="flex cursor-pointer items-center border-0 bg-transparent px-4 py-3 text-heading"
                aria-label="User menu"
                :aria-expanded="open"
            >
                <i class="fa fa-user text-[18px]"></i>
            </button>

            <ul class =""
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="dropdown-menu dropdown-menu-right is-open w-[220px] min-w-[220px] py-0"
            >
                <li><a href="#"><i class="fa fa-users float-right text-[18px]"></i> Users</a></li>
                <li><a href="#"><i class="fa fa-database float-right text-[18px]"></i> Backup</a></li>
                <li class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="fa fa-sign-out float-right text-[18px]"></i> Log Out
                        </a>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</div>
