<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Auth\UserIdentity;
use App\Auth\Csrf;

/**
 * CRUD produktov pomocou Vaííčko ORM.
 */
class ProductController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        $identity = $this->user->getIdentity();

        return $this->user->isLoggedIn()
            && $identity instanceof \App\Auth\UserIdentity
            && $identity->isAdmin();
    }

    // Zobrazenie všetkých produktov
    public function index(Request $request): Response
    {
        return $this->html([
            'products' => Product::getAll(orderBy: '`id` DESC'),
            'categories' => Category::getAll()
        ]);
    }

    // Formulár na pridanie produktu
    public function add(Request $request): Response
    {
        return $this->html([
            'product' => new Product(),
            'categories' => Category::getAll(),
            'errors' => []
        ], 'form');
    }

    // Formulár na úpravu produktu
    public function edit(Request $request): Response
    {
        $product = $this->getProductOr404(
            (int)$request->value('id')
        );

        return $this->html([
            'product' => $product,
            'categories' => Category::getAll(),
            'errors' => []
        ], 'form');
    }

    // Uloženie nového alebo upraveného produktu
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        Csrf::validate($request);
        $id = (int)$request->post('id');

        $product = $id > 0
            ? $this->getProductOr404($id)
            : new Product();

        $name = trim((string)$request->post('name'));
        $description = trim((string)$request->post('description'));
        $priceInput = trim((string)$request->post('price'));
        $stockInput = trim((string)$request->post('stock'));
        $categoryInput = trim((string)$request->post('category_id'));

        $errors = [];

        // Validácia názvu a popisu
        if ($name === '') {
            $errors[] = 'Názov produktu je povinný.';
        }

        if (mb_strlen($name) > 255) {
            $errors[] = 'Názov môže mať najviac 255 znakov.';
        }

        if ($description === '') {
            $errors[] = 'Popis produktu je povinný.';
        }

        // Validácia ceny
        if (
            $priceInput === '' ||
            !is_numeric($priceInput) ||
            (float)$priceInput < 0 ||
            !is_finite((float)$priceInput) ||
            (float)$priceInput > 99999999.99
        ) {
            $errors[] = 'Zadajte platnú nezápornú cenu.';
        }

        // Validácia skladového množstva
        $stock = filter_var(
            $stockInput,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        if ($stock === false) {
            $errors[] = 'Skladové množstvo musí byť nezáporné celé číslo.';
        }

        // Overenie existencie kategórie
        $categoryId = filter_var(
            $categoryInput,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (
            $categoryId === false ||
            Category::getOne($categoryId) === null
        ) {
            $errors[] = 'Vyberte platnú kategóriu.';
        }

        $product->setName($name);
        $product->setDescription($description);

        if (is_numeric($priceInput) && is_finite((float)$priceInput)) {
            $product->setPrice((float)$priceInput);
        }

        if ($stock !== false) {
            $product->setStock($stock);
        }

        if ($categoryId !== false) {
            $product->setCategoryId($categoryId);
        }

        // Pri chybe znovu zobrazíme formulár
        if ($errors !== []) {
            return $this->html([
                'product' => $product,
                'categories' => Category::getAll(),
                'errors' => $errors
            ], 'form');
        }

        // ORM vykoná INSERT alebo UPDATE
        $product->save();

        return $this->redirect(
            $this->url('product.index')
        );
    }

    // Odstránenie produktu
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        Csrf::validate($request);
        $product = $this->getProductOr404(
            (int)$request->post('id')
        );

        $product->delete();

        return $this->redirect(
            $this->url('product.index')
        );
    }

    // Vyhľadanie produktu podľa ID
    private function getProductOr404(int $id): Product
    {
        if (
            $id <= 0 ||
            ($product = Product::getOne($id)) === null
        ) {
            throw new HttpException(404);
        }

        return $product;
    }
}
