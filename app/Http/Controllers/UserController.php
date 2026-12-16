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
            $query = User::with('status')->withCount('blogs');

            if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
                });
            }
            if ($request->status_id) {
            $query->where('status_id', $request->status_id);
            }
            $users = $query->get();
            $statuses = Status::all();
            return view('users.index', compact('users', 'statuses'));
        }

    /**
     * Show the form for creating a new user.
     */
    public function create()
        {
            $statuses = Status::all();

            return view('users.create', compact('statuses'));
        }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'status_id' => 'nullable|exists:statuses,id',
            ]);
            User::create($validated);
            return redirect()->route('users.index')->with('success', 'User saved');
        }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(string $id)
        {
            $user = User::findOrFail($id);
            $statuses = Status::all();

            return view('users.edit', compact('user', 'statuses'));
        }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, string $id)
        {
            $user = User::findOrFail($id);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'status_id' => 'required|exists:statuses,id',
            ]);
            $user->update($validated);
            return redirect()->route('users.index')->with('success', 'User updated');
        }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(string $id)
        {
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->route('users.index')->with('success', 'User moved to trash');
        }
}