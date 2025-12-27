<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $jobs = [
        [
            'title' => 'Senior Frontend Developer',
            'company' => 'TechCorp Solutions',
            'location' => 'San Francisco, CA',
            'type' => 'Full-time',
            'salary' => '$120k - $150k',
            'description' => 'Expertise in React and Tailwind CSS required.'
        ],
        [
            'title' => 'Product Designer',
            'company' => 'Creative Studio',
            'location' => 'Remote',
            'type' => 'Remote',
            'salary' => '$90k - $110k',
            'description' => 'Help us design the next generation of mobile apps.'
        ],
        [
            'title' => 'Marketing Intern',
            'company' => 'Global Media',
            'location' => 'New York, NY',
            'type' => 'Internship',
            'salary' => '$25/hour',
            'description' => 'Learn the ropes of digital marketing and SEO.'
        ],
        [
            'title' => 'Backend Engineer',
            'company' => 'DataFlow Inc',
            'location' => 'Austin, TX',
            'type' => 'Full-time',
            'salary' => '$130k - $160k',
            'description' => 'Scaling Laravel and PostgreSQL databases.'
        ],
        [
            'title' => 'Junior UX Researcher',
            'company' => 'UserFirst',
            'location' => 'Remote',
            'type' => 'Remote',
            'salary' => '$70k - $85k',
            'description' => 'Conduct user interviews and analyze feedback.'
        ],
        [
            'title' => 'Sales Representative',
            'company' => 'GrowthLab',
            'location' => 'Chicago, IL',
            'type' => 'Full-time',
            'salary' => '$60k + Commission',
            'description' => 'Join our high-energy sales team to drive revenue.'
        ],
    ];

    foreach ($jobs as $job) {
        \App\Models\Job::create($job);
    }
}
}