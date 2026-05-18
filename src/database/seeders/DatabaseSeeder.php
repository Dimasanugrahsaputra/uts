<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();
        $this->seedProfile();
        $this->seedSkills();
        $this->seedProjects();
        $this->seedProjectProgress();
    }

    private function seedAdminUser(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }

    private function seedProfile(): void
    {
        if (! Schema::hasTable('profiles')) {
            return;
        }

        $this->upsertById('profiles', 1, [
            'name' => 'Dimas Anugrah Saputra',
            'full_name' => 'Dimas Anugrah Saputra',
            'headline' => 'UI/UX Designer',
            'short_bio' => 'Saya Adalah UI/UX',
            'bio' => 'Saya Adalah UI/UX',
            'about' => 'Saya Adalah Mahasiswa Semester 4 Universitas Esa Unggul',
            'email' => 'mikoavrel@gmail.com',
            'phone' => '089501907751',
            'location' => 'Tangerang',
            'github_url' => 'https://github.com/Dimasanugrahsaputra',
            'instagram_url' => 'https://www.instagram.com/dmsangrhh?igsh=MW1nbXpzOGhqc3Y2NA%3D%3D&utm_source=qr',
            'avatar_path' => 'images/profile.jpg',
        ]);
    }

    private function seedSkills(): void
    {
        if (! Schema::hasTable('skills')) {
            return;
        }

        $skills = [
            [
                'id' => 1,
                'name' => 'UI/UX Design',
                'title' => 'UI/UX Design',
                'description' => 'Membuat desain interface yang modern, rapi, dan mudah digunakan.',
                'level' => 90,
                'sort_order' => 1,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Laravel',
                'title' => 'Laravel',
                'description' => 'Membangun aplikasi web menggunakan Laravel.',
                'level' => 80,
                'sort_order' => 2,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Filament V3',
                'title' => 'Filament V3',
                'description' => 'Membuat admin panel menggunakan Filament V3.',
                'level' => 80,
                'sort_order' => 3,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Livewire',
                'title' => 'Livewire',
                'description' => 'Membuat frontend interaktif menggunakan Livewire.',
                'level' => 75,
                'sort_order' => 4,
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($skills as $skill) {
            $this->upsertById('skills', $skill['id'], $skill);
        }
    }

    private function seedProjects(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        $projects = [
            [
                'id' => 1,
                'name' => 'Portfolio Website',
                'title' => 'Portfolio Website',
                'description' => 'Website portfolio pribadi menggunakan Laravel, Livewire, Blade, dan Filament V3.',
                'url' => '#',
                'link' => '#',
                'github_url' => 'https://github.com/Dimasanugrahsaputra',
                'repository_url' => 'https://github.com/Dimasanugrahsaputra',
                'sort_order' => 1,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Admin Panel Portfolio',
                'title' => 'Admin Panel Portfolio',
                'description' => 'Admin panel untuk mengelola data skill, project, progress, dan contact.',
                'url' => '#',
                'link' => '#',
                'github_url' => 'https://github.com/Dimasanugrahsaputra',
                'repository_url' => 'https://github.com/Dimasanugrahsaputra',
                'sort_order' => 2,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Sistem Perpustakaan',
                'title' => 'Sistem Perpustakaan',
                'description' => 'Aplikasi sistem perpustakaan untuk mengelola data buku, anggota, peminjaman, dan pengembalian.',
                'url' => '#',
                'link' => '#',
                'github_url' => 'https://github.com/Dimasanugrahsaputra',
                'repository_url' => 'https://github.com/Dimasanugrahsaputra',
                'sort_order' => 3,
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $project) {
            $this->upsertById('projects', $project['id'], $project);
        }
    }

    private function seedProjectProgress(): void
    {
        if (! Schema::hasTable('project_progress')) {
            return;
        }

        $progresses = [
            [
                'id' => 1,
                'name' => 'Portfolio Website',
                'title' => 'Portfolio Website',
                'description' => 'Frontend portfolio sudah dibuat dan terhubung dengan data dari database.',
                'percentage' => 90,
                'progress' => 90,
                'status' => 'On Progress',
                'sort_order' => 1,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Sistem Perpustakaan',
                'title' => 'Sistem Perpustakaan',
                'description' => 'CRUD data buku, anggota, peminjaman, dan pengembalian sedang dikembangkan.',
                'percentage' => 80,
                'progress' => 80,
                'status' => 'On Progress',
                'sort_order' => 2,
                'order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($progresses as $progress) {
            $this->upsertById('project_progress', $progress['id'], $progress);
        }
    }

    private function upsertById(string $table, int $id, array $data): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $now = Carbon::now();

        $data['id'] = $id;
        $data['created_at'] = $now;
        $data['updated_at'] = $now;

        $columns = Schema::getColumnListing($table);

        $filteredData = collect($data)
            ->only($columns)
            ->toArray();

        if (! in_array('id', $columns)) {
            DB::table($table)->insert($filteredData);
            return;
        }

        DB::table($table)->updateOrInsert(
            ['id' => $id],
            $filteredData
        );
    }
}
