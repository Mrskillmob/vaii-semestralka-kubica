<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CatalogController extends BaseController
{
    public function index(Request $request): Response
    {
        $products = Product::getAll(orderBy: '`id` DESC');
        $categories = Category::getAll();

        return $this->html([
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
