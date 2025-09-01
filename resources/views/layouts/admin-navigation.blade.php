<!-- Sidebar -->
<aside id="adminSidebar"
    class="fixed inset-y-0 left-0 w-64 bg-sky-900 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-50">
    <div class="px-6 py-4 text-2xl font-bold border-b border-sky-800 flex items-center justify-between">
        Admin Panel
        <!-- Close button (only visible on mobile) -->
        <button onclick="toggleSidebar()" class="lg:hidden text-white text-2xl">
            ✕
        </button>
    </div>

    <nav class="px-4 py-6 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.dashboard') ? 'bg-sky-700' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.authors.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.authors.*') ? 'bg-sky-700' : '' }}">
            Authors
        </a>
        <a href="{{ route('admin.books.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.books.*') ? 'bg-sky-700' : '' }}">
            Books
        </a>
        <a href="{{ route('admin.orders.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.orders.*') ? 'bg-sky-700' : '' }}">
            Orders
        </a>
        <a href="{{ route('admin.posts.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.posts.*') ? 'bg-sky-700' : '' }}">
            Posts
        </a>
        <a href="{{ route('admin.newsletters.create') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.newsletters.*') ? 'bg-sky-700' : '' }}">
            Newsletters
        </a>
        <a href="{{ route('admin.testimonials.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.testimonials.*') ? 'bg-sky-700' : '' }}">
            Testimonials
        </a>
        <a href="{{ route('admin.messages.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.messages.*') ? 'bg-sky-700' : '' }}">
            Contact Messages
        </a>
        <a href="{{ route('admin.users.index') }}"
            class="block px-4 py-2 rounded hover:bg-sky-700 {{ request()->routeIs('admin.users.*') ? 'bg-sky-700' : '' }}">
            Users
        </a>
    </nav>
</aside>
