<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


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
        'business_id',
        'name',
        'email',
        'role_id',
        'phone',
        'nic',
        'passport',
        'country',
        'address',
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

    public function role(){
        return $this->belongsTo(Role::class);
    }

    public function business(){
        return $this->belongsTo(Business::class);
    }

    public function getAllowedAirlineCodes()
    {
        $query = AirLine::query();

        if ($this->role->power_level == 1) {
            // Super admin gets all enabled airlines
            return $query->where('status', 'enable')
                ->pluck('code')
                ->map(function($code) {
                    return strtoupper(trim($code));
                })
                ->filter()
                ->toArray();
        }

        // For regular users, use a subquery approach
        $businessId = $this->business_id;

        return $query->where('status', 'enable')
            ->where(function($q) use ($businessId) {
                // Get airlines that are either not in business_airlines for this business
                // OR are in business_airlines with status 'enable'
                $q->whereNotIn('id', function($subQuery) use ($businessId) {
                    $subQuery->select('air_line_id')
                        ->from('business_airlines')
                        ->where('business_id', $businessId)
                        ->where('status', 'disable');
                });
            })
            ->pluck('code')
            ->map(function($code) {
                return strtoupper(trim($code));
            })
            ->filter()
            ->toArray();
    }
}
