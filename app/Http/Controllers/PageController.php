<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    //
    public function dashboard(Request $request)
    {
        if (!Auth::check()) {
            return view('welcome');
        }
        $query = Post::query();

        if ($request->boolean('for-my')) {
            $user = $request->user();

            $friends_from_ids = $user->friendsFrom()->pluck('users.id');
            $friends_to_ids   = $user->friendsTo()->pluck('users.id');
            $user_ids = $friends_from_ids->merge($friends_to_ids)->push($user->id);

            //dd($user_ids);

            $query->whereIn(
                'user_id',
                $user_ids
            );
        }

        $posts = $query->latest()->get();

        return view('dashboard', compact('posts'));
    }
    public function profile(User $user)
    {
        $posts = $user->posts()->latest()->get();

        return view('profile', compact('user', 'posts'));
    }

    public function status(Request $request)
    {
        $requests = $request->user()->pendingTo;
        $sent     = $request->user()->pendingFrom;
        $friends  = $request->user()->friends();

        return view('status', compact('requests', 'sent', 'friends'));
    }
}
