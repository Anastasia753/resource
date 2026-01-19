<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Attribute;
use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * @return Factory|View
     * Список товаров
     */
    public function index(): Factory|View
    {
        return view('admin.products.index', [
            'products' => Product::all()
        ]);
    }

    /**
     * @return Factory|View
     * Переадресация на страницу создания товара
     */
    public function create(): Factory|View
    {
        return view('admin.products.create');
    }

    /**
     * @param ProductRequest $request
     * @return RedirectResponse
     * Создание товара
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::query()->create($request->validated());
        $product->uploadFile($request->file('image'));
        return redirect()->route('product.index');
    }

    /**
     * @param Product $product
     * @return Factory|View
     * Переадресация на страницу редактирования товара
     */
    public function edit(Product $product): Factory|View
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * @param ProductRequest $request
     * @param Product $product
     * @return RedirectResponse
     * Редактирование товара
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        if ($request->hasFile('image')) {
            $product->uploadFile($request->file('image'));
        }

        return redirect()->route('product.index');
    }

    /**
     * @param Product $product
     * @return RedirectResponse
     * Удаление товара
     */
    public function destroy(Product $product): RedirectResponse
    {
        $isOrder = $product->orders()->exists();
        if ($isOrder === false) {
            $product->delete();
            return redirect()->route('product.index');
        }

        return redirect()
            ->back()
            ->withErrors(['message' => 'error']);
    }

    /**
     * @param Product $product
     * @return Factory|View
     * Переадресация на страницу добавления атрибутов товару
     */
    public function createAttribute(Product $product): Factory|View
    {
        $attributes = Attribute::all();
        $productAttributes = ProductAttribute::query()->where('product_id', $product->id)->get();

        return view('admin.products.attributes.attribute', compact('product', 'attributes', 'productAttributes'));
    }

    /**
     * @param Request $request
     * @param Product $product
     * @return RedirectResponse
     * Добавление атрибутов товару
     */
    public function storeAttribute(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'attributes.*.id' => 'required|exists:attributes,id',
            'attributes.*.value' => 'required|string|max:255',
        ]);

        foreach ($request->input('attributes', []) as $item) {
            if (!empty($item['value'])) {
                ProductAttribute::query()->updateOrCreate([
                    'product_id' => $product->id,
                    'attribute_id' => $item['id']
                ], ['value' => $item['value']]);
            } else {
                ProductAttribute::query()->where('product_id',  $product->id)
                    ->where('attribute_id', $item['id'])->delete();
            }
        }

        return redirect()->route('product.index')
            ->with('success', 'Доп характеристики сохранены');
    }
}
