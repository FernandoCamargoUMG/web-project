<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//use App\Models\BelongsToMany;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn(string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    //relaciones de las tablas
    public function isRelated(User $user)
    {
        // Verifica si ya hay una amistad aceptada
        $alreadyFriends = $this->friends()->contains($user);

        // Verifica si ya hay una solicitud pendiente
        $hasPending = $this->pendingFrom()->where('to_id', $user->id)->exists() || $this->pendingTo()->where('from_id', $user->id)->exists();

        return $alreadyFriends || $hasPending;
    }

    public function from()
    {
        return $this->BelongsToMany(User::class, 'friends', 'from_id', 'to_id');
    }

    public function to()
    {
        return $this->BelongsToMany(User::class, 'friends', 'to_id', 'from_id');
    }
    // metodos para traer amistades
    public function friends()
    {
        return $this->friendsFrom->merge($this->friendsTo);
    }
    public function FriendsFrom()
    {
        return $this->from()->wherePivot('accepted', true);
    }

    public function FriendsTo()
    {
        return $this->to()->wherePivot('accepted', true);
    }
    // friends request
    public function pendingFrom()
    {
        return $this->from()->wherePivot('accepted', false);
    }

    public function pendingTo()
    {
        return $this->to()->wherePivot('accepted', false);
    }

    

}
