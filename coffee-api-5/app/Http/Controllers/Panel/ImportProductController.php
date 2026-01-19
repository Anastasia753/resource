<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportRequest;
use App\Models\Product;
use App\Services\ImportService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ImportProductController extends Controller
{
    public function form()
    {
        return view('admin.products.import');
    }

    public function import(ImportRequest $request, ImportService $importService)
    {
        $created = $importService->import($request->file('csv_file')->getRealPath(), [
            'manufacture' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'description_all' => 'required|string',
            'price' => 'required|decimal:2|min:10',
            'name' => 'required|string|max:255',
            'units' => 'required|in:кг,гр,л,мл,шт'
        ], fn($data) => [
            'name' => trim($data['name']),
            'manufacture' => trim($data['manufacture']),
            'units' => trim($data['units']),
            'price' => (float) $data['price'],
            'description' => $data['description'],
            'description_all' => $data['description_all'],
        ], fn($data) => Product::query()->create($data));

        return redirect()->route('product.index')
            ->with('success', "Импорт завершен: $created");
    }
}
