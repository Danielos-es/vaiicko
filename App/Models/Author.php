<?php
namespace App\Models;

use Framework\Core\Model;

class Author extends Model
{
    protected static ?string $tableName = 'authors';
    protected static ?array $fillable = ['name', 'biography'];

    public ?int $id = null;
    public string $name = '';
    public string $biography = '';
}
