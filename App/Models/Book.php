<?php

namespace App\Models;

use Framework\Core\Model;

class Book extends Model
{
    protected static ?string $tableName = 'books';
    protected static ?array $fillable = ['title', 'author', 'genre', 'publishedYear', 'description'];

    public ?int $id = null;
    public string $title = '';
    public string $author = '';
    public string $genre = '';
    public int $publishedYear = 2000;
    public string $description = '';
}
