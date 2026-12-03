<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * The roles and their existing User relationships.
     */
    private array $roles = [
        'employer' => [
            'label' => 'Employers',
            'relation' => 'employerRegistration',
        ],
        'employee' => [
            'label' => 'Employees',
            'relation' => 'employeeRegistration',
        ],
        'student' => [
            'label' => 'Students',
            'relation' => 'studentRegistration',
        ],
        'freelancer' => [
            'label' => 'Freelancers',
            'relation' => 'freelancerRegistration',
        ],
        'mentor' => [
            'label' => 'Mentors',
            'relation' => 'mentorRegistration',
        ],
        'investor' => [
            'label' => 'Investors',
            'relation' => 'investorRegistration',
        ],
    ];

    /**
     * All members or members filtered by a particular role.
     */
    public function index(Request $request, ?string $role = null)
    {
        if ($role !== null && ! array_key_exists($role, $this->roles)) {
            abort(404);
        }

        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in(['active', 'inactive', 'pending']),
            ],
            'verification' => [
                'nullable',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
        ]);

      
$query = User::query();

if ($role !== null) {
    $query->where('role', $role)
        ->with($this->roles[$role]['relation']);
} else {
    $query->whereIn('role', array_keys($this->roles));
}


        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });

            // When viewing a specific role, keep search within that role.
            if ($role !== null) {
                $query->where('role', $role);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('verification')) {
            $query->where(
                'verification_status',
                $request->input('verification')
            );
        }

        $members = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->whereIn('role', array_keys($this->roles))
            ->groupBy('role')
            ->pluck('total', 'role');

        $totalMembers = User::whereIn(
            'role',
            array_keys($this->roles)
        )->count();

        $activeMembers = User::whereIn(
            'role',
            array_keys($this->roles)
        )->where('status', 'active')->count();

        $pendingMembers = User::whereIn(
            'role',
            array_keys($this->roles)
        )->where('verification_status', 'pending')->count();

        return view('admin.members.index', [
            'members' => $members,
            'roles' => $this->roles,
            'currentRole' => $role,
            'roleCounts' => $roleCounts,
            'totalMembers' => $totalMembers,
            'activeMembers' => $activeMembers,
            'pendingMembers' => $pendingMembers,
        ]);
    }

    /**
     * View a member's account and registration profile.
     */
    public function show(User $user)
    {
        if (! array_key_exists($user->role, $this->roles)) {
            abort(404);
        }

        $relation = $this->roles[$user->role]['relation'];

        $user->load($relation);

        $profile = $user->getRelation($relation);

        return view('admin.members.show', [
            'member' => $user,
            'profile' => $profile,
            'roleLabel' => $this->roles[$user->role]['label'],
            'roles' => $this->roles,
        ]);
    }
}
