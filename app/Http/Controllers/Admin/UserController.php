<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Services\UserService;
use App\Services\ImageService;
use Illuminate\Validation\Rule;
use App\Models\Profile;
use App\Models\User;
use App\Models\Role;
use Session;
use Auth;
use DB;

class UserController extends Controller
{
    /**
     * The user service instance.
     *
     * @var \App\Services\UserService
     */
    protected $userService;
    protected $imageService;

    public function __construct(UserService $userService, ImageService $imageService)
    {
        $this->userService = $userService;
        $this->imageService = $imageService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $users = User::where('email', '!=', 'support@kanaitech.com')->get();
        // $users = User::all();
        
        $staff_roles = [
            'role' => ['Monitoring and Evaluation Officer', 'Communications Officer', 'Director'],
        ];

        $participant = [
            'role' => 'Participant', // role name
        ];

        $speaker = [
            'role' => 'Speaker', // role name
        ];

        $organizer = [
            'role' => 'Organizer', // role name
        ];

        $partner = [
            'role' => 'Partner', // role name
        ];

        $staff_members = $this->userService->filterByRoles($staff_roles);


        $participants = $this->userService->filterByRole($participant);
        $speakers = $this->userService->filterByRole($speaker);
        $organizers = $this->userService->filterByRole($organizer);
        $partners = $this->userService->filterByRole($partner);

        return view('admin.users.index')
            ->with('roles', Role::all())
            ->with('staff_members', $staff_members)
            ->with('participants', $participants)
            ->with('speakers', $speakers)
            ->with('organizers', $organizers)
            ->with('partners', $partners)
            ->with('users', $users);
    }

    /**
     * Display a listing of the partners.
     */
    public function partners()
    {
        $filters = [
            'role' => 'Partner',
        ];

        $users = $this->userService->getFilteredUsers($filters);

        $users_count = $this->userService->countFilteredUsers($filters);

        return view('admin.users.partners')
            ->with('users', $users)
            ->with('users_count', $users_count)
            ->with('roles', Role::all());
    }

    /**
     * Display a listing of event planners.
     */
    public function organizers()
    {
        $filters = [
            'role' => 'Organizer',
        ];

        $users = $this->userService->getFilteredUsers($filters);

        $users_count = $this->userService->countFilteredUsers($filters);

        return view('admin.users.organizers')
            ->with('users', $users)
            ->with('users_count', $users_count)
            ->with('roles', Role::all());
    }

    /**
     * Display a listing of the speakers.
     */
    public function speakers()
    {
        $filters = [
            'role' => 'Speaker',
        ];

        $users = $this->userService->getFilteredUsers($filters);

        $users_count = $this->userService->countFilteredUsers($filters);

        return view('admin.users.speakers')
            ->with('users', $users)
            ->with('users_count', $users_count)
            ->with('roles', Role::all());
    }

    /**
     * Display a listing of the participants.
     */
    public function participants()
    {
        $filters = [
            'role' => 'Participant',
        ];

        $users = $this->userService->getFilteredUsers($filters);

        $users_count = $this->userService->countFilteredUsers($filters);

        return view('admin.users.participants')
            ->with('users', $users)
            ->with('users_count', $users_count)
            ->with('roles', Role::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        request()->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:10', 'unique:users'],
            // 'nrc_number' => ['required', 'string', 'max:11', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // dd($request);
        DB::transaction(function () use ($request) {

            $role = Role::where('slug', $request->role)->first();  

            // $role = Role::where('id', $request->role_id)->first();

            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                // 'nrc_number' => $request->nrc_number,
                // 'dob' => $request->dob,
                // 'company' => $request->company,
                // 'job_title' => $request->job_title,
                // 'password' => Hash::make('p@ssword24'),
                'password' => Hash::make($request->password),

                'address' => $request->address,
                // 'street' => $request->street,
                // 'area' => $request->area,
                'town' => $request->town,
                'city' => $request->city,
                // 'province' => $request->province,
                'country' => $request->country,
            ]);

            $user->assignRole($role);
            // $user->roles()->attach($request->roles);

            $fileName = '';

            if ($request->hasfile('photo')) {
                $fileName = $this->imageService->upload($request->file('photo'), 'avatars');
            }

            Profile::create([
                'user_id' => $user->id,
                'avatar' => $fileName ? 'uploads/avatars/' . $fileName : 'uploads/avatar.png',
            ]);

            // return $user;
        });

        Session::flash('success', 'User added successfully.');
        return redirect()->route('admin.users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Get the user being updated
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                // The 'unique' rule, ignoring the current user's ID in the 'users' table
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => [
                'required',
                'string',
                Rule::unique('users')->ignore($user->id),
            ],
            'nrc_number' => [
                'required',
                'string',
                'max:11',
                Rule::unique('users')->ignore($user->id),
            ],
            'role_id' => ['required'],
        ]);

        $role = Role::where('id', $request->role_id)->first();

        $user = User::find($id);
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->nrc_number = $request->nrc_number;
        $user->dob = $request->dob;
        $user->company = $request->company;
        $user->job_title = $request->job_title;
        $user->address = $request->address;
        $user->street = $request->street;
        $user->area = $request->area;
        $user->town = $request->town;
        $user->province = $request->province;
        $user->country = $request->country;

        $user->save();
        $user->assignRole($role);

        Session::flash('success', 'User updated successfully.');
        return redirect()->route('admin.users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd($id);
        $user = User::find($id);
        $user->profile->delete();
        $user->delete();

        Session::flash('success', 'User deleted.');
        return redirect()->back();
    }

    /**
     * Show the form for editing a new resource.
     */
    public function resetPassword($id)
    {
        return view('admin.users.reset_user_password')
            ->with('pageTitle', 'Reset User Password')
            ->with('roles', Role::all())
            ->with('user', User::find($id));
    }
}
