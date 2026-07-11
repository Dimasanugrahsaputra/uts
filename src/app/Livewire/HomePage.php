<?php

namespace App\Livewire;

use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class HomePage extends Component
{
    public function render(): View
    {
        $profile = Schema::hasTable('profiles')
            ? Profile::query()->find(1) ?? Profile::query()->first()
            : null;

        $fullName = $profile?->full_name
            ?: $profile?->name
            ?: 'Dimas Anugrah Saputra';

        return view('livewire.home-page', [
            'profile' => $profile,

            'skills' => $this->getActiveRecords(
                model: new Skill(),
                table: 'skills',
            ),

            'projects' => $this->getActiveRecords(
                model: new Project(),
                table: 'projects',
            ),

            'projectProgresses' => $this->getActiveRecords(
                model: new ProjectProgress(),
                table: 'project_progress',
            ),

            'avatarUrl' => $this->resolveImageUrl(
                $profile?->avatar_path
            ),

            'profileInitial' => Str::upper(
                Str::substr($fullName, 0, 1)
            ),

            'whatsappNumber' => $this->formatWhatsappNumber(
                $profile?->phone
            ),
        ]);
    }

    private function resolveImageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return null;
    }

    private function getActiveRecords(
        Model $model,
        string $table
    ): Collection {
        if (! Schema::hasTable($table)) {
            return new Collection();
        }

        $query = $model->newQuery();

        if (Schema::hasColumn($table, 'is_active')) {
            $query->where('is_active', true);
        }

        if (Schema::hasColumn($table, 'sort_order')) {
            $query->orderBy('sort_order');
        } elseif (Schema::hasColumn($table, 'order')) {
            $query->orderBy('order');
        } elseif (Schema::hasColumn($table, 'id')) {
            $query->orderBy('id');
        }

        return $query->get();
    }

    private function formatWhatsappNumber(?string $phone): ?string
    {
        if (blank($phone)) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            return '62' . substr($phone, 1);
        }

        if (! str_starts_with($phone, '62')) {
            return '62' . $phone;
        }

        return $phone;
    }
}