<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * @return Factory|View
     * Список клиентов
     */
    public function index(): Factory|View
    {
        return view('clients.index', [
            'clients' => Client::all()
        ]);
    }

    /**
     * @return Factory|View
     * Переадресация на страницу добавления клиента
     */
    public function create(): Factory|View
    {
        return view('clients.create');
    }

    /**
     * @param ClientRequest $request
     * @return RedirectResponse
     * Добавление клиента
     */
    public function store(ClientRequest $request): RedirectResponse
    {
        Client::query()->create($request->validated());
        return redirect()->route('client.index');
    }

    /**
     * @param Client $client
     * @return Factory|View
     * Переадресация на страницу редактирования клиента
     */
    public function edit(Client $client): Factory|View
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * @param ClientRequest $request
     * @param Client $client
     * @return RedirectResponse
     * Редактирование клиента
     */
    public function update(ClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());
        return redirect()->route('client.index');
    }

    /**
     * @param Client $client
     * @return RedirectResponse
     * Удаление клиента
     */
    public function destroy(Client $client): RedirectResponse
    {
        $isOrder = $client->orders()->exists();
        if ($isOrder === false) {
            $client->delete();
            return redirect()->route('client.index');
        }

        return redirect()
            ->back()
            ->withErrors(['message' => 'error']);
    }
}
