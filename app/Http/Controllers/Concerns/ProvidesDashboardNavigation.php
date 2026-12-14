<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait ProvidesDashboardNavigation
{
    protected function navigationFor(Request $request): array
    {
        return data_get(config('dashboard.roles'), $request->user()?->role?->role_name, [
            'items' => [],
            'footer' => [],
        ]);
    }
}
