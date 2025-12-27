<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - Job Application</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #020617; }
        .bg-glow {
            background: radial-gradient(circle at 50% -20%, #3b0764 0%, #020617 70%);
        }
    </style>
</head>
<body class="text-white antialiased bg-glow min-h-screen" x-data="{ userMenu: false }">

    <nav class="flex items-center justify-between px-10 py-6">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center border border-gray-700">📄</div>
            <div>
                <h1 class="font-bold text-lg leading-tight">Job Application</h1>
                <p class="text-xs text-gray-500 uppercase">Career Dashboard</p>
            </div>
        </div>
        <div class="flex items-center gap-8 text-sm font-medium text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <a href="{{ route('jobs.index') }}" class="bg-gray-800 text-white px-4 py-1.5 rounded-full border border-gray-700">Browse Jobs</a>
            <a href="#" class="hover:text-white transition">My Applications</a>
            
            {{-- RECRUITER LINKS START --}}
            @can('is-recruiter')
                <a href="{{ route('recruiter.dashboard') }}" class="hover:text-white transition">Analytics/Dashboard</a>
                <a href="{{ route('jobs.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1.5 rounded-full font-bold transition shadow-lg shadow-indigo-500/20">
                    + Post a Job
                </a>
            @endcan
            {{-- RECRUITER LINKS END --}}
            
            <div class="relative">
                <button @click="userMenu = !userMenu" class="flex items-center gap-2 bg-gray-800 border border-gray-700 px-4 py-1.5 rounded-lg text-white">
                    {{ Auth::check() ? Auth::user()->name : 'User' }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto mt-10 px-6">
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-3xl font-bold mb-2">Browse Jobs</h2>
        <p class="text-gray-400 mb-8">Discover and apply to open positions</p>

        <form action="{{ route('jobs.index') }}" method="GET" class="flex gap-4 mb-10">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-4 flex items-center text-gray-500">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search jobs, companies, or locations..." 
                       class="w-full bg-gray-900/50 border border-gray-800 rounded-xl py-3 pl-12 pr-4 text-sm text-white focus:outline-none focus:border-indigo-500 transition">
            </div>
            
            <select name="type" onchange="this.form.submit()" 
                    class="bg-gray-900/50 border border-gray-800 rounded-xl py-3 px-6 text-sm text-gray-400 focus:outline-none cursor-pointer">
                <option value="All Types" {{ request('type') == 'All Types' ? 'selected' : '' }}>All Types</option>
                <option value="Full-time" {{ request('type') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                <option value="Remote" {{ request('type') == 'Remote' ? 'selected' : '' }}>Remote</option>
                <option value="Internship" {{ request('type') == 'Internship' ? 'selected' : '' }}>Internship</option>
            </select>
            
            <button type="submit" class="hidden">Search</button>
        </form>

        <div class="space-y-4 pb-20">
            @forelse($jobs as $job)
                <div class="bg-gray-900/40 border border-gray-800 p-6 rounded-2xl hover:border-indigo-500/50 transition duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-indigo-600/20 rounded-xl flex items-center justify-center text-indigo-500 text-xl font-bold">
                                {{ substr($job->company, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">{{ $job->title }}</h3>
                                <p class="text-sm text-gray-400">{{ $job->company }}</p>
                            </div>
                        </div>
                        <span class="text-green-500 text-xs font-medium bg-green-500/10 px-3 py-1 rounded-full border border-green-500/20">Active</span>
                    </div>
                    <div class="flex flex-wrap gap-6 text-xs text-gray-500 mb-4">
                        <span>📍 {{ $job->location }}</span>
                        <span>💼 {{ $job->type }}</span>
                        <span>💰 {{ $job->salary }}</span>
                        <span>🕒 {{ $job->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-400 mb-6 leading-relaxed">{{ $job->description }}</p>
                    <button class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-2 rounded-xl font-bold text-sm hover:opacity-90 transition shadow-lg shadow-purple-500/20">
                        Apply Now
                    </button>
                </div>
            @empty
                <div class="text-center py-20 bg-gray-900/20 border border-dashed border-gray-800 rounded-[2.5rem]">
                    <div class="text-5xl mb-6">🔍</div>
                    <h3 class="text-xl font-bold text-white mb-2">No jobs found</h3>
                    <p class="text-gray-500 max-w-xs mx-auto">We couldn't find any jobs matching "{{ request('search') }}". Try using different keywords.</p>
                    <a href="{{ route('jobs.index') }}" class="text-indigo-400 mt-6 inline-block font-medium hover:text-indigo-300 transition underline underline-offset-4">
                        Clear all filters
                    </a>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>