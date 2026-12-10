<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', '');

        if ($statusFilter !== '' && ! array_key_exists($statusFilter, config('shop.statuses'))) {
            $statusFilter = '';
        }

        $statusCounts = Order::query()
            ->where('user_id', auth()->id())
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();

        $totalOrders = array_sum($statusCounts);

        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->withCount('items')
            ->with(['items' => fn ($query) => $query->orderBy('id')])
            ->latest('id')
            ->get();

        return view('orders.index', compact('orders', 'statusFilter', 'statusCounts', 'totalOrders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load([
            'items.product',
            'payments' => fn ($query) => $query->latest('id'),
            'histories' => fn ($query) => $query->oldest('id'),
        ]);

        $latestPayment = $order->payments->first();
        $instructions = payment_instructions($order->payment_method);
        $steps = config('shop.steps');
        $stepKeys = array_keys($steps);
        $currentStep = array_search($order->status, $stepKeys, true);

        return view('orders.show', compact(
            'order',
            'latestPayment',
            'instructions',
            'steps',
            'stepKeys',
            'currentStep'
        ));
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'menunggu_pembayaran') {
            return back()->with('warning', 'Konfirmasi pembayaran hanya dapat dilakukan saat pesanan menunggu pembayaran.');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric'],
            'sender_name' => ['required', 'string', 'min:3', 'max:100'],
            'payment_note' => ['nullable', 'string', 'max:500'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'amount.required' => 'Nominal transfer wajib diisi.',
            'amount.numeric' => 'Nominal transfer harus berupa angka.',
            'sender_name.required' => 'Nama pengirim wajib diisi.',
            'sender_name.min' => 'Nama pengirim minimal 3 karakter.',
            'payment_note.max' => 'Catatan pembayaran maksimal 500 karakter.',
            'proof.mimes' => 'Format bukti pembayaran harus JPG, PNG, atau WEBP.',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $amount = (int) $data['amount'];

        if ($amount < $order->total) {
            return back()
                ->withErrors(['amount' => 'Nominal pembayaran minimal ' . rupiah($order->total) . '.'])
                ->withInput();
        }

        $proofPath = null;

        if ($request->file('proof') instanceof UploadedFile) {
            try {
                $proofPath = store_public_upload($request->file('proof'), 'payments', 'bukti');
            } catch (\RuntimeException $exception) {
                return back()
                    ->withErrors(['proof' => $exception->getMessage()])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($order, $data, $amount, $proofPath) {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $amount,
                'sender_name' => $data['sender_name'],
                'note' => $data['payment_note'] ?? null,
                'proof_path' => $proofPath,
                'status' => 'menunggu_verifikasi',
            ]);

            $order->update(['status' => 'menunggu_verifikasi']);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'menunggu_verifikasi',
                'note' => 'Pembayaran dikonfirmasi oleh pelanggan. Menunggu verifikasi admin.',
            ]);
        });

        return back()->with('success', 'Konfirmasi pembayaran terkirim. Admin akan segera memverifikasinya.');
    }

    public function cancel(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'menunggu_pembayaran') {
            return back()->with('warning', 'Pesanan hanya dapat dibatalkan saat masih menunggu pembayaran.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items');
            $order->update(['status' => 'dibatalkan']);

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::query()
                        ->whereKey($item->product_id)
                        ->increment('stock', $item->qty);
                }
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'dibatalkan',
                'note' => 'Pesanan dibatalkan oleh pelanggan.',
            ]);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.');
    }
}
