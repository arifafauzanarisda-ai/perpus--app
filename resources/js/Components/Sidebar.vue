
<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <aside class="flex min-h-screen w-64 flex-shrink-0 flex-col bg-gray-800 p-4 text-white">
        <!-- Judul Sidebar -->
        <h2 class="mb-4 text-lg font-bold">
            Perpustakaan Mini
        </h2>

        <!-- Menu Navigasi -->
        <nav class="space-y-2">
            <Link
                href="/dashboard"
                class="block hover:text-gray-300"
            >
                Dashboard
            </Link>

            <Link
                href="/"
                class="block hover:text-gray-300"
            >
                Beranda
            </Link>

            <Link
                href="/books"
                class="block hover:text-gray-300"
            >
                Data Buku
            </Link>

            <Link
                href="/members"
                class="block hover:text-gray-300"
            >
                Data Anggota
            </Link>

            <!-- Menu baru: Peminjaman -->
            <Link
                href="/loans"
                class="block hover:text-gray-300"
            >
                Peminjaman
            </Link>
        </nav>
    </aside>
</template>
