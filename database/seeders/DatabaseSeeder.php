<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@jobnest.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Companies
        $companies = [
            ['name' => 'HR Manager', 'email' => 'hr@technova.com', 'company' => 'TechNova Inc.', 'industry' => 'Technology', 'size' => '201-500'],
            ['name' => 'Recruiter', 'email' => 'jobs@creativehub.com', 'company' => 'CreativeHub', 'industry' => 'Design', 'size' => '51-200'],
            ['name' => 'Talent Lead', 'email' => 'talent@databridge.com', 'company' => 'DataBridge Corp', 'industry' => 'Analytics', 'size' => '51-200'],
        ];

        foreach ($companies as $c) {
            $user = User::create([
                'name'     => $c['name'],
                'email'    => $c['email'],
                'password' => Hash::make('password'),
                'role'     => 'company',
            ]);

            Company::create([
                'user_id'      => $user->id,
                'company_name' => $c['company'],
                'industry'     => $c['industry'],
                'size'         => $c['size'],
                'status'       => 'active',
            ]);
        }

        // Candidates
        foreach (['Alice Johnson', 'Bob Smith', 'Carol Williams', 'David Lee'] as $i => $name) {
            User::create([
                'name'     => $name,
                'email'    => strtolower(str_replace(' ', '.', $name)) . '@example.com',
                'password' => Hash::make('password'),
                'role'     => 'candidate',
                'category' => ['Technology', 'Design', 'Marketing', 'Finance'][$i],
            ]);
        }

        // Jobs
        $company1 = Company::first();
        if ($company1) {
            $jobs = [
                ['title' => 'Senior Full-Stack Engineer', 'category' => 'Technology', 'type' => 'Full-time', 'location' => 'San Francisco, CA', 'salary_min' => 120000, 'salary_max' => 160000],
                ['title' => 'Product Designer', 'category' => 'Design', 'type' => 'Full-time', 'location' => 'Remote', 'salary_min' => 90000, 'salary_max' => 120000],
                ['title' => 'Data Scientist', 'category' => 'Technology', 'type' => 'Full-time', 'location' => 'New York, NY', 'salary_min' => 110000, 'salary_max' => 145000],
                ['title' => 'Marketing Manager', 'category' => 'Marketing', 'type' => 'Full-time', 'location' => 'Chicago, IL', 'salary_min' => 75000, 'salary_max' => 95000],
            ];

            foreach ($jobs as $j) {
                Job::create(array_merge($j, [
                    'company_id'  => $company1->id,
                    'description' => 'We are looking for a talented professional to join our growing team. This role offers an exciting opportunity to work on challenging projects with cutting-edge technology.',
                    'requirements'=> "- 3+ years of relevant experience\n- Strong communication skills\n- Team player with growth mindset",
                    'status'      => 'open',
                    'vacancies'   => 1,
                ]));
            }
        }
    }
}
