<?php
namespace App\Models;

use Framework\Core\Model;

class Book extends Model
{
    protected static ?string $tableName = 'books';
    protected static ?array $fillable = ['title', 'authorId', 'genre', 'publishedYear', 'description'];

    public ?int $id = null;
    public string $title = '';
    public int $authorId = 0;
    public string $genre = '';
    public int $publishedYear = 2000;
    public string $description = '';
}
