<?php

namespace App\Services;

use App\Models\Skill;

class SkillService
{
    public function ids(array $names): array
    {
        return collect($names)
            ->map(fn (string $name) => Skill::firstOrCreate(['name' => trim($name)])->id)
            ->all();
    }
}
