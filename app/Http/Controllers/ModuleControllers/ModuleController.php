<?php

namespace App\Http\Controllers\ModuleControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ModuleController extends Controller
{
    public function index(Request $request): Response
    {
        return inertia('Modules/Module');
    }
}
