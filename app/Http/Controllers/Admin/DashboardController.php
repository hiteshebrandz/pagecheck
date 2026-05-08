<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $blogs = Blog::query()->latest()->get();
        } catch (QueryException $exception) {
            $blogs = new Collection();
        }

        return view('dashboard', compact('blogs'));
    }
}
