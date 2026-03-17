<?php

namespace App\Presentation\Http\Controllers\Docs;

use Illuminate\Contracts\View\View;

final class SwaggerUiController
{
    public function __invoke(): View
    {
        return view('docs.swagger', [
            'specUrl' => url('/openapi.yaml'),
        ]);
    }
}
