<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
                    <a href="#" class="flex items-center gap-4 px-4 py-3 bg-indigo-500 text-white rounded-lg shadow-lg font-semibold transition-transform duration-300 hover:scale-105">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('calendar') }}" class="group flex items-center gap-4 px-4 py-3 text-gray-400 hover:bg-gray-700/50 hover:text-white rounded-lg transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Calendar</span>
                    </a>
                    <a href="{{ route('email') }}" class="group flex items-center gap-4 px-4 py-3 text-gray-400 hover:bg-gray-700/50 hover:text-white rounded-lg transition-colors duration-300">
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
                <h1 class="text-5xl font-extrabold text-white leading-tight">Dashboard</h1>
                <p class="text-xl text-gray-400 mt-2">Welcome back, {{ session('user')['name'] }}!</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <a href="{{ route('calendar') }}" class="block bg-gray-800/50 border border-gray-700/60 rounded-xl p-6 group hover:border-blue-500/50 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">Upcoming Events</h3>
                        <div class="w-12 h-12 flex items-center justify-center bg-blue-500/10 text-blue-400 rounded-lg group-hover:bg-blue-500/20 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <p class="text-gray-300 mt-4">View your upcoming meetings and scheduled events.</p>
                </a>

                <a href="{{ route('email') }}" class="block bg-gray-800/50 border border-gray-700/60 rounded-xl p-6 group hover:border-green-500/50 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">Inbox</h3>
                        <div class="w-12 h-12 flex items-center justify-center bg-green-500/10 text-green-400 rounded-lg group-hover:bg-green-500/20 transition-colors duration-300">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <p class="text-gray-300 mt-4">Check for new messages and manage your emails.</p>
                </a>
                
                <a href="{{ route('todos') }}" class="block bg-gray-800/50 border border-gray-700/60 rounded-xl p-6 group hover:border-purple-500/50 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">To-Do List</h3>
                        <div class="w-12 h-12 flex items-center justify-center bg-purple-500/10 text-purple-400 rounded-lg group-hover:bg-purple-500/20 transition-colors duration-300">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        </div>
                    </div>
                    <p class="text-gray-300 mt-4">Organize your day and keep track of your tasks.</p>
                </a>
            </div>

        </main>
    </div>

</body>
</html>