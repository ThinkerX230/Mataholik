@if (session('status'))
    <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
        {{ session('status') }}
    </div>
@endif

<main class="max-w-xl w-full mx-auto px-4 sm:px-8 py-8 lg:py-12 flex-1 flex flex-col justify-center">
    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <!-- Username or Email -->
        <div>
            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="login">
                Username atau Email
            </label>

            <input id="login"
                class="bg-white dark:bg-slate-800 text-[#1b1b18] dark:text-indigo-100 border border-slate-300 dark:border-slate-700 hover:border-blue-500 rounded-md shadow-xs block mt-1 w-full"
                type="text"
                name="login"
                value="{{ old('login') }}"
                required
                autofocus
                autocomplete="username" />

            @if ($errors->get('login'))
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    @foreach ((array) $errors->get('login') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="password">
                Password
            </label>

            <input id="password"
                class="bg-[#A5B4FC] dark:bg-indigo-950/90 text-[#1b1b18] dark:text-indigo-100 border border-indigo-300/70 dark:border-blue-400/40 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-xs block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password" />

            @if ($errors->get('password'))
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    @foreach ((array) $errors->get('password') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Login Button -->
        <div class="flex items-center justify-end mt-4">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                Login
            </button>
        </div>
    </form>
</main>
