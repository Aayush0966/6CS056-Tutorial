<x-layouts.app title="Log in">
    <x-page-header title="Log in" description="Sign in to see your tasks" />
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />
            <label>
        <input type="checkbox" name="remember"> Remember me
    </label>
            <x-button type="submit">Log in</x-button>
            <a href="{{ route('register') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Create an account</a>
        </form>
    </div>
</x-layouts.app>
