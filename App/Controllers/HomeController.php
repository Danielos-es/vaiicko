<?php
namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class HomeController extends BaseController
{
    public function authorize(Request $request, string $action): bool { return true; }

    public function index(Request $request): Response { return $this->html(); }

    public function katalog(Request $request): Response
    {
        $search = $request->get('q');
        $q = is_string($search) ? trim(substr($search, 0, 100)) : '';
        $selectedGenre = $request->get('genre');
        $genre = is_string($selectedGenre) ? trim(substr($selectedGenre, 0, 80)) : '';
        $requestedSort = $request->get('sort');
        $sort = is_string($requestedSort) && in_array($requestedSort, ['title', 'author', 'year'], true) ? $requestedSort : 'title';

        $authors = Author::getAll(null, [], 'name ASC');
        $authorNames = [];
        $matchingAuthorIds = [];
        foreach ($authors as $author) {
            $authorNames[$author->id] = $author->name;
            if ($q !== '' && stripos($author->name, $q) !== false) $matchingAuthorIds[] = $author->id;
        }

        $where = [];
        $params = [];
        if ($q !== '') {
            if ($matchingAuthorIds) {
                $marks = implode(',', array_fill(0, count($matchingAuthorIds), '?'));
                $where[] = '(title LIKE ? OR authorId IN (' . $marks . '))';
                $params[] = '%' . $q . '%';
                array_push($params, ...$matchingAuthorIds);
            } else {
                $where[] = 'title LIKE ?';
                $params[] = '%' . $q . '%';
            }
        }
        if ($genre !== '') { $where[] = 'genre = ?'; $params[] = $genre; }
        $orderBy = ['title' => 'title ASC', 'author' => 'authorId ASC, title ASC', 'year' => 'publishedYear DESC, title ASC'][$sort];
        $books = Book::getAll($where ? implode(' AND ', $where) : null, $params, $orderBy);
        if ($sort === 'author') {
            usort($books, static fn(Book $a, Book $b) => (strnatcasecmp($authorNames[$a->authorId] ?? '', $authorNames[$b->authorId] ?? '')) ?: strnatcasecmp($a->title, $b->title));
        }
        $allBooks = Book::getAll(null, [], 'genre ASC');
        $genres = array_values(array_unique(array_map(static fn(Book $book): string => $book->genre, $allBooks)));

        return $this->html(compact('books', 'q', 'genre', 'sort', 'genres', 'authorNames'));
    }
}
