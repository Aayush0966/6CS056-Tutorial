<aside class="w-full shrink-0 bg-gray-900 px-4 py-5 text-white md:min-h-screen md:w-60 md:px-5 md:py-7">
    <div class="mb-5 text-xl font-bold md:mb-10">Task Manager</div>
    <nav class="flex flex-col gap-1">
        <a href="{{ route('tasks.index') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('tasks.index') ? 'bg-gray-800 text-white' : '' }}">Tasks</a>
        <a href="{{ route('tasks.create') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('tasks.create') ? 'bg-gray-800 text-white' : '' }}">Create Task</a>
        @auth
            <div class="mt-4 border-t border-gray-700 pt-4">
                <div class="px-3 py-2 text-sm font-medium text-gray-300">{{ auth()->user()->name }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="block rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white w-full cursor-pointer text-left">Log out</button>
                </form>
            </div>
        @endauth
        @guest
            <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white">Log in</a>
            <a href="{{ route('register') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white">Register</a>
        @endguest
    </nav>
</aside>
