<body class="bg-[#020617] text-white p-10">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold">Manage Applications</h2>
            <a href="{{ route('jobs.create') }}" class="bg-indigo-600 px-4 py-2 rounded-xl text-sm font-bold">+ New Listing</a>
        </div>

        <div class="space-y-8">
            @foreach($jobs as $job)
                <div class="bg-gray-900/40 border border-gray-800 rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-gray-800 bg-gray-800/20">
                        <h3 class="text-xl font-bold text-indigo-400">{{ $job->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $job->applications->count() }} Total Applicants</p>
                    </div>

                    <table class="w-full text-left text-sm">
                        <thead class="text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-4">Applicant</th>
                                <th class="px-6 py-4">Contact</th>
                                <th class="px-6 py-4">Resume</th>
                                <th class="px-6 py-4 text-right">Applied</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($job->applications as $app)
                                <tr class="hover:bg-gray-800/30 transition">
                                    <td class="px-6 py-4 font-medium">{{ $app->full_name }}</td>
                                    <td class="px-6 py-4 text-gray-400">{{ $app->email }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ asset('storage/' . $app->resume_path) }}" target="_blank" class="text-indigo-500 hover:underline">View PDF</a>
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-500">{{ $app->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-600 italic">No applications received yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>
</body>