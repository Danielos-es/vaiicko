<?php
namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use Framework\Core\BaseController;
use App\Security\Access;
use App\Security\Csrf;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class BookController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return Access::isAdmin($this->user);
    }

    public function index(Request $request): Response { return $this->redirect($this->url('home.katalog')); }

    public function create(Request $request): Response
    {
        return $this->html(['book' => new Book(), 'authors' => Author::getAll(null, [], 'name ASC'), 'errors' => [], 'editing' => false], 'form');
    }

    public function edit(Request $request): Response
    {
        $book = $this->findBook($request->get('id'));
        if ($book === null) return $this->redirect($this->url('home.katalog'));
        return $this->html(['book' => $book, 'authors' => Author::getAll(null, [], 'name ASC'), 'errors' => [], 'editing' => true], 'form');
    }

    public function save(Request $request): Response
    {
        if (!Csrf::valid($request)) return $this->redirect($this->url('home.katalog'));
        $id = $request->post('id');
        $editing = is_string($id) && $id !== '';
        $book = $editing ? $this->findBook($id) : new Book();
        if ($book === null) return $this->redirect($this->url('home.katalog'));

        $title = $request->post('title');
        $authorId = $request->post('authorId');
        $genre = $request->post('genre');
        $year = $request->post('publishedYear');
        $description = $request->post('description');
        $errors = [];
        if (!is_string($title) || trim($title) === '' || strlen(trim($title)) > 200) $errors[] = 'Názov musí mať 1 až 200 znakov.';
        if (!is_string($genre) || trim($genre) === '' || strlen(trim($genre)) > 80) $errors[] = 'Žáner musí mať 1 až 80 znakov.';
        if (!is_string($description) || strlen($description) > 3000) $errors[] = 'Opis môže mať najviac 3000 znakov.';
        $validAuthorId = is_string($authorId) && ctype_digit($authorId) && (int)$authorId > 0 && Author::getOne((int)$authorId) !== null;
        if (!$validAuthorId) $errors[] = 'Vyberte existujúceho autora.';
        $validYear = is_string($year) && preg_match('/^[0-9]{1,4}$/', $year) && (int)$year >= 1 && (int)$year <= (int)date('Y') + 5;
        if (!$validYear) $errors[] = 'Zadajte platný rok vydania.';

        $book->title = is_string($title) ? trim($title) : '';
        $book->genre = is_string($genre) ? trim($genre) : '';
        $book->description = is_string($description) ? trim($description) : '';
        $book->authorId = $validAuthorId ? (int)$authorId : 0;
        $book->publishedYear = $validYear ? (int)$year : 0;
        if ($errors) return $this->html(['book' => $book, 'authors' => Author::getAll(null, [], 'name ASC'), 'errors' => $errors, 'editing' => $editing], 'form');
        $book->save();
        return $this->redirect($this->url('home.katalog'));
    }

    public function delete(Request $request): Response
    {
        if (Csrf::valid($request)) {
            $book = $this->findBook($request->post('id'));
            if ($book !== null) $book->delete();
        }
        return $this->redirect($this->url('home.katalog'));
    }

    private function findBook(mixed $id): ?Book
    {
        return is_string($id) && ctype_digit($id) && (int)$id > 0 ? Book::getOne((int)$id) : null;
    }
}
