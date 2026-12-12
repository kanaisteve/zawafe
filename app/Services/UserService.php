<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use App\Models\Profile;
use App\Mail\Welcome;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

// use Spatie\Permission\Models\Role as SpatieRole;
// use Spatie\Permission\Models\Permission;

class UserService
{

    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Create a new user with optional avatar.
     *
     * @param array $userData
     * @param \Illuminate\Http\UploadedFile|null $avatar
     * @return \App\Models\User
     */
    public function createUser(array $userData, string $roleName = 'Tenant', User $authUser): User
    {
        // Check authorization
        if (!$authUser->can('admin', User::class)) {
            abort(403, 'Unauthorized action.');
        }

        // dd($userData);

        // Create new user
        $user = DB::transaction(function () use ($userData, $roleName) {
            $userRole = Role::where('name', $roleName)->first();

            $user = User::create([
                'first_name' => $userData['first_name'],
                'last_name' => $userData['last_name'],
                'mobile_number' => $userData['mobile_number'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                //'avatar' => null,
            ]);

            $user->assignRole($userRole);
            // $user->roles()->attach($request->roles);

            Profile::create([
                'user_id' => $user->id,
                'avatar' => 'uploads/avatars/avatar.png'
            ]);

            if ($userRole->slug == 'maintenance-team') {
                $profile = Profile::where('user_id', $user->id)->first();

                $profile->job_title = $userData['job_title'];
                $profile->district_id = $userData['district_id'];

                $profile->save();
            }
            return $user;
        });

        // Mail::to($user)->send(new Welcome($user));
        

        return $user;
        
    }

    /**
     * Update an existing user.
     *
     * @param  User   $user
     * @param  array  $data
     * @return User
     */
    public function updateUser(User $user, array $userData, User $authUser): User
    {
        // Check authorization
        if (!$authUser->can('admin', User::class)) {
            abort(403, 'Unauthorized action.');
        }

        // $user = Auth::user();

        $user->update([
            'first_name' => $userData['first_name'],
            'last_name' => $userData['last_name'],
            'mobile_number' => $userData['mobile_number'],
            'email' => $userData['email'],
        ]);

        // update extra data for worker
        if ($user->hasRole('maintenance-team')) {
            $profile = Profile::where('user_id', $user->id)->first();

            $profile->job_title = $userData['job_title'];
            $profile->district_id = $userData['district_id'];

            $profile->save();
        }

        if (isset($userData['password'])) {
            // $user->password = bcrypt($data['password']);
            $user->password = Hash::make($userData['password']);
        }

        return $user;
    }

    /**
     * Update an existing user.
     *
     * @param  User   $user
     * @param  array  $data
     * @return User
     */
    public function update(User $user, array $data, FileUploaded $avatar = null): User
    {
        // Check authorization
        // if (!$authUser->can('admin', User::class)) {
        //     abort(403, 'Unauthorized action.');
        // }

        // $user = Auth::user();

        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'mobile_number' => $data['mobile_number'],
            'email' => $data['email'],
        ]);

        if ($avatar) {
            if ($user->profile->avatar) {
                Storage::delete($user->profile->avatar);
            }

            $filePath = $this->imageService->upload($avatar, 'users', 200, 200);
            $user->profile->avatar = $filePath;
            $user->profile->save();
        }

        if (isset($data['password'])) {
            // $user->password = bcrypt($data['password']);
            $user->password = Hash::make($data['password']);
        }

