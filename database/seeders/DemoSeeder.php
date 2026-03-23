<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Central\Tenant;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\Enrollment;
use App\Models\Assignment;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo tenant
        $tenant = Tenant::create([
            'id' => 'demo',
            'organization_name' => 'Demo University',
            'admin_name' => 'Demo Admin',
            'admin_email' => 'admin@demo.com',
            'logo_url' => 'https://ui-avatars.com/api/?name=Demo+University&background=3B82F6&color=fff',
            'primary_color' => '#3B82F6',
            'secondary_color' => '#10B981',
        ]);

        // Create demo domain
        $tenant->domains()->create([
            'domain' => 'demo.zenithalms.test'
        ]);

        // Create roles within tenant context
        tenancy()->initialize($tenant);
        $this->createRolesAndUsers();
        $this->createSampleCourses();
        $this->createEnrollments();
        $this->createAssignments();
        
        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Demo Credentials:');
        $this->command->info('Admin: admin@demo.com / demo123');
        $this->command->info('Instructor: instructor@demo.com / demo123');
        $this->command->info('Student: student@demo.com / demo123');
    }

    private function createRolesAndUsers(): void
    {
        // Create roles
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator'],
            ['name' => 'instructor', 'display_name' => 'Instructor'],
            ['name' => 'student', 'display_name' => 'Student'],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['name' => $role['name']], $role);
        }

        // Create demo users
        $users = [
            [
                'name' => 'Demo Admin',
                'email' => 'admin@demo.com',
                'password' => 'demo123',
                'role' => 'admin',
            ],
            [
                'name' => 'Demo Instructor',
                'email' => 'instructor@demo.com',
                'password' => 'demo123',
                'role' => 'instructor',
            ],
            [
                'name' => 'Demo Student',
                'email' => 'student@demo.com',
                'password' => 'demo123',
                'role' => 'student',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate([
                'email' => $userData['email']
            ], [
                'name' => $userData['name'],
                'password' => Hash::make($userData['password']),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
            
            $role = \App\Models\Role::where('name', $userData['role'])->first();
            if ($role && method_exists($user, 'roles')) {
                $user->roles()->sync([$role->id]);
            }
        }
    }

    private function createSampleCourses(): void
    {
        $instructor = User::where('email', 'instructor@demo.com')->first();
        
        $courses = [
            [
                'title' => 'Introduction to Web Development',
                'description' => 'Learn the fundamentals of HTML, CSS, and JavaScript',
                'level' => 'beginner',
                'price' => 0.00,
                'is_published' => true,
                'instructor_id' => $instructor->id,
            ],
            [
                'title' => 'Advanced PHP Programming',
                'description' => 'Master advanced PHP concepts and Laravel framework',
                'level' => 'advanced',
                'price' => 99.99,
                'is_published' => true,
                'instructor_id' => $instructor->id,
            ],
            [
                'title' => 'Database Design Fundamentals',
                'description' => 'Learn database design principles and SQL',
                'level' => 'intermediate',
                'price' => 49.99,
                'is_published' => true,
                'instructor_id' => $instructor->id,
            ],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate([
                'title' => $course['title']
            ], array_merge($course, [
                'slug' => Str::slug($course['title']),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    private function createEnrollments(): void
    {
        $courses = Course::all();
        $student = User::where('email', 'student@demo.com')->first();

        foreach ($courses as $course) {
            Enrollment::firstOrCreate([
                'user_id' => $student->id,
                'course_id' => $course->id,
            ], [
                'status' => 'active',
                'enrolled_at' => now(),
                'progress_percentage' => rand(20, 80),
            ]);
        }
    }

    private function createAssignments(): void
    {
        $courses = Course::all();
        $instructor = User::where('email', 'instructor@demo.com')->first();

        foreach ($courses as $course) {
            for ($i = 1; $i <= 2; $i++) {
                Assignment::firstOrCreate([
                    'course_id' => $course->id,
                    'title' => "Assignment {$i}: " . $this->getRandomTitle(),
                ], [
                    'description' => 'Complete this assignment to demonstrate your understanding.',
                    'instructor_id' => $instructor->id,
                    'type' => 'essay',
                    'max_points' => 100,
                    'due_date' => now()->addDays(14),
                    'is_published' => true,
                ]);
            }
        }
    }

    private function getRandomTitle(): string
    {
        $titles = ['Web Development Basics', 'PHP Workshop', 'Database Project', 'Security Analysis'];
        return $titles[array_rand($titles)];
    }
}
        ]);

        // Initialize tenant context
        tenancy()->initialize($tenant);

        // Create categories
        $categories = [
            ['name' => 'Web Development', 'slug' => 'web-development', 'color' => '#3B82F6'],
            ['name' => 'Mobile Development', 'slug' => 'mobile-development', 'color' => '#10B981'],
            ['name' => 'Data Science', 'slug' => 'data-science', 'color' => '#F59E0B'],
            ['name' => 'Design', 'slug' => 'design', 'color' => '#EF4444'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create demo users
        $users = [
            [
                'name' => 'Demo Admin',
                'email' => 'admin@demo.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Demo Instructor',
                'email' => 'instructor@demo.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Demo Student',
                'email' => 'student@demo.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // Create demo courses
        $webDevCategory = Category::where('slug', 'web-development')->first();
        $mobileDevCategory = Category::where('slug', 'mobile-development')->first();
        $dataScienceCategory = Category::where('slug', 'data-science')->first();

        $instructor = User::where('email', 'instructor@demo.com')->first();

        $courses = [
            [
                'title' => 'Introduction to Laravel Development',
                'slug' => 'intro-to-laravel',
                'description' => 'Learn the fundamentals of Laravel framework and build modern web applications.',
                'content' => 'This comprehensive course covers Laravel basics including routing, controllers, models, views, and more.',
                'price' => 0.00,
                'is_free' => true,
                'is_published' => true,
                'level' => 'beginner',
                'duration_minutes' => 480,
                'instructor_id' => $instructor->id,
                'category_id' => $webDevCategory->id,
                'requirements' => json_encode(['Basic PHP knowledge', 'Understanding of OOP']),
                'what_you_will_learn' => json_encode(['Laravel fundamentals', 'MVC architecture', 'Database relationships']),
                'target_audience' => json_encode(['Beginner developers', 'PHP developers new to Laravel']),
            ],
            [
                'title' => 'Advanced PHP Techniques',
                'slug' => 'advanced-php-techniques',
                'description' => 'Master advanced PHP concepts and best practices for enterprise applications.',
                'content' => 'Deep dive into PHP advanced features including design patterns, performance optimization, and security.',
                'price' => 49.99,
                'is_free' => false,
                'is_published' => true,
                'level' => 'advanced',
                'duration_minutes' => 720,
                'instructor_id' => $instructor->id,
                'category_id' => $webDevCategory->id,
                'requirements' => json_encode(['Intermediate PHP skills', 'OOP experience']),
                'what_you_will_learn' => json_encode(['Design patterns', 'Performance optimization', 'Security best practices']),
                'target_audience' => json_encode(['Experienced PHP developers', 'Team leads']),
            ],
            [
                'title' => 'Mobile App Development with React Native',
                'slug' => 'react-native-mobile-dev',
                'description' => 'Build cross-platform mobile applications using React Native framework.',
                'content' => 'Complete guide to React Native development from setup to deployment.',
                'price' => 79.99,
                'is_free' => false,
                'is_published' => true,
                'level' => 'intermediate',
                'duration_minutes' => 960,
                'instructor_id' => $instructor->id,
                'category_id' => $mobileDevCategory->id,
                'requirements' => json_encode(['JavaScript knowledge', 'React basics', 'Mobile development concepts']),
                'what_you_will_learn' => json_encode(['React Native fundamentals', 'Cross-platform development', 'App deployment']),
                'target_audience' => json_encode(['Web developers', 'React developers', 'Mobile developers']),
            ],
            [
                'title' => 'Data Science with Python',
                'slug' => 'data-science-python',
                'description' => 'Learn data analysis, visualization, and machine learning with Python.',
                'content' => 'Comprehensive data science course covering Python libraries and techniques.',
                'price' => 99.99,
                'is_free' => false,
                'is_published' => true,
                'level' => 'intermediate',
                'duration_minutes' => 1200,
                'instructor_id' => $instructor->id,
                'category_id' => $dataScienceCategory->id,
                'requirements' => json_encode(['Python basics', 'Statistics fundamentals', 'Linear algebra']),
                'what_you_will_learn' => json_encode(['Data analysis with Pandas', 'Machine learning basics', 'Data visualization']),
                'target_audience' => json_encode(['Data analysts', 'Python developers', 'Researchers']),
            ],
        ];

        foreach ($courses as $courseData) {
            Course::create($courseData);
        }

        // End tenant context
        tenancy()->end();
    }
}
