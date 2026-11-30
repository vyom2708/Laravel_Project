<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Requests\OrderUpdateRequest;
use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('customer')
            ->when($request->filled('status'),
                fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(function ($w) use ($term) {
                    $w->where('order_no', 'like', $term)
                      ->orWhereHas('customer',
                          fn ($c) => $c->where('name', 'like', $term));
                });
            })
            ->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create', [
            'customers' => Customer::orderBy('name')->get(),
            'menuItems' => MenuItem::available()->orderBy('name')->get(),
        ]);
    }

    public function store(OrderRequest $request)
    {
        $order = DB::transaction(function () use ($request) {
            $order = Order::create([
                'order_no'       => Order::nextOrderNo(),
                'customer_id'    => $request->customer_id,
                'order_date'     => now(),
                'payment_method' => $request->payment_method,
                'remarks'        => $request->remarks,
            ]);

            $total = 0;
            foreach ($request->items as $line) {
                $item = MenuItem::lockForUpdate()
                    ->findOrFail($line['menu_item_id']);

                if (! $item->is_available
                    || $item->stock_qty < $line['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Only {$item->stock_qty} unit(s) of "
                            . "{$item->name} available.",
                    ]);
                }

                $subtotal = $item->price * $line['quantity'];
                $order->items()->create([
                    'menu_item_id' => $item->id,
                    'quantity'     => $line['quantity'],
                    'unit_price'   => $item->price,
                    'subtotal'     => $subtotal,
                ]);
                $item->decrement('stock_qty', $line['quantity']);
                $total += $subtotal;
            }

            $order->update(['total_amount' => $total]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', "Order {$order->order_no} placed successfully.");
    }

    public function show(Order $order)
    {
        $order->load('customer', 'items.menuItem');

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    public function update(OrderUpdateRequest $request, Order $order)
    {
        $new = $request->status;

        if (($order->status === 'Cancelled' && $new !== 'Cancelled')
            || ($order->status === 'Completed' && $new === 'Cancelled')) {
            return back()->withInput()->withErrors([
                'status' => 'This status change is not allowed.',
            ]);
        }

        DB::transaction(function () use ($request, $order, $new) {
            if ($new === 'Cancelled' && $order->status !== 'Cancelled') {
                $this->restoreStock($order);
            }
            $order->update($request->validated());
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            if (! in_array($order->status, ['Completed', 'Cancelled'])) {
                $this->restoreStock($order);
            }
            $order->delete();   // order_items removed by cascade
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $line) {
            MenuItem::whereKey($line->menu_item_id)
                ->increment('stock_qty', $line->quantity);
        }
    }
}
