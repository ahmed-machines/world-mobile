<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Lang;
use App\Core\Request;

class LangController extends Controller
{
    public function switch(Request $request, array $params = []): void
    {
        $code = strtolower((string) ($params['code'] ?? 'en'));
        Lang::set($code);
        $this->back('/');
    }
}
