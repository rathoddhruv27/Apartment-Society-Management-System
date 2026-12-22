<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\HasRolesAndPermissions;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRolesAndPermissions, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'second_name',
        'email',
        'phone',
        'avatar',
        'password',
        'status',
        'profile_image',
        'custom_instructions_about',
        'custom_instructions_respond',
        'custom_instructions_enabled',
        'gemini_api_key',
        'openai_api_key',
        'groq_api_key',
        'deepseek_api_key',
        'anthropic_api_key',
    ];

    /**
     * Get user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->name . ' ' . ($this->second_name ?? ''));
    }

    /**
     * Get user's avatar URL.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }
        return null;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'gemini_api_key',
        'openai_api_key',
        'groq_api_key',
        'deepseek_api_key',
        'anthropic_api_key',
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
            'custom_instructions_enabled' => 'boolean',
            'gemini_api_key' => 'encrypted',
            'openai_api_key' => 'encrypted',
            'groq_api_key' => 'encrypted',
            'deepseek_api_key' => 'encrypted',
            'anthropic_api_key' => 'encrypted',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function userApartments(): HasMany
    {
        return $this->hasMany(UserApartment::class);
    }

    public function apartments(): BelongsToMany
    {
        return $this->belongsToMany(Apartment::class, 'user_apartments')
                    ->withPivot(['occupancy_type', 'is_primary', 'start_date', 'end_date', 'status'])
                    ->withTimestamps();
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function assignedComplaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'assigned_to');
    }

    public function visitors(): HasMany
    {
        return $this->hasMany(Visitor::class);
    }

    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class, 'created_by');
    }

    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(EmergencyContact::class);
    }

    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class);
    }
}