        return $user;
    }

    /**
     * Update the authenticated user profile.
     *
     * @param array $data
     * @return User
     */
    public function updateProfile(array $data): User
    {
        $user = Auth::user();

        $user->profile()->update($data);

        return $user;
    }

    /**
     * Update the user profile by admin.
     *
     * @param array $data
     * @return User
     */

    public function updateUserProfile(User $user, array $data)
    {
        $user->profile()->update($data);

        return $user;
    }

    /**
     * Update the authenticated user's avatar.
     *
     * @param  \Illuminate\Http\UploadedFile  $avatar
     * @return \App\Models\User
     */
    public function updateAvatar(UploadedFile $avatar)
    {
        $user = Auth::user();

        if ($user->profile->avatar) {
            Storage::delete($user->profile->avatar);
        }

        $filePath = $this->imageService->upload($avatar, 'users', 200, 200);
        $user->profile->avatar = $filePath;
        $user->save();

        return $user;
    }

    /**
     * Update a user's password.
     *
     * @param \App\Models\User $user
     * @param string $password
     * @return void
     */
    public function updatePassword(User $user, $newPassword): void
    {
        $user->password = Hash::make($newPassword);
        $user->save();
    }

    /**
     * Change the authenticated user password.
     *
     * @param array $data
     * @return User
     */
    public function changePassword(array $data): User
    {
        $user = Auth::user();

        if (!Hash::check($data['current_password'], $user->password)) {
            throw new \InvalidArgumentException('The current password is incorrect.');
        }

        $user->update(['password' => Hash::make($data['password'])]);

        return $user;
    }

    /**
     * Verify a user's account.
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function verifyAccount(User $user): void
    {
        if ($user->email_verified_at) {
            throw ValidationException::withMessages([
                'email' => 'Account is already verified.',
            ]);
        }
        $user->email_verified_at = Carbon::now();
        $user->save();
    }

    /**
     * Delete an existing user.
     *
     * @param  User  $user
     * @return bool
     */
    public function delete(User $user): bool
    {
        $user->delete();

        // any additional operations required after user deletion

        return true;
    }

    /**
     * Get all users.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllUsers()
    {
        return User::all();
    }

    /**
    * allows filtering by multiple roles instead of just one.
    */
   public function filterByRoles(array $filters = []): iterable
   {
       $query = User::query();

       // if (isset($filters['role'])) {
           $query->whereHas('roles', function ($query) use ($filters) {
               $query->whereIn('name', (array) $filters['role']);
           });
       // }

       return $query->get();
   }

   /**
   * Filter by one role
   */
  public function filterByRole(array $filters = []): iterable
  {
      $query = User::query();

      if (isset($filters['role'])) {
          $query->whereHas('roles', function ($query) use ($filters) {
              $query->where('name', $filters['role']);
          });
      }

      return $query->get();
  }

    /**
     * retrieves users based on multiple filters
     */
    public function getFilteredUsers(array $filters = []): iterable
    {
        $query = User::query();

        if (isset($filters['name'])) {
            $query->where('first_name', 'LIKE', '%' . $filters['name'] . '%')
                ->orWhere('last_name', 'LIKE', '%' . $filters['name'] . '%');
        }

        if (isset($filters['email'])) {
            $query->where('email', 'LIKE', '%' . $filters['email'] . '%');
        }

        if (isset($filters['role'])) {
            $query->whereHas('roles', function ($query) use ($filters) {
                $query->where('name', $filters['role']);
            });
        }

        if (isset($filters['mobile_number'])) {
            $query->where('mobile_number', 'like', '%' . $filters['mobile_number'] . '%');
        }

        if (isset($filters['order_by'])) {
            $orderBy = $filters['order_by'];

            $query->orderBy($orderBy['column'], $orderBy['direction']);
        }

        return $query->get();
    }

    public function countFilteredUsers(array $filters = []): int
    {
        $query = User::query();

        if (isset($filters['name'])) {
            $query->where('first_name', 'LIKE', '%' . $filters['name'] . '%')
                ->orWhere('last_name', 'LIKE', '%' . $filters['name'] . '%');
        }

        if (isset($filters['email'])) {
            $query->where('email', 'LIKE', '%' . $filters['email'] . '%');
        }

        if (isset($filters['mobile_number'])) {
            $query->where('mobile_number', 'like', '%' . $filters['mobile_number'] . '%');
        }

        if (isset($filters['role'])) {
            $query->whereHas('roles', function ($query) use ($filters) {
                $query->where('name', $filters['role']);
            });
        }

        return $query->count();
    }

    /**
     * Count users.
     *
     * @return int
     */
    public function countUsers(): int
    {
        return User::count();
    }

    /**
     * Get a user by their ID.
     *
     * @param  int  $id
     * @return \App\Models\User
     */
    public function getUserById(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Get a user by their email address.
     *
     * @param  string  $email
     * @return \App\Models\User
     */
    public function getUserByEmail(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    /**
     * Get a user by mobile number.
     *
     * @param string $mobileNumber
     * @return \App\Models\User|null
     */
    public function getUserByMobileNumber($mobileNumber): User
    {
        return User::where('mobile_number', $mobileNumber)->first();
    }

    /**
     * Get the user fullname for the given user id.
     *
     * @param  int  $userId
     * @return string
     */

    public function getUserFullName(User $user): string
    {
        return $user->first_name . ' ' . $user->last_name;
    }

    /**
     * Get the username for the given user id.
     *
     * @param  int  $userId
     * @return string|null
     */
    public function getUsername($userId)
    {
        $user = User::find($userId);
        return $user ? $user->name : null;
    }

    /**
     * Check if a user exists by their email address.
     *
     * @param  string  $email
     * @return bool
     */
    public function doesUserExist(string $email): bool
    {
        return User::where('email', $email)->exists();
    }

    /**
     * Handling Roles and Permissions
     */
    public function addRole(User $user, string $roleName): void
    {
        $role = Role::findByName($roleName);

        if (!$user->hasRole($role)) {
            $user->assignRole($role);
        }
    }

    public function removeRole(User $user, string $roleName): void
    {
        $role = Role::findByName($roleName);

        if ($user->hasRole($role)) {
            $user->removeRole($role);
        }
    }

    public function canAccess(User $user, string $permissionName): bool
    {
        return $user->hasPermissionTo($permissionName);
    }

    public function addPermission(string $permissionName): void
    {
        Permission::create(['name' => $permissionName]);
    }

    public function getPermission(string $permissionName): Permission
    {
        return Permission::findByName($permissionName);
    }

    public function getAllPermissions(): array
    {
        return Permission::all()->toArray();
    }

    // any additional user-related operations can be added here
}