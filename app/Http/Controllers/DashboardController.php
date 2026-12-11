<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        $folders = $user->folders()->with('bookmarks')->get();
        $uncategorizedBookmarks = $user->bookmarks()->whereNull('folder_id')->get();

        return view('dashboard', compact('folders', 'uncategorizedBookmarks'));
    }
}