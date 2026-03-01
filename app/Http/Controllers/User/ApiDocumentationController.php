<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ApiDocumentationController extends Controller
{
    /**
     * Display the API documentation page
     */
    public function index(): View
    {
        return view('pages.user.api.docs');
    }
}
