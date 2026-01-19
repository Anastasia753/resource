<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * @return Factory|View
     * Список пользователей
     */
    public function index(): Factory|View
    {
        return view('admin.users.index', [
            'users' => User::all()
        ]);
    }

    /**
     * @return Factory|View
     * Переадресация на страницу добавления пользователя
     */
    public function create(): Factory|View
    {
        return view('admin.users.create');
    }

    /**
     * @param UserRequest $request
     * @return RedirectResponse
     * Добавление пользователя
     */
    public function store(UserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());
        return redirect()->route('user.index');
    }

    /**
     * @param User $user
     * @return Factory|View
     * Переадресация на страницу редактирования пользователя
     */
    public function edit(User $user): Factory|View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * @param UpdateUserRequest $request
     * @param User $user
     * @return RedirectResponse
     * Редактирование пользователя
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index');
    }
}
