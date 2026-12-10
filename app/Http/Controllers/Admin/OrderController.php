<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', '');

        if ($statusFilter !== '' && ! array_key_exists($statusFilter, config('shop.statuses'))) {
            $statusFilter = '';
        }

        $q = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->with('user')
            ->withCount('items')
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . $q . '%';
                $query->where(function ($builder) use ($like) {
                    $builder->where('order_number', 'like', $like)
                        ->orWhere('recipient_name', 'like', $like)
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('email', 'like', $like));
                });
            })
            ->latest('id')
            ->get();

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();

        $totalOrders = array_sum($statusCounts);

        return view('admin.orders.index', compact('orders', 'statusFilter', 'q', 'statusCounts', 'totalOrders'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'items.product',
            'payments' => fn ($query) => $query->latest('id'),
            'histories' => fn ($query) => $query->oldest('id'),
        ]);

        $nextStatuses = config('shop.allowed_transitions.' . $order->status, []);

        return view('admin.orders.show', compact('order', 'nextStatuses'));
    }

    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_id' => ['required', 'integer'],
            'decision' => ['required', 'in:accept,reject'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = $order->payments()->find($data['payment_id']);

        if (! $payment) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($payment->status !== 'menunggu_verifikasi' || $order->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran sudah diverifikasi atau pesanan tidak berada pada status menunggu verifikasi.');
        }

        if ($data['decision'] === 'reject' && empty($data['admin_note'])) {
            return back()->with('error', 'Catatan admin wajib diisi saat menolak pembayaran.');
        }

        DB::transaction(function () use ($order, $payment, $data) {
            if ($data['decision'] === 'accept') {
                $payment->update([
                    'status' => 'diterima',
                    'admin_note' => $data['admin_note'] ?: 'Pembayaran sesuai dan telah diterima.',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                ]);

                $order->update(['status' => 'diproses']);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'diproses',
                    'note' => 'Pembayaran diverifikasi oleh admin.'
                        . (! empty($data['admin_note']) ? ' ' . $data['admin_note'] : '')
                        . ' Pesanan mulai diproses.',
                ]);
            } else {
                $payment->update([
                    'status' => 'ditolak',
                    'admin_note' => $data['admin_note'],
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                ]);

                $order->update(['status' => 'menunggu_pembayaran']);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'menunggu_pembayaran',
                    'note' => 'Pembayaran ditolak admin: ' . $data['admin_note'] . ' Pelanggan diminta konfirmasi ulang.',
                ]);
            }
        });

        return back()->with(
            $data['decision'] === 'accept' ? 'success' : 'warning',
            $data['decision'] === 'accept'
                ? 'Pembayaran diterima. Pesanan sekarang berstatus Diproses.'
                : 'Pembayaran ditolak. Pelanggan dapat mengirim konfirmasi ulang.'
        );
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', array_keys(config('shop.statuses')))],
            'status_note' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status tujuan tidak valid.',
            'status_note.max' => 'Catatan maksimal 255 karakter.',
        ]);

        $newStatus = $data['status'];
        $allowed = config('shop.allowed_transitions.' . $order->status, []);

        if (! in_array($newStatus, $allowed, true)) {
            return back()->with('error', 'Perubahan status dari "' . status_label($order->status) . '" ke "' . status_label($newStatus) . '" tidak diizinkan.');
        }

        DB::transaction(function () use ($order, $newStatus, $data) {
            $order->update(['status' => $newStatus]);

            if ($newStatus === 'dibatalkan') {
                $this->restoreStock($order);

                $order->payments()
                    ->where('status', 'menunggu_verifikasi')
                    ->update([
                        'status' => 'ditolak',
                        'admin_note' => DB::raw("COALESCE(admin_note, 'Pesanan dibatalkan oleh admin.')"),
                        'verified_at' => DB::raw('COALESCE(verified_at, CURRENT_TIMESTAMP)'),
                    ]);
            }

            if ($newStatus === 'menunggu_pembayaran') {
                $order->payments()
                    ->where('status', 'menunggu_verifikasi')
                    ->update([
                        'status' => 'ditolak',
                        'admin_note' => DB::raw("COALESCE(admin_note, 'Dikembalikan ke pelanggan untuk konfirmasi ulang.')"),
                        'verified_at' => DB::raw('COALESCE(verified_at, CURRENT_TIMESTAMP)'),
                    ]);
            }

            if ($newStatus === 'diproses') {
                $order->payments()
                    ->where('status', 'menunggu_verifikasi')
                    ->update([
                        'status' => 'diterima',
                        'admin_note' => DB::raw("COALESCE(admin_note, 'Diverifikasi melalui perubahan status pesanan.')"),
                        'verified_at' => DB::raw('COALESCE(verified_at, CURRENT_TIMESTAMP)'),
                    ]);
            }

            $defaultNotes = [
                'diproses' => 'Pesanan mulai diproses.',
                'dikirim' => 'Pesanan dikirim kepada pelanggan.',
                'selesai' => 'Pesanan telah diterima dan selesai.',
                'dibatalkan' => 'Pesanan dibatalkan oleh admin. Stok dikembalikan.',
                'menunggu_pembayaran' => 'Pesanan dikembalikan ke status menunggu pembayaran.',
            ];

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'note' => $data['status_note'] ?: ($defaultNotes[$newStatus] ?? 'Status pesanan diperbarui.'),
            ]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi "' . status_label($newStatus) . '".');
    }

    private function restoreStock(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            if ($item->product_id) {
                Product::query()
                    ->whereKey($item->product_id)
                    ->increment('stock', $item->qty);
            }
        }
    }
}
