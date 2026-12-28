<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Menampilkan daftar seluruh pesanan
    public function index(Request $request)
    {
        $search = $request->input('search');

        $allowedStatuses = [
            'dipesan',
            'diproses',
            'siap_disajikan',
            'selesai',
        ];

        $status = $request->input('status');

        if (!in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        $orders = Order::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kasir.orders.index', compact(
            'orders',
            'search',
            'status'
        ));
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        $order->load([
            'user',
            'items.menu',
            'payment'
        ]);

        return view('kasir.orders.show', compact('order'));
    }

    // Menampilkan halaman buat pesanan
    public function create()
    {
        $menus = Menu::where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('kasir.orders.create', compact('menus'));
    }

    // Menyimpan pesanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,take_away',
            'customer_name' => 'required|string|max:255',
            'table_number' => 'nullable|string|max:50|required_if:order_type,dine_in',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {

            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'customer_name' => $validated['customer_name'],
                'table_number' => $validated['order_type'] === 'dine_in'
                    ? $validated['table_number']
                    : null,
                'order_type' => $validated['order_type'],
                'user_id' => auth()->id(),
                'status' => 'dipesan',
                'total' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {

                $menu = Menu::where('is_available', true)
                    ->findOrFail($item['menu_id']);

                $subtotal = $menu->price * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ]);

                $total += $subtotal;
            }

            $order->update([
                'total' => $total,
            ]);
        });

        return redirect()
            ->route('kasir.orders.create')
            ->with('success', 'Pesanan berhasil disimpan!');
    }

    // Mengubah status pesanan menjadi selesai setelah disajikan
    public function markAsServed(Order $order)
    {
        $updated = DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pesanan hanya bisa diselesaikan jika sudah siap disajikan
            if ($lockedOrder->status !== 'siap_disajikan') {
                return false;
            }

            $lockedOrder->update([
                'status' => 'selesai',
            ]);

            return true;
        });

        if (!$updated) {
            return redirect()
                ->route('kasir.orders.show', $order->id)
                ->with('error', 'Pesanan belum siap disajikan atau sudah diselesaikan.');
        }

        return redirect()
            ->route('kasir.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dikonfirmasi telah disajikan!');
    }

    // Mengambil data notifikasi pesanan siap disajikan
    public function readyNotifications()
    {
        $orders = Order::where('status', 'siap_disajikan')
            ->latest('updated_at')
            ->take(10)
            ->get([
                'id',
                'order_number',
                'customer_name',
                'table_number',
                'order_type',
                'updated_at',
            ]);

        return response()->json([
            'count' => Order::where('status', 'siap_disajikan')->count(),
            'orders' => $orders,
        ]);
    }
}
