<?php
namespace App\Controllers;

use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Auth\UserIdentity;
use App\Models\Product;
use App\Auth\Csrf;

/** CRUD kategórií s použitím vstavaného Vaííčko ORM. */
class CategoryController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        $identity = $this->user->getIdentity();

        return $this->user->isLoggedIn()
            && $identity instanceof \App\Auth\UserIdentity
            && $identity->isAdmin();
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'categories' => Category::getAll(orderBy: '`id` DESC'),
            'deleteBlocked' => (int)$request->value('blocked') === 1
        ]);
    }

    public function add(Request $request): Response
    {
        return $this->html(['category' => new Category(), 'errors' => []], 'form');
    }

    public function edit(Request $request): Response
    {
        $category = $this->getCategoryOr404((int)$request->value('id'));
        return $this->html(['category' => $category, 'errors' => []], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        Csrf::validate($request);
        $id = (int)$request->post('id');
        $category = $id > 0 ? $this->getCategoryOr404($id) : new Category();
        $name = trim((string)$request->post('name'));
        $description = trim((string)$request->post('description'));
        $slug = trim((string)$request->post('slug'));

        $category->setName($name);
        $category->setDescription($description);
        $category->setSlug($slug);

        $errors = [];
        if ($name === '') $errors[] = 'Názov je povinný.';
        if (mb_strlen($name) > 100) $errors[] = 'Názov môže mať najviac 100 znakov.';
        if (mb_strlen($description) > 1000) $errors[] = 'Popis môže mať najviac 1000 znakov.';
        if ($slug === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) {
            $errors[] = 'Slug musí obsahovať len malé písmená bez diakritiky, čísla a pomlčky.';
        }
        if (mb_strlen($slug) > 100) $errors[] = 'Slug môže mať najviac 100 znakov.';

        if ($errors !== []) {
            return $this->html(['category' => $category, 'errors' => $errors], 'form');
        }

        $category->save(); // INSERT alebo UPDATE podľa stavu ORM modelu
        return $this->redirect($this->url('category.index'));
    }


    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        Csrf::validate($request);

        $category = $this->getCategoryOr404(
            (int)$request->post('id')
        );

        $products = Product::getAll(
            'category_id = ?',
            [$category->getId()]
        );

        if (!empty($products)) {
            return $this->redirect(
                $this->url('category.index', ['blocked' => 1])
            );
        }

        $category->delete();

        return $this->redirect(
            $this->url('category.index')
        );
    }
    private function getCategoryOr404(int $id): Category
    {
        if ($id <= 0 || ($category = Category::getOne($id)) === null) {
            throw new HttpException(404);
        }

        return $category;
    }

}
