<?php

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    function tanggal(string|DateTimeInterface|null $datetime, bool $withTime = true): string
    {
        if (! $datetime) {
            return '-';
        }

        $date = $datetime instanceof DateTimeInterface
            ? Carbon::instance($datetime)
            : Carbon::parse($datetime);

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $result = $date->format('d').' '.$months[(int) $date->format('n')].' '.$date->format('Y');

        return $withTime ? $result.', '.$date->format('H:i') : $result;
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $result = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $result .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $result !== '' ? $result : '?';
    }
}

if (! function_exists('excerpt')) {
    function excerpt(?string $text, int $length = 95): string
    {
        $text = trim(strip_tags((string) $text));

        if ($text === '') {
            return '';
        }

        return mb_strimwidth($text, 0, $length, '…', 'UTF-8');
    }
}

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        return config('shop.statuses')[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}

if (! function_exists('status_class')) {
    function status_class(string $status): string
    {
        return [
            'menunggu_pembayaran' => 'bg-amber-100 text-amber-800',
            'menunggu_verifikasi' => 'bg-blue-100 text-blue-700',
            'diproses' => 'bg-indigo-100 text-indigo-700',
            'dikirim' => 'bg-cyan-100 text-cyan-700',
            'selesai' => 'bg-green-100 text-green-700',
            'dibatalkan' => 'bg-red-100 text-red-700',
        ][$status] ?? 'bg-slate-100 text-slate-600';
    }
}

if (! function_exists('status_dot_class')) {
    function status_dot_class(string $status): string
    {
        return [
            'menunggu_pembayaran' => 'bg-amber-500',
            'menunggu_verifikasi' => 'bg-blue-500',
            'diproses' => 'bg-indigo-500',
            'dikirim' => 'bg-cyan-500',
            'selesai' => 'bg-green-500',
            'dibatalkan' => 'bg-red-500',
        ][$status] ?? 'bg-slate-300';
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        return '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-1 text-[0.71rem] font-bold '.e(status_class($status)).'">'
            .e(status_label($status)).'</span>';
    }
}

if (! function_exists('payment_status_label')) {
    function payment_status_label(string $status): string
    {
        return [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
        ][$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}

if (! function_exists('payment_status_class')) {
    function payment_status_class(string $status): string
    {
        return [
            'menunggu_verifikasi' => 'bg-blue-100 text-blue-700',
            'diterima' => 'bg-green-100 text-green-700',
            'ditolak' => 'bg-red-100 text-red-700',
        ][$status] ?? 'bg-amber-100 text-amber-800';
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return config('shop.payment_methods')[$method] ?? ucfirst(str_replace('_', ' ', $method));
    }
}

if (! function_exists('payment_instructions')) {
    function payment_instructions(string $method): array
    {
        return config('shop.payment_instructions')[$method] ?? [
            'title' => 'Pembayaran',
            'lines' => ['Hubungi admin untuk instruksi pembayaran.'],
            'note' => '',
        ];
    }
}

if (! function_exists('unique_slug')) {
    /**
     * @param  class-string<Model>  $modelClass
     */
    function unique_slug(string $modelClass, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'item';
        $candidate = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $candidate)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }
}

if (! function_exists('generate_order_number')) {
    function generate_order_number(): string
    {
        do {
            $number = 'ORD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}

if (! function_exists('store_public_upload')) {
    function store_public_upload(UploadedFile $file, string $folder, string $prefix): string
    {
        $directory = public_path('uploads/'.trim($folder, '/'));

        if (! is_dir($directory) && ! mkdir($directory, 0777, true) && ! is_dir($directory)) {
            throw new RuntimeException('Folder unggahan tidak dapat dibuat.');
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $filename = $prefix.'-'.date('YmdHis').'-'.bin2hex(random_bytes(4)).'.'.$extension;

        $file->move($directory, $filename);

        return 'uploads/'.trim($folder, '/').'/'.$filename;
    }
}

if (! function_exists('delete_public_upload')) {
    function delete_public_upload(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        $fullPath = public_path($path);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
