<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('staff.index', ['staffMembers' => User::withCount('sales')->latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('staff.form', ['staff' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        User::create($data);

        return redirect()->route('staff.index')->with('success', 'Staff account created.');
    }

    public function edit(User $staff): View
    {
        return view('staff.form', compact('staff'));
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $data = $this->validated($request, $staff);
        if (! filled($data['password'] ?? null)) {
            unset($data['password']);
        }
        if ($request->hasFile('avatar')) {
            if ($staff->avatar) {
                Storage::disk('public')->delete($staff->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Staff account updated.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        abort_if(auth()->id() === $staff->id, 422, 'You cannot delete your own account.');
        abort_if(User::count() <= 1, 422, 'At least one staff account is required.');
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff account archived.');
    }

    private function validated(Request $request, ?User $staff = null): array
    {
        return $request->validate([
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users')->ignore($staff)],
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($staff)],
            'password' => [$staff ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
            'avatar' => ['nullable', File::image()->max(2 * 1024)],
        ]);
    }
}
