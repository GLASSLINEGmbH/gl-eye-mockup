<?php

declare(strict_types=1);

namespace Src\Domain\TermsPackages\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\Workspace\Entities\Workspace;

class TermsPackageFactory extends Factory
{
    protected $model = TermsPackage::class;

    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'name' => 'Standard Package',
            'description' => 'The default terms package.',
            'is_default' => true,
        ];
    }
}
