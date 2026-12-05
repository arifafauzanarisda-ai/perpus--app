
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, computed, watch, onBeforeUnmount } from 'vue'
import axios from 'axios'

const props = defineProps({
    books: Object,
})

const keyword = ref('')
const hasilCari = ref(null)
const sedangMencari = ref(false)
const pesanError = ref('')

let timerPencarian = null
let permintaanPencarian = null

// Menampilkan daftar buku berdasarkan hasil pencarian
// atau data bawaan dari controller
const daftarBuku = computed(() => {
    return hasilCari.value === null
        ? props.books.data
        : hasilCari.value
})

// Fungsi pencarian buku menggunakan Axios
async function cariBuku() {
    if (permintaanPencarian) {
        permintaanPencarian.abort()
    }

    const controller = new AbortController()
    permintaanPencarian = controller

    sedangMencari.value = true
    pesanError.value = ''

    try {
        const respons = await axios.get(route('books.search'), {
            params: {
                q: keyword.value.trim(),
            },
            signal: controller.signal,
        })

        // Menghindari hasil pencarian lama menimpa hasil terbaru
        if (permintaanPencarian !== controller) {
            return
        }

        hasilCari.value = respons.data
    } catch (error) {
        if (
            error.name === 'CanceledError' ||
            axios.isCancel(error)
        ) {
            return
        }

        if (permintaanPencarian === controller) {
            pesanError.value = 'Terjadi kesalahan saat mencari buku.'
        }
    } finally {
        if (permintaanPencarian === controller) {
            sedangMencari.value = false
        }
    }
}

// Pencarian otomatis ketika keyword berubah
watch(keyword, (nilai) => {
    clearTimeout(timerPencarian)

    if (permintaanPencarian) {
        permintaanPencarian.abort()
        permintaanPencarian = null
    }

    if (nilai.trim() === '') {
        hasilCari.value = null
        pesanError.value = ''
        sedangMencari.value = false
        return
    }

    // Menunggu 500 milidetik setelah pengguna berhenti mengetik
    timerPencarian = setTimeout(() => {
        cariBuku()
    }, 500)
})

// Fungsi menghapus buku
function hapus(id) {
    if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
        router.delete(route('books.destroy', id), {
            onSuccess: () => {
                if (keyword.value.trim() !== '') {
                    cariBuku()
                }
            },
        })
    }
}

// Membersihkan timer dan request ketika halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timerPencarian)

    if (permintaanPencarian) {
        permintaanPencarian.abort()
    }
})
</script>

<template>
    <Head title="Data Buku" />

    <AuthenticatedLayout>
        <div class="p-4">
            <div class="rounded-lg bg-white p-6 shadow">

                <!-- Judul Halaman -->
                <h1 class="mb-4 text-xl font-bold">
                    Data Buku
                </h1>

                <!-- Flash Message -->
                <div
                    v-if="$page.props.flash?.success"
                    class="my-3 rounded bg-green-100 p-3 text-green-700"
                >
                    {{ $page.props.flash.success }}
                </div>

                <!-- Tombol Tambah dan Pencarian -->
                <div class="my-4 flex flex-wrap items-center gap-3">

                    <Link
                        :href="route('books.create')"
                        class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >
                        + Tambah Buku
                    </Link>

                    <input
                        v-model="keyword"
                        type="text"
                        placeholder="Ketik judul atau pengarang..."
                        class="w-full max-w-sm rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                    >

                    <span
                        v-if="sedangMencari"
                        class="text-sm text-gray-500"
                    >
                        Mencari...
                    </span>
                </div>

                <!-- Pesan Error -->
                <div
                    v-if="pesanError"
                    class="my-3 rounded bg-red-100 p-3 text-red-600"
                >
                    {{ pesanError }}
                </div>

                <!-- Tabel Data Buku -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-3 py-2 text-left">
                                    Kode
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Judul
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Pengarang
                                </th>

                                <th class="border px-3 py-2 text-center">
                                    Stok
                                </th>

                                <th class="border px-3 py-2 text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="book in daftarBuku"
                                :key="book.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="border px-3 py-2">
                                    {{ book.kode_buku }}
                                </td>

                                <td class="border px-3 py-2">
                                    {{ book.judul }}
                                </td>

                                <td class="border px-3 py-2">
                                    {{ book.pengarang }}
                                </td>

                                <td class="border px-3 py-2 text-center">
                                    {{ book.stok }}
                                </td>

                                <td class="border px-3 py-2 text-center">
                                    <div class="flex justify-center gap-3">

                                        <Link
                                            :href="route('books.edit', book.id)"
                                            class="text-blue-600 hover:underline"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            @click="hapus(book.id)"
                                            type="button"
                                            class="text-red-600 hover:underline"
                                        >
                                            Hapus
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            <!-- Jika Data Tidak Ditemukan -->
                            <tr v-if="daftarBuku.length === 0">
                                <td
                                    colspan="5"
                                    class="border px-3 py-4 text-center text-gray-500"
                                >
                                    Tidak ada buku yang ditemukan.
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="hasilCari === null && books.links"
                    class="mt-4 flex flex-wrap gap-2"
                >
                    <template
                        v-for="(link, index) in books.links"
                        :key="index"
                    >
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            v-html="link.label"
                            class="rounded border px-3 py-2 hover:bg-gray-100"
                            :class="{
                                'bg-blue-600 text-white': link.active
                            }"
                        />

                        <span
                            v-else
                            v-html="link.label"
                            class="rounded border px-3 py-2 text-gray-400"
                        />
                    </template>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
