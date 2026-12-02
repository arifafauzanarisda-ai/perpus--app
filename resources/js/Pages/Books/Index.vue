
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

// Data dari BookController
const props = defineProps({
    books: Object,
    search: String,
});

// Kata kunci pencarian
const keyword = ref(props.search ?? '');

// Data hasil pencarian
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');

// Timer debounce dan pembatalan request
let timer = null;
let permintaan = null;

// Data buku yang ditampilkan
const daftarBuku = computed(() => {
    return hasilCari.value ?? props.books.data ?? [];
});

// Mengambil hasil pencarian dari server
async function ambilHasil() {
    // Batalkan permintaan sebelumnya
    if (permintaan) {
        permintaan.abort();
    }

    const controller = new AbortController();
    permintaan = controller;

    sedangMencari.value = true;
    pesanError.value = '';

    try {
        const respons = await axios.get(route('books.search'), {
            params: {
                q: keyword.value.trim(),
            },
            signal: controller.signal,
        });

        hasilCari.value = respons.data;
    } catch (error) {
        // Abaikan permintaan yang sengaja dibatalkan
        if (
            error.code === 'ERR_CANCELED' ||
            axios.isCancel(error)
        ) {
            return;
        }

        pesanError.value =
            'Pencarian gagal. Muat ulang halaman, lalu coba lagi.';
    } finally {
        // Jangan mengubah status request terbaru
        if (permintaan === controller) {
            sedangMencari.value = false;
            permintaan = null;
        }
    }
}

// Pencarian otomatis setiap kali pengguna mengetik
watch(keyword, (nilai) => {
    clearTimeout(timer);

    // Jika kotak pencarian dikosongkan
    if (nilai.trim() === '') {
        if (permintaan) {
            permintaan.abort();
            permintaan = null;
        }

        hasilCari.value = null;
        sedangMencari.value = false;
        pesanError.value = '';

        return;
    }

    // Debounce selama 300 milidetik
    timer = setTimeout(() => {
        ambilHasil();
    }, 300);
});

// Menghapus data buku
function hapus(id) {
    if (confirm('Yakin ingin menghapus buku ini?')) {
        router.delete(route('books.destroy', id), {
            onSuccess: () => {
                if (keyword.value.trim() !== '') {
                    ambilHasil();
                }
            },
        });
    }
}

// Membersihkan timer dan request saat halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timer);

    if (permintaan) {
        permintaan.abort();
    }
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-6">
            <!-- Judul halaman -->
            <h1 class="text-2xl font-bold mb-4">
                Data Buku
            </h1>

            <!-- Pesan sukses -->
            <div
                v-if="$page.props.flash.success"
                class="mb-4 rounded bg-green-100 p-3 text-green-700"
            >
                {{ $page.props.flash.success }}
            </div>

            <!-- Tombol tambah buku -->
            <div class="mb-4">
                <Link
                    href="/books/create"
                    class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    + Tambah Buku
                </Link>
            </div>

            <!-- Kolom pencarian -->
            <div class="mb-4">
                <input
                    v-model="keyword"
                    type="text"
                    placeholder="Ketik judul atau pengarang..."
                    class="w-full rounded border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none"
                >

                <span
                    v-if="sedangMencari"
                    class="mt-2 block text-sm text-gray-500"
                >
                    Mencari...
                </span>

                <p
                    v-if="pesanError"
                    class="mt-2 text-sm text-red-600"
                >
                    {{ pesanError }}
                </p>
            </div>

            <!-- Tabel data buku -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-3 text-left">Kode</th>
                            <th class="border p-3 text-left">Judul</th>
                            <th class="border p-3 text-left">Pengarang</th>
                            <th class="border p-3 text-center">Stok</th>
                            <th class="border p-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="book in daftarBuku"
                            :key="book.id"
                            class="hover:bg-gray-50"
                        >
                            <td class="border p-3">
                                {{ book.kode_buku }}
                            </td>

                            <td class="border p-3">
                                {{ book.judul }}
                            </td>

                            <td class="border p-3">
                                {{ book.pengarang }}
                            </td>

                            <td class="border p-3 text-center">
                                {{ book.stok }}
                            </td>

                            <td class="border p-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <Link
                                        :href="`/books/${book.id}/edit`"
                                        class="rounded bg-yellow-500 px-3 py-1 text-white hover:bg-yellow-600"
                                    >
                                        Edit
                                    </Link>

                                    <button
                                        @click="hapus(book.id)"
                                        type="button"
                                        class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Jika data tidak ditemukan -->
                        <tr v-if="daftarBuku.length === 0">
                            <td
                                colspan="5"
                                class="border p-4 text-center text-gray-500"
                            >
                                Tidak ada buku yang ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
