<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-200 font-sans">

    <div class="flex min-h-screen">
        <aside class="w-64 flex-shrink-0 bg-gray-800/50 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-12">
                     <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2H10a2 2 0 002-2v-1a2 2 0 012-2h1.945M7.758 15h8.484M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-white">Social-Auth</span>
                </div>

                <nav class="flex flex-col gap-3">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-4 px-4 py-3 text-gray-400 hover:bg-gray-700/50 hover:text-white rounded-lg transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('calendar') }}" class="group flex items-center gap-4 px-4 py-3 text-gray-400 hover:bg-gray-700/50 hover:text-white rounded-lg transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Calendar</span>
                    </a>
                     <a href="{{ route('email') }}" class="flex items-center gap-4 px-4 py-3 bg-indigo-500 text-white rounded-lg shadow-lg font-semibold transition-transform duration-300 hover:scale-105">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>Email</span>
                    </a>
                    <a href="{{ route('todos') }}" class="group flex items-center gap-4 px-4 py-3 text-gray-400 hover:bg-gray-700/50 hover:text-white rounded-lg transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span>ToDos</span>
                    </a>
                </nav>
            </div>

            <a href="{{ route('logout') }}" class="group flex items-center gap-4 px-4 py-3 text-red-400 hover:bg-red-500/20 hover:text-red-300 rounded-lg transition-colors duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="font-semibold">Logout</span>
            </a>
        </aside>

        <main class="flex-1 p-8 sm:p-12">
            <header class="mb-12">
                <h1 class="text-5xl font-extrabold text-white leading-tight">Inbox</h1>
                <p class="text-xl text-gray-400 mt-2">Your latest messages from Gmail.</p>
            </header>
            
            <div class="bg-gray-800/50 border border-gray-700/60 rounded-xl shadow-lg">
                <ul class="divide-y divide-gray-700/60">
                    @foreach($messages as $message)
                        <li class="p-4 sm:p-6 hover:bg-gray-700/50 transition-colors duration-200 cursor-pointer">
                            <a href="#" class="block">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-indigo-400 truncate">{{ $message['from'] ?? 'Unknown Sender' }}</p>
                                        <p class="text-lg font-bold text-white mt-1">{{ $message['subject'] ?? 'No Subject' }}</p>
                                        <p class="text-gray-400 text-sm mt-2 line-clamp-2">{{ $message['snippet'] ?? 'No content available.' }}</p>
                                    </div>
                                    <div class="ml-4 text-right text-xs text-gray-500 flex-shrink-0">
                                        <p>{{ \Carbon\Carbon::parse($message['date'])->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                    
                    @if(empty($messages))
                    <li class="text-center p-12 text-gray-400">
                        <svg class="w-12 h-12 mx-auto text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        <h3 class="mt-4 text-lg font-semibold text-white">Your inbox is empty</h3>
                        <p class="mt-1 text-sm">There are no messages to display.</p>
                    </li>
                    @endif
                </ul>
            </div>
        </main>
    </div>

</body>
</html>