<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display the list of users.
     */
    public function index(Request $request)
    {
        $query = User::with('status')->withCount('blog');

        // Search by name or email.
        if ($request->filled('q')) {
            $search = '%' . $request->input('q') . '%';

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', $search)
                    ->orWhere('email', 'LIKE', $search);
            });
        }

        // Filter by status.
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->input('status_id'));
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();
        $statuses = Status::all();

        return view('users.index', compact('users', 'statuses'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $user = User::all();
        $statuses = Status::all();

        return view('users.create', compact('user', 'statuses'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->status_id = $request->input('status_id');
        $user->save();

        return redirect()->route('users.index')->with('success', 'User saved.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $statuses = Status::all();

        return view('users.create', compact('user', 'statuses'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->status_id = $request->input('status_id');
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User moved to trash.');
    }
}
