
<script setup>
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({
    books: Object,
    search: String
})

function hapusBuku(id) {
    if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
        router.delete(`/books/${id}`)
    }
}
</script>

<template>
    <Head title="Data Buku" />

    <div class="container p-4">
        <h1 class="text-2xl font-bold mb-4">Data Buku</h1>

        <Link
            href="/books/create"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            + Tambah Buku
        </Link>

        <form action="/books" method="GET" class="my-4 flex gap-2">
            <input
                type="text"
                name="search"
                :value="search"
                placeholder="Cari kode buku, judul, atau pengarang..."
                class="border p-2 rounded flex-1"
            />

            <button
                type="submit"
                class="bg-gray-700 text-white px-4 py-2 rounded"
            >
                Cari
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">No</th>
                        <th class="border p-2">Kode Buku</th>
                        <th class="border p-2">Judul</th>
                        <th class="border p-2">Pengarang</th>
                        <th class="border p-2">Penerbit</th>
                        <th class="border p-2">Tahun</th>
                        <th class="border p-2">Stok</th>
                        <th class="border p-2">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="(book, index) in books.data"
                        :key="book.id"
                    >
                        <td class="border p-2">
                            {{ (books.from || 1) + index }}
                        </td>
                        <td class="border p-2">{{ book.kode_buku }}</td>
                        <td class="border p-2">{{ book.judul }}</td>
                        <td class="border p-2">{{ book.pengarang }}</td>
                        <td class="border p-2">
                            {{ book.penerbit || '-' }}
                        </td>
                        <td class="border p-2">
                            {{ book.tahun || '-' }}
                        </td>
                        <td class="border p-2">{{ book.stok }}</td>
                        <td class="border p-2 whitespace-nowrap">
                            <Link
                                :href="`/books/${book.id}/edit`"
                                class="bg-yellow-500 text-white px-2 py-1 rounded"
                            >
                                Edit
                            </Link>

                            <button
                                @click="hapusBuku(book.id)"
                                class="bg-red-600 text-white px-2 py-1 rounded ml-1"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr v-if="books.data.length === 0">
                        <td
                            colspan="8"
                            class="border p-3 text-center"
                        >
                            Data buku belum tersedia.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex gap-2">
            <Link
                v-for="(link, index) in books.links"
                :key="index"
                :href="link.url || '#'"
                v-html="link.label"
                class="border px-3 py-1 rounded"
                :class="{
                    'bg-blue-600 text-white': link.active,
                    'text-gray-400 pointer-events-none': !link.url
                }"
            />
        </div>
    </div>
</template>
