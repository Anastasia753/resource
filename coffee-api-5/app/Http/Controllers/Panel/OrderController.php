<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'client']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('created_from')) {
            $query->whereDate('created_at', '>=', $request->created_from);
        }

        if ($request->filled('created_to')) {
            $query->whereDate('created_at', '<=', $request->created_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        $clients = Client::all();
        $users = User::all();

        return view('orders.index', compact('orders', 'clients', 'users'));
    }

    public function create()
    {
        $clients = Client::all();
        $products = Product::all();

        return view('orders.create', compact('clients', 'products'));
    }

    public function store(OrderRequest $request)
    {
        $order = auth()->user()->orders()->create($request->validated() + [
            'order_id' => 'ORD-' . now()->format('Ymd-His'),
                'status' => 'Новый'
            ]);

        $total = 0;

        foreach ($request->items as $item) {
            $product = Product::query()->findOrFail($item['product_id']);
            $discount = $item['discount'] ?? 0;
            $amount = ($product->price - ($product->price * $discount / 100)) * $item['count'];

            $order->items()->create([
                'product_id' => $product->id,
                'count' => $item['count'],
                'discount' => $discount,
                'amount' => $amount
            ]);

            $total += $amount;
        }

        $order->update([
            'total_amount' => $total
        ]);

        return redirect()->route('order.index');
    }

    public function edit(Order $order)
    {
        return view('orders.edit', [
            'order' => $order->load('items.product'),
            'clients' => Client::all(),
            'products' => Product::all(),
            'statuses' => ['Новый','Отгрузка','Доставка','Выдан','Отменен']
        ]);
    }

    public function update(OrderRequest $request, Order $order)
    {
        $statuses = ['Новый','Отгрузка','Доставка','Выдан','Отменен'];

        if (array_search($request->status, $statuses) < array_search($order->status, $statuses)) {
            return redirect()
                ->back()
                ->with('message', 'Нельзя изменять на предыдущий статус');
        }

        $shippedAt = $order->shipped_at;
        if ($order->status === 'Новый' && $request->status !== 'Новый' && $request->status !== 'Отменен' && !$order->shipped_at) {
            $shippedAt = now();
        }

        $order->update([
            'status' => $request->status,
            'client_id' => $request->client_id,
            'shipped_at' => $shippedAt
        ]);

        if ($order->status === 'Новый') {
            $order->items()->delete();
            $total = 0;

            foreach ($request->validated('items') ?? [] as $item) {
                $product = Product::query()->findOrFail($item['product_id']);
                $amount = ($product->price - $product->price * ($item['discount'] ?? 0) / 100) * $item['count'];

                $order->items()->create([
                    ...$item,
                    'amount' => $amount
                ]);

                $total += $amount;
            }

            $order->update([
                'total_amount' => $total
            ]);
        }

        return redirect()->route('order.index');
    }

    public function destroy(Order $order)
    {
        $order->status = 'Отменен';
        $order->save();
        return redirect()->route('order.index');
    }
}
