<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login_view()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        if (Auth::attempt($request->validated())) {
            return redirect()->route('profile');
        }

        return redirect()
            ->back()
            ->withInput($request->validated())
            ->withErrors(['status' => 'error']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function profile()
    {
        return view('profile.index', [
            'user' => User::query()->find(auth()->id())
        ]);
    }

    public function resetPassword(UpdatePasswordRequest $request)
    {
        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()
                ->back()
                ->with('password_error', 'Текущий пароль неверен');
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('profile')
            ->with('success', 'Пароль успешно сохранен');
    }

    public function statistic()
    {
        $ago = Carbon::now()->subDays(3);
        $orders = Order::query()
            ->where('created_at', '>=', $ago)
            ->get();

        $totalOrders = $orders->count();
        $totalAmount = $orders->sum('total_amount');

        $ordersByUser = $orders->groupBy('user_id')->map(function ($userOrder) {
            return [
                'count' => $userOrder->count(),
                'sum' => $userOrder->sum('total_amount'),
                'user' => $userOrder->first()->user
            ];
        });

        return view('orders.statistic', compact('totalOrders', 'totalAmount', 'ordersByUser'));
    }
}
