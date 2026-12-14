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
        'Admin' => [
            'items' => [
                [
                    'label' => 'Ringkasan Admin',
                    'icon' => 'cube',
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                ],
                [
                    'label' => 'Manajemen User',
                    'icon' => 'clock',
                    'route' => 'admin.users.index',
                    'active' => 'admin.users.*',
                ],
                [
                    'label' => 'Master Barang & Rak',
                    'icon' => 'shield-lock',
                    'route' => 'admin.master.index',
                    'active' => 'admin.master.*',
                ],
                [
                    'label' => 'Supplier & Customer',
                    'icon' => 'sync',
                    'route' => 'admin.partners.index',
                    'active' => 'admin.partners.*',
                ],
                [
                    'label' => 'Purchase Order ( PO )',
                    'icon' => 'pencil',
                    'route' => 'admin.purchase-orders.index',
                    'active' => 'admin.purchase-orders.*',
                ],
                [
                    'label' => 'Sales Order ( SO )',
                    'icon' => 'pencil',
                    'route' => 'admin.sales-orders.index',
                    'active' => 'admin.sales-orders.*',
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
