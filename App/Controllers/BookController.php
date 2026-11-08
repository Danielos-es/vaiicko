<?php

namespace App\Controllers;

use App\Models\Book;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class BookController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.katalog'));
    }

    public function create(Request $request): Response
    {
        return $this->html(['book' => new Book(), 'errors' => [], 'editing' => false], 'form');
    }

    public function edit(Request $request): Response
    {
        $book = $this->findBook($request->get('id'));
        if ($book === null) {
            return $this->redirect($this->url('home.katalog'));
        }
        return $this->html(['book' => $book, 'errors' => [], 'editing' => true], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.katalog'));
        }

        $id = $request->post('id');
        $editing = $id !== null && $id !== '';
        $book = $editing ? $this->findBook($id) : new Book();
        if ($book === null) {
            return $this->redirect($this->url('home.katalog'));
        }

        $title = $request->post('title');
        $author = $request->post('author');
        $genre = $request->post('genre');
        $year = $request->post('publishedYear');
        $description = $request->post('description');
        $errors = [];

        foreach (['title' => $title, 'author' => $author, 'genre' => $genre, 'description' => $description] as $field => $value) {
            if (!is_string($value)) {
                $errors[] = 'Neplatná hodnota poľa: ' . $field;
            }
        }
        if ($errors === []) {
            $title = trim($title);
            $author = trim($author);
            $genre = trim($genre);
            $description = trim($description);
            if ($title === '' || strlen($title) > 200) $errors[] = 'Názov musí mať 1 až 200 znakov.';
            if ($author === '' || strlen($author) > 150) $errors[] = 'Autor musí mať 1 až 150 znakov.';
            if ($genre === '' || strlen($genre) > 80) $errors[] = 'Žáner musí mať 1 až 80 znakov.';
            if (strlen($description) > 3000) $errors[] = 'Opis môže mať najviac 3000 znakov.';
        }
        $validYear = is_string($year) && preg_match('/^[0-9]{1,4}$/', $year) && (int)$year >= 1 && (int)$year <= (int)date('Y') + 5;
        if (!$validYear) $errors[] = 'Zadajte platný rok vydania.';

        if ($errors !== []) {
            $book->title = is_string($title) ? $title : '';
            $book->author = is_string($author) ? $author : '';
            $book->genre = is_string($genre) ? $genre : '';
            $book->description = is_string($description) ? $description : '';
            $book->publishedYear = $validYear ? (int)$year : 0;
            return $this->html(['book' => $book, 'errors' => $errors, 'editing' => $editing], 'form');
        }

        $book->title = $title;
        $book->author = $author;
        $book->genre = $genre;
        $book->publishedYear = (int)$year;
        $book->description = $description;
        $book->save();
        return $this->redirect($this->url('home.katalog'));
    }

    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $book = $this->findBook($request->post('id'));
            if ($book !== null) {
                $book->delete();
            }
        }
        return $this->redirect($this->url('home.katalog'));
    }

    private function findBook(mixed $id): ?Book
    {
        if (!is_string($id) || !ctype_digit($id) || (int)$id < 1) {
            return null;
        }
        return Book::getOne((int)$id);
    }
}
