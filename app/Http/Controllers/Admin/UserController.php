<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('user.view'), 403);

        if ($request->ajax()) {
            $users = User::with('roles')
                ->when($request->search['value'] ?? null, function ($q, $search) {
                    $q->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%")
                          ->orWhere('mobile', 'like', "%{$search}%");
                    });
                })
                ->orderBy('id', 'desc');

            $total = $users->count();
            $data  = $users->skip($request->start ?? 0)->take($request->length ?? 10)->get();

            return response()->json([
                'draw'            => intval($request->draw),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data->map(fn($u) => [
                    'id'         => $u->id,
                    'name'       => '<div class="d-flex align-items-center gap-2"><img src="' . $u->avatar_url . '" class="rounded-circle" width="32" height="32"><span>' . e($u->name) . '</span></div>',
                    'email'      => e($u->email),
                    'mobile'     => e($u->mobile ?? '-'),
                    'role'       => '<span class="badge bg-primary">' . e($u->role_name) . '</span>',
                    'status'     => $u->status === 'active'
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>',
                    'created_at' => $u->created_at->format('d M Y'),
                    'actions'    => $this->renderActions($u),
                ]),
            ]);
        }

        return view('admin.users.index');
    }

    public function create()
    {
        abort_unless(auth()->user()->can('user.create'), 403);
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $user = User::create($data);
        $user->assignRole($data['role']);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        abort_unless(auth()->user()->can('user.view'), 403);
        $user->load('roles');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        abort_unless(auth()->user()->can('user.edit'), 403);
        $roles = Role::orderBy('name')->get();
        $user->load('roles');
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->user()->can('user.delete'), 403);

        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'You cannot delete yourself.'], 422);
        }

        $user->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }

    public function toggleStatus(User $user)
    {
        abort_unless(auth()->user()->can('user.edit'), 403);
        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
        return response()->json([
            'message' => 'Status updated.',
            'status'  => $user->status,
        ]);
    }

    private function renderActions(User $user): string
    {
        $html = '<div class="d-flex gap-1">';
        if (auth()->user()->can('user.view')) {
            $html .= '<a href="' . route('admin.users.show', $user) . '" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>';
        }
        if (auth()->user()->can('user.edit')) {
            $html .= '<a href="' . route('admin.users.edit', $user) . '" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>';
            $toggleClass = $user->status === 'active' ? 'btn-secondary' : 'btn-success';
            $toggleIcon  = $user->status === 'active' ? 'bi-pause-circle' : 'bi-play-circle';
            $html .= '<button class="btn btn-sm ' . $toggleClass . ' btn-toggle-status" data-id="' . $user->id . '" data-url="' . route('admin.users.toggle-status', $user) . '"><i class="bi ' . $toggleIcon . '"></i></button>';
        }
        if (auth()->user()->can('user.delete') && $user->id !== auth()->id()) {
            $html .= '<button class="btn btn-sm btn-danger btn-delete" data-id="' . $user->id . '" data-url="' . route('admin.users.destroy', $user) . '"><i class="bi bi-trash"></i></button>';
        }
        $html .= '</div>';
        return $html;
    }
}
