<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Recruiter Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#020617] text-white antialiased min-h-screen p-10">

    <div class="max-w-2xl mx-auto">
        <a href="{{ route('jobs.index') }}" class="text-gray-500 hover:text-white mb-6 inline-block transition">← Back to Job Listings</a>
        
        <h2 class="text-3xl font-bold mb-2">Post a New Position</h2>
        <p class="text-gray-500 mb-8">Fill in the details below to reach thousands of candidates.</p>

        <form action="{{ route('jobs.store') }}" method="POST" class="space-y-6 bg-gray-900/40 p-8 rounded-[2rem] border border-gray-800 shadow-2xl">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2 ml-1">Job Title</label>
                    <input type="text" name="title" placeholder="e.g. Senior Laravel Developer" required
                           class="w-full bg-gray-950 border border-gray-800 rounded-xl py-3 px-4 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2 ml-1">Company Name</label>
                    <input type="text" name="company" placeholder="e.g. TechCorp" required
                           class="w-full bg-gray-950 border border-gray-800 rounded-xl py-3 px-4 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2 ml-1">Location</label>
                    <input type="text" name="location" placeholder="e.g. Remote or London, UK" required
                           class="w-full bg-gray-950 border border-gray-800 rounded-xl py-3 px-4 text-sm focus:border-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2 ml-1">Job Type</label>
                    <select name="type" required class="w-full bg-gray-950 border border-gray-800 rounded-xl py-3 px-4 text-sm focus:border-indigo-500 outline-none transition text-gray-400">
                        <option value="Full-time">Full-time</option>
                        <option value="Remote">Remote</option>
                        <option value="Internship">Internship</option>
                        <option value="Contract">Contract</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-2 ml-1">Salary Range</label>
                <input type="text" name="salary" placeholder="e.g. $100k - $120k or $50/hour" required
                       class="w-full bg-gray-950 border border-gray-800 rounded-xl py-3 px-4 text-sm focus:border-indigo-500 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-2 ml-1">Job Description</label>
                <textarea name="description" rows="5" placeholder="Describe the responsibilities and requirements..." required
                          class="w-full bg-gray-950 border border-gray-800 rounded-xl py-3 px-4 text-sm focus:border-indigo-500 outline-none transition"></textarea>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-indigo-500/20 active:scale-[0.98]">
                Publish Job Listing
            </button>
        </form>
    </div>

</body>
</html>