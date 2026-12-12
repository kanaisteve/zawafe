<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Participant;
use App\Models\Company;
use App\Models\Profile;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    protected $dates = ['dob'];

    // protected $fillable = [
    //     'name',
    //     'email',
    //     'phone',
    //     'photo',
    //     'password',
    // ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the username.
     *
     * @return string
     */
    public function getUserNameAttribute()
    {
        return strtolower($this->first_name).''.strtolower($this->last_name);
    }

    // public function setPasswordAttribute($password) {
    //     $this->attributes['password'] = Hash::make($password);
    // }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function registrations()
    {
        return $this->hasMany(Participant::class);
    }

    // a user has one company
    public function company()
    {
        return $this->hasOne(Company::class, 'company_id');
    }

    // a user belongs to many companies
    public function companies()
    {
        return $this->belongsToMany(Company::class, 'companies');
    }

    public function assignCompany(Company $company)
    {
        return $this->companies()->sync($company);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /*
    * Check if user has a role
    * @param string $role
    * @return bool
    */
    public function hasRole(string $role)
    {
        return null !== $this->roles()
            ->where('slug', $role)->first();
    }

    public function assignRole(Role $role)
    {
        // return $this->roles()->save($role);
        return $this->roles()->sync($role);
    }

    public function attachRole(Role $role)
    {
        return $this->roles()->attach($role);
    }

    /*
    * Check if user has any given role
    * @param array $role
    * @return bool
    */
    public function hasRoles(array $role)
    {
        return null !== $this->roles()->whereIn('slug', $role)->first();
    }

    // relation btn user and loans: a user has many loans.
    // public function loans()
    // { // $user->loans
    //     return $this->hasMany(Loan::class);
    // }

     /**
     * Allow Multiple Roles If multiple roles should be filtered,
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
    * Allow Multiple Roles If multiple roles should be filtered,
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

    // relation btn user and posts: a user has many posts.
    public function posts()
    { // $user->posts
        return $this->hasMany(Post::class);
    }

    // relation btn user and comments: a user has many comments.
    public function comments()
    { // $user->comments
        return $this->hasMany(Comment::class);
    }

    public function projects()
    { // $user->projects
        return $this->hasMany(Project::class);
    }
}
