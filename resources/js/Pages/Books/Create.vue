
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

// Membuat form tambah buku
const form = useForm({
    kode_buku: '',
    judul: '',
    pengarang: '',
    penerbit: '',
    tahun: '',
    stok: 0,
})

// Fungsi menyimpan data buku
function submit() {
    form.post(route('books.store'))
}
</script>

<template>
    <Head title="Tambah Buku" />

    <AuthenticatedLayout>
        <div class="p-4">
            <div class="mx-auto max-w-3xl rounded-lg bg-white p-6 shadow">

                <!-- Judul Halaman -->
                <h1 class="mb-6 text-xl font-bold">
                    Tambah Buku
                </h1>

                <!-- Form Tambah Buku -->
                <form @submit.prevent="submit" class="space-y-4">

                    <!-- Kode Buku -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Kode Buku
                        </label>

                        <input
                            v-model="form.kode_buku"
                            type="text"
                            placeholder="Masukkan kode buku"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                            required
                        >

                        <div
                            v-if="form.errors.kode_buku"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.kode_buku }}
                        </div>
                    </div>

                    <!-- Judul -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Judul Buku
                        </label>

                        <input
                            v-model="form.judul"
                            type="text"
                            placeholder="Masukkan judul buku"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                            required
                        >

                        <div
                            v-if="form.errors.judul"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.judul }}
                        </div>
                    </div>

                    <!-- Pengarang -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Pengarang
                        </label>

                        <input
                            v-model="form.pengarang"
                            type="text"
                            placeholder="Masukkan nama pengarang"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                            required
                        >

                        <div
                            v-if="form.errors.pengarang"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.pengarang }}
                        </div>
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Penerbit
                        </label>

                        <input
                            v-model="form.penerbit"
                            type="text"
                            placeholder="Masukkan nama penerbit"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                        >

                        <div
                            v-if="form.errors.penerbit"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.penerbit }}
                        </div>
                    </div>

                    <!-- Tahun -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Tahun Terbit
                        </label>

                        <input
                            v-model="form.tahun"
                            type="number"
                            placeholder="Contoh: 2025"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                        >

                        <div
                            v-if="form.errors.tahun"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.tahun }}
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Stok Buku
                        </label>

                        <input
                            v-model.number="form.stok"
                            type="number"
                            min="0"
                            placeholder="Masukkan jumlah stok"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                            required
                        >

                        <div
                            v-if="form.errors.stok"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.stok }}
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-3 pt-4">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded bg-blue-600 px-5 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan'
                            }}
                        </button>

                        <Link
                            :href="route('books.index')"
                            class="rounded bg-gray-500 px-5 py-2 text-white hover:bg-gray-600"
                        >
                            Kembali
                        </Link>

                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
