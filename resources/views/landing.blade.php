<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { background-color: #020617; }
        .bg-glow {
            background: radial-gradient(circle at 50% -20%, #3b0764 0%, #020617 70%);
        }
    </style>
</head>
<body class="text-white antialiased bg-glow min-h-screen" x-data="{ showAuthModal: false, authMode: 'signup', role: 'job_seeker', userMenu: false }">

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
         class="fixed top-5 right-5 z-[100] bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
        <span>✅</span>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    @if($errors->any())
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
         class="fixed top-5 right-5 z-[100] bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
        <span>❌</span>
        <p class="font-bold text-sm">{{ $errors->first() }}</p>
    </div>
    @endif

    <nav class="flex items-center justify-between px-10 py-6">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center border border-gray-700">📄</div>
            <div>
                <h1 class="font-bold text-lg leading-tight">Job Application</h1>
                <p class="text-xs text-gray-500 uppercase">Career Dashboard</p>
            </div>
        </div>
        <div class="flex items-center gap-8 text-sm font-medium text-gray-400">
            <a href="{{ route('home') }}" class="bg-gray-800 text-white px-4 py-1.5 rounded-full border border-gray-700">Home</a>
            <a href="{{ route('jobs.index') }}" class="hover:text-white transition">Browse Jobs</a>
            <a href="#" class="hover:text-white transition">My Applications</a>
            <a href="#" class="hover:text-white transition">Analytics</a>
            
            @auth
                <div class="relative">
                    <button @click="userMenu = !userMenu" class="flex items-center gap-2 bg-gray-800 border border-gray-700 px-4 py-1.5 rounded-lg text-white">
                        {{ Auth::user()->name }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="userMenu" @click.away="userMenu = false" x-cloak class="absolute right-0 mt-2 w-48 bg-gray-900 border border-gray-800 rounded-xl shadow-xl py-2 z-50">
                        <p class="px-4 py-2 text-xs text-gray-500 border-b border-gray-800 mb-2 uppercase">{{ Auth::user()->role }}</p>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-500/10 hover:text-red-500 transition">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <button @click="showAuthModal = true; authMode = 'signin'" class="hover:text-white transition">Sign In</button>
            @endauth
        </div>
    </nav>

    <div class="flex flex-col items-center text-center mt-20 px-4">
        <div class="bg-indigo-950/30 border border-indigo-500/30 px-4 py-1 rounded-full text-indigo-400 text-xs font-medium mb-6">
            ✨ Your Career Management Dashboard
        </div>
        <h2 class="text-4xl font-bold mb-4">Take Control of Your Job Search</h2>
        <p class="text-gray-400 max-w-2xl text-lg mb-8 leading-relaxed">
            The modern way to track, manage, and succeed in your job applications.<br>
            Stay organized and land your dream job faster.
        </p>
        <div class="flex gap-4">
            @guest
                <button @click="showAuthModal = true; authMode = 'signup'" class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:opacity-90 transition shadow-lg shadow-purple-500/20">
                    Get Started Free 👤
                </button>
            @else
                <a href="/dashboard" class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-3 rounded-xl font-bold transition">Open Dashboard</a>
            @endguest
        </div>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 mt-24 px-10 pb-20">
        <div class="bg-gray-900/40 border border-gray-800 p-8 rounded-2xl hover:border-blue-500/50 transition group">
            <div class="w-12 h-12 bg-blue-600/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-blue-600/40 transition">
                <span class="text-blue-500 text-xl">💼</span>
            </div>
            <h3 class="font-bold mb-3">Track Applications</h3>
            <p class="text-sm text-gray-500 leading-relaxed">Keep all your job applications organized in one beautiful dashboard</p>
        </div>
        <div class="bg-gray-900/40 border border-gray-800 p-8 rounded-2xl hover:border-purple-500/50 transition group">
            <div class="w-12 h-12 bg-purple-600/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-purple-600/40 transition">
                <span class="text-purple-500 text-xl">🎯</span>
            </div>
            <h3 class="font-bold mb-3">Set Priorities</h3>
            <p class="text-sm text-gray-500 leading-relaxed">Mark high-priority opportunities and never miss important deadlines</p>
        </div>
        <div class="bg-gray-900/40 border border-gray-800 p-8 rounded-2xl hover:border-orange-500/50 transition group">
            <div class="w-12 h-12 bg-orange-600/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-orange-600/40 transition">
                <span class="text-orange-500 text-xl">📊</span>
            </div>
            <h3 class="font-bold mb-3">Monitor Progress</h3>
            <p class="text-sm text-gray-500 leading-relaxed">Visualize your job search journey with real-time statistics</p>
        </div>
        <div class="bg-gray-900/40 border border-gray-800 p-8 rounded-2xl hover:border-green-500/50 transition group">
            <div class="w-12 h-12 bg-green-600/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-green-600/40 transition">
                <span class="text-green-500 text-xl">🔔</span>
            </div>
            <h3 class="font-bold mb-3">Interview Tracking</h3>
            <p class="text-sm text-gray-500 leading-relaxed">Schedule and track interview dates with detailed notes</p>
        </div>
    </div>

    <div x-show="showAuthModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div @click.away="showAuthModal = false" class="bg-[#111827] border border-slate-800 w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl">
            
            <div class="text-center mb-8">
                <h3 class="text-2xl font-bold text-white mb-6">Welcome Back</h3>
                <div class="bg-slate-900/80 p-1 rounded-xl inline-flex border border-slate-800">
                    <button @click="authMode = 'signin'" :class="authMode === 'signin' ? 'bg-slate-700 text-white' : 'text-slate-500'" class="px-8 py-2 rounded-lg text-sm font-medium transition">Sign In</button>
                    <button @click="authMode = 'signup'" :class="authMode === 'signup' ? 'bg-[#2d3154] border border-slate-600 text-white shadow-xl' : 'text-slate-500'" class="px-8 py-2 rounded-lg text-sm font-medium transition">Sign Up</button>
                </div>
            </div>

            <form :action="authMode === 'signup' ? '{{ route('register') }}' : '{{ route('login') }}'" method="POST">
                @csrf
                <input type="hidden" name="role" :value="role">

                <div x-show="authMode === 'signup'">
                    <p class="text-xs text-slate-400 mb-3 ml-1">I want to join as</p>
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div @click="role = 'job_seeker'" :class="role === 'job_seeker' ? 'border-blue-500 bg-blue-500/10 ring-1 ring-blue-500' : 'border-slate-800 bg-slate-900/40'" class="relative cursor-pointer border-2 rounded-2xl p-6 flex flex-col items-center transition group">
                            <div class="absolute top-2 right-2 w-4 h-4 rounded-full border border-slate-600 flex items-center justify-center" :class="role === 'job_seeker' && 'bg-blue-500 border-blue-500'">
                                <div class="w-1.5 h-1.5 bg-white rounded-full" x-show="role === 'job_seeker'"></div>
                            </div>
                            <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center mb-3">👤</div>
                            <span class="text-xs font-bold" :class="role === 'job_seeker' ? 'text-white' : 'text-slate-500'">Job Seeker</span>
                        </div>
                        <div @click="role = 'recruiter'" :class="role === 'recruiter' ? 'border-blue-500 bg-blue-500/10 ring-1 ring-blue-500' : 'border-slate-800 bg-slate-900/40'" class="relative cursor-pointer border-2 rounded-2xl p-6 flex flex-col items-center transition group">
                            <div class="absolute top-2 right-2 w-4 h-4 rounded-full border border-slate-600 flex items-center justify-center" :class="role === 'recruiter' && 'bg-blue-500 border-blue-500'">
                                <div class="w-1.5 h-1.5 bg-white rounded-full" x-show="role === 'recruiter'"></div>
                            </div>
                            <div class="w-12 h-12 bg-slate-700 rounded-xl flex items-center justify-center mb-3">💼</div>
                            <span class="text-xs font-bold" :class="role === 'recruiter' ? 'text-white' : 'text-slate-500'">Recruiter</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div x-show="authMode === 'signup'">
                        <label class="block text-xs text-slate-400 mb-1 ml-1">Full Name</label>
                        <input type="text" name="name" placeholder="John Doe" class="w-full bg-slate-900 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1 ml-1">Email Address</label>
                        <input type="email" name="email" placeholder="your@email.com" class="w-full bg-slate-900 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1 ml-1">Password</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full bg-slate-900 border border-slate-800 rounded-xl py-3 px-4 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    </div>
                </div>

                <button type="submit" class="w-full mt-8 bg-gradient-to-r from-blue-500 to-purple-500 text-white py-4 rounded-2xl font-bold text-sm shadow-lg shadow-purple-500/30 hover:opacity-90 transition">
                    <span x-text="authMode === 'signup' ? 'Create Account' : 'Sign In'"></span>
                </button>
            </form>
        </div>
    </div>

</body>
</html>