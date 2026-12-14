<?php

return [
    'icon_directories' => [
        'Admin' => 'admin',
        'Staff Inbound' => 'inbound',
        'Staff Inventory Control' => 'inventory-control',
        'Staff Outbound' => 'outbound',
        'Warehouse Manager' => 'warehouse-manager',
    ],

    'roles' => [
        'Staff Inbound' => [
            'items' => [
                [
                    'label' => 'Ringkasan Inbound',
                    'icon' => 'cube',
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                ],
                [
                    'label' => 'Daftar Purchase Order',
                    'icon' => 'clock',
                    'route' => 'inbound.purchase-order',
                    'active' => 'inbound.purchase-order',
                ],
                [
                    'label' => 'Inspeksi QC & Karantin',
                    'icon' => 'shield-lock',
                    'route' => 'inbound.qc-karantina',
                    'active' => 'inbound.qc-karantina',
                ],
                [
                    'label' => 'Putaway & Simpan Rak',
                    'icon' => 'sync',
                    'route' => 'inbound.putaway',
                    'active' => 'inbound.putaway',
                ],
                [
                    'label' => 'Riwayat Mutasi Masuk',
                    'icon' => 'pencil',
                    'route' => 'inbound.riwayat-mutasi',
                    'active' => 'inbound.riwayat-mutasi',
                ],
            ],
            'footer' => [
                [
                    'label' => 'Pesan',
                    'icon' => 'message-square',
                    'badge' => 2,
                ],
                [
                    'label' => 'Notifikasi',
                    'icon' => 'bell',
                    'badge' => 2,
                ],
                [
                    'label' => 'Settings',
                    'icon' => 'settings',
                    'route' => 'profile.edit',
                    'active' => 'profile.*',
                ],
                [
                    'label' => 'Keluar',
                    'icon' => 'arrow-right-circle',
                    'route' => 'logout',
                    'method' => 'post',
                ],
            ],
        ],
    ],
];
