<?php
namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'users';
    protected static ?array $fillable = ['username', 'passwordHash', 'role', 'active'];

    public ?int $id = null;
    public string $username = '';
    public string $passwordHash = '';
    public string $role = 'reader';
    public int $active = 1;
}
