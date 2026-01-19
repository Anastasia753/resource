<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportRequest;
use App\Models\Client;
use App\Services\ImportService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ImportClientController extends Controller
{
    public function form()
    {
        return view('clients.import');
    }

    public function import(ImportRequest $request, ImportService $importService)
    {
        try {
            $created = $importService->import($request->file('csv_file')->getRealPath(), [
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'unique:clients,id'
                ],
                'address' => 'required|string|max:255',
                'phone' => 'required|string|max:255',
            ], fn($data) => [
                'name' => trim($data['name']),
                'email' => trim($data['email']),
                'address' => trim($data['address']),
                'phone' => trim($data['phone']),
            ], fn($data) => Client::query()->create($data));

            return redirect()->route('client.index')
                ->with('success', "Импорт завершен: $created");
        } catch (ValidationException $e) {
            $flatErrors = [];
            foreach ($e->errors()['csv_file'] as $line => $lineNumber) {
                foreach ($lineNumber as $error) {
                    $flatErrors[] = "Line $line: $error";
                }
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($flatErrors);
        }
    }
}
