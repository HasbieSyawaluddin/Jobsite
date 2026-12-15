<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Company extends Model implements Authenticatable
{
    use HasFactory;
    protected $fillable = [
        'email',
        'name',
        'telp',
        'password',
        'role',
        'verify_key',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    use Notifiable;

    // Other properties and methods...

    public function getAuthIdentifierName()
    {
        return 'id'; // Change this if your identifier column has a different name
    }

    public function getAuthIdentifier()
    {
        return $this->getKey();
    }

    public function getAuthPassword()
    {
        return $this->password; // Assuming your password column is named 'password'
    }

    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token'; // Change this if your remember token column has a different name
    }
}
