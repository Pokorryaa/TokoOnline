<?php

return [
    'shipping_cost' => 20000,
    'free_shipping_min' => 300000,

    'statuses' => [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ],

    'steps' => [
        'menunggu_pembayaran' => 'Pembayaran',
        'menunggu_verifikasi' => 'Verifikasi',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
    ],

    'allowed_transitions' => [
        'menunggu_pembayaran' => ['dibatalkan'],
        'menunggu_verifikasi' => ['diproses', 'menunggu_pembayaran', 'dibatalkan'],
        'diproses' => ['dikirim', 'dibatalkan'],
        'dikirim' => ['selesai'],
        'selesai' => [],
        'dibatalkan' => [],
    ],

    'payment_methods' => [
        'transfer_bca' => 'Transfer Bank BCA',
        'transfer_bri' => 'Transfer Bank BRI',
        'qris' => 'QRIS',
    ],

    'payment_instructions' => [
        'transfer_bca' => [
            'title' => 'Transfer Bank BCA',
            'lines' => [
                'Nomor rekening: 1234567890',
                'Atas nama: TokoKita Official',
                'Nominal: sesuai total pesanan',
            ],
            'note' => 'Transfer tepat sesuai total agar pesanan dapat diverifikasi lebih cepat.',
        ],
        'transfer_bri' => [
            'title' => 'Transfer Bank BRI',
            'lines' => [
                'Nomor rekening: 0987654321',
                'Atas nama: TokoKita Official',
                'Nominal: sesuai total pesanan',
            ],
            'note' => 'Transfer tepat sesuai total agar pesanan dapat diverifikasi lebih cepat.',
        ],
        'qris' => [
            'title' => 'Pembayaran QRIS',
            'lines' => [
                'Scan QRIS melalui aplikasi e-wallet atau mobile banking.',
                'Nominal: sesuai total pesanan.',
                'Simpan bukti pembayaran untuk diunggah.',
            ],
            'note' => 'QRIS dapat dibayar dari GoPay, OVO, DANA, ShopeePay, dan mobile banking pendukung.',
        ],
    ],
];
