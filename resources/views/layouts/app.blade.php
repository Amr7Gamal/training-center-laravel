<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'نظام إدارة مركز التدريب') | لوحة الإدارة</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <header class="sticky top-0 z-50 bg-slate-900 border-b border-slate-800 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ route('courses.index') }}" class="flex items-center gap-3 group focus:outline-none">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-500 flex items-center justify-center text-white shadow-inner group-hover:scale-105 transition-transform duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-extrabold text-white tracking-wide">مركز التدريب</span>
                            <span class="text-xs text-brand-300 font-medium">Training Center Management</span>
                        </div>
                    </a>

                    <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-900/80 text-brand-200 border border-brand-700/50 mr-2">
                        لوحة الإدارة (Admin Panel)
                    </span>
                </div>

                <nav class="hidden md:flex items-center gap-2">
                    <a href="{{ route('courses.index') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 flex items-center gap-2 {{ request()->routeIs('courses.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>الكورسات التدريبية (Courses)</span>
                    </a>

                    <a href="{{ route('students.index') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150 flex items-center gap-2 {{ request()->routeIs('students.*') ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>الطلاب المسجلين (Students)</span>
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2.5 px-3 py-1.5 rounded-lg bg-slate-800/80 border border-slate-700/60 text-slate-300 text-xs font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>مدير النظام (Admin)</span>
                    </div>

                    <button type="button" 
                            id="mobile-menu-button"
                            onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none"
                            aria-expanded="false">
                        <span class="sr-only">فتح القائمة الرئيسية</span>
                        <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <div class="hidden md:hidden border-t border-slate-800 bg-slate-900/95 px-4 pt-2 pb-4 space-y-1" id="mobile-menu">
            <a href="{{ route('courses.index') }}" 
               class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ request()->routeIs('courses.*') ? 'bg-brand-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                الكورسات التدريبية (Courses)
            </a>
            <a href="{{ route('students.index') }}" 
               class="block px-3 py-2.5 rounded-lg text-base font-semibold {{ request()->routeIs('students.*') ? 'bg-brand-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                الطلاب المسجلين (Students)
            </a>
        </div>
    </header>

    @hasSection('header_title')
        <div class="bg-white border-b border-slate-200 shadow-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                            @yield('header_title')
                        </h1>
                        @hasSection('header_subtitle')
                            <p class="mt-1 text-sm text-slate-500">
                                @yield('header_subtitle')
                            </p>
                        @endif
                    </div>
                    @hasSection('header_actions')
                        <div class="flex items-center gap-3">
                            @yield('header_actions')
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('layouts.alerts')

        @yield('content')
    </main>

    <footer class="mt-auto bg-white border-t border-slate-200 py-5 text-center text-sm text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>
                نظام إدارة مركز التدريب &copy; {{ date('Y') }} — مخصص لإدارة المركز فقط
            </div>
            <div class="text-xs text-slate-400 font-medium">
                Training Center Management System &bull; RTL Interface
            </div>
        </div>
    </footer>

</body>
</html>
