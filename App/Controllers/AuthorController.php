<?php
namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use Framework\Core\BaseController;
use App\Security\Access;
use App\Security\Csrf;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthorController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $action === 'index' || Access::isAdmin($this->user);
    }

    public function index(Request $request): Response
    {
        $authors = Author::getAll(null, [], 'name ASC');
        $counts = [];
        foreach (Book::getAll() as $book) {
            $counts[$book->authorId] = ($counts[$book->authorId] ?? 0) + 1;
        }
        return $this->html(['authors' => $authors, 'bookCounts' => $counts, 'message' => $request->get('message') === 'in-use' ? 'Autora nemožno odstrániť, kým má priradené knihy.' : '']);
    }

    public function create(Request $request): Response
    {
        return $this->html(['author' => new Author(), 'editing' => false, 'errors' => []], 'form');
    }

    public function edit(Request $request): Response
    {
        $author = $this->findAuthor($request->get('id'));
        if ($author === null) return $this->redirect($this->url('author.index'));
        return $this->html(['author' => $author, 'editing' => true, 'errors' => []], 'form');
    }

    public function save(Request $request): Response
    {
        if (!Csrf::valid($request)) return $this->redirect($this->url('author.index'));
        $id = $request->post('id');
        $editing = is_string($id) && $id !== '';
        $author = $editing ? $this->findAuthor($id) : new Author();
        if ($author === null) return $this->redirect($this->url('author.index'));

        $name = $request->post('name');
        $bio = $request->post('biography');
        $errors = [];
        if (!is_string($name) || trim($name) === '' || strlen(trim($name)) > 150) $errors[] = 'Meno autora musí mať 1 až 150 znakov.';
        if (!is_string($bio) || strlen($bio) > 3000) $errors[] = 'Životopis môže mať najviac 3000 znakov.';
        $author->name = is_string($name) ? trim($name) : '';
        $author->biography = is_string($bio) ? trim($bio) : '';
        if ($errors) return $this->html(['author' => $author, 'editing' => $editing, 'errors' => $errors], 'form');
        $author->save();
        return $this->redirect($this->url('author.index'));
    }

    public function delete(Request $request): Response
    {
        if (Csrf::valid($request)) {
            $author = $this->findAuthor($request->post('id'));
            if ($author !== null) {
                if (Book::getCount('authorId = ?', [$author->id]) > 0) {
                    return $this->redirect($this->url('author.index', ['message' => 'in-use']));
                }
                $author->delete();
            }
        }
        return $this->redirect($this->url('author.index'));
    }

    private function findAuthor(mixed $id): ?Author
    {
        return is_string($id) && ctype_digit($id) && (int)$id > 0 ? Author::getOne((int)$id) : null;
    }
}
