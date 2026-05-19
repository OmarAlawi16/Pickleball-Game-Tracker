<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="bg-gray-50">
    <header class="bg-gray-900">
        <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">
            <div class="flex lg:flex-1">
                <a href="/" class="-m-1.5 p-1.5">
                    <span class="sr-only">Pickleball match tracker</span>
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-20 w-auto rounded-md bg-white" />
                </a>
            </div>

            <div class="flex lg:hidden">
                <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-200">
                    <span class="sr-only">Open main menu</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-6">
                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>

            <div class="hidden lg:flex lg:gap-x-12">
                <a href="/" class="text-sm/6 font-semibold text-white">Dashboard</a>
                <a href="/matches" class="text-sm/6 font-semibold text-white">Matches</a>
                @auth
                    <a href="/add-match" class="text-sm/6 font-semibold text-white">Add Match</a>
                @endauth
                @auth
                    <a href="/profile" class="text-sm/6 font-semibold text-white">Profile</a>
                @endauth
            </div>

            <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                @auth
                    <div class="flex items-center gap-4">
                        <span class="text-sm/6 font-semibold text-white">{{ Auth::user()->displayName() }}</span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="text-sm/6 font-semibold text-white">
                                Log out <span aria-hidden="true">&rarr;</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center gap-4">
                        <a href="{{ route('register') }}" class="text-sm/6 font-semibold text-white">
                            Register
                        </a>

                        <a href="{{ route('login') }}" class="text-sm/6 font-semibold text-white">
                            Log in <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @endauth
            </div>
        </nav>

        <el-dialog>
            <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
                <div tabindex="0" class="fixed inset-0 focus:outline-none">
                    <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                        <div class="flex items-center justify-between">
                            <a href="/" class="-m-1.5 p-1.5">
                                <span class="sr-only">Pickleball match tracker</span>
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto rounded-md bg-white" />
                            </a>

                            <button type="button" command="close" commandfor="mobile-menu" class="-m-2.5 rounded-md p-2.5 text-gray-200">
                                <span class="sr-only">Close menu</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-6">
                                    <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-6 flow-root">
                            <div class="-my-6 divide-y divide-white/10">
                                <div class="space-y-2 py-6">
                                    <a href="/" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Dashboard</a>
                                    <a href="/matches" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Matches</a>
                                    @auth
                                        <a href="/add-match" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Add Match</a>
                                    @endauth
                                    @auth
                                        <a href="/profile" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Profile</a>
                                    @endauth
                                </div>

                                <div class="py-6">
                                    @auth
                                        <div class="px-3 text-sm font-semibold text-white">{{ Auth::user()->displayName() }}</div>

                                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                                            @csrf

                                            <button type="submit" class="-mx-3 block w-full rounded-lg px-3 py-2.5 text-left text-base/7 font-semibold text-white hover:bg-white/5">
                                                Log out
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('register') }}" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Register</a>
                                        <a href="{{ route('login') }}" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Log in</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </el-dialog-panel>
                </div>
            </dialog>
        </el-dialog>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10 lg:px-8">
        {{ $slot }}
    </main>
</body></html>
