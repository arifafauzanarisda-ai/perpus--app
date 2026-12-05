
<script setup>
// ref digunakan untuk membuat data reaktif.
import { ref } from 'vue'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

// Link untuk navigasi Inertia dan router untuk mengirim permintaan.
import { Link, router } from '@inertiajs/vue3'

// Data peminjaman diterima dari LoanController@index.
const props = defineProps({
    loans: Object,
})

// Menandakan proses pengembalian sedang berlangsung.
const memproses = ref(false)

// Mengubah angka menjadi format Rupiah.
function formatRupiah(angka) {
    return 'Rp' + Number(angka).toLocaleString('id-ID')
}

// Memproses pengembalian buku.
function kembalikan(loan) {
    // Meminta konfirmasi sebelum mengembalikan buku.
    if (!confirm('Proses pengembalian buku "' + (loan.book?.judul ?? '-') + '"?')) {
        return
    }

    // Mengirim permintaan PATCH ke controller.
    router.patch(route('loans.kembalikan', loan.id), {}, {
        preserveScroll: true,

        // Nonaktifkan tombol ketika proses dimulai.
        onStart: () => {
            memproses.value = true
        },

        // Aktifkan kembali tombol setelah proses selesai.
        onFinish: () => {
            memproses.value = false
        },
    })
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">
            <div class="rounded-lg bg-white p-6 shadow">
                <h1 class="mb-4 text-xl font-bold">
                    Data Peminjaman
                </h1>

                <!-- Pesan sukses -->
                <div
                    v-if="$page.props.flash?.success"
                    class="my-3 rounded bg-green-100 p-3 text-green-700"
                >
                    {{ $page.props.flash.success }}
                </div>

                <!-- Pesan error -->
                <div
                    v-if="$page.props.errors?.loan"
                    class="my-3 rounded bg-red-100 p-3 text-red-600"
                >
                    {{ $page.props.errors.loan }}
                </div>

                <!-- Tombol tambah peminjaman -->
                <div class="my-4">
                    <Link
                        :href="route('loans.create')"
                        class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >
                        + Pinjam Buku
                    </Link>
                </div>

                <!-- Tabel data peminjaman -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-3 py-2 text-left">
                                    Anggota
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Buku
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Tanggal Pinjam
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Jatuh Tempo
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Tanggal Kembali
                                </th>

                                <th class="border px-3 py-2 text-center">
                                    Status
                                </th>

                                <th class="border px-3 py-2 text-left">
                                    Denda
                                </th>

                                <th class="border px-3 py-2 text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- Menampilkan setiap data peminjaman -->
                            <tr
                                v-for="loan in props.loans.data"
                                :key="loan.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="border px-3 py-2">
                                    {{ loan.member?.nama ?? '-' }}
                                </td>

                                <td class="border px-3 py-2">
                                    {{ loan.book?.judul ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap border px-3 py-2">
                                    {{ loan.tanggal_pinjam }}
                                </td>

                                <td class="whitespace-nowrap border px-3 py-2">
                                    {{ loan.tanggal_kembali_rencana }}
                                </td>

                                <td class="whitespace-nowrap border px-3 py-2">
                                    {{ loan.tanggal_kembali || '-' }}
                                </td>

                                <!-- Status peminjaman -->
                                <td class="border px-3 py-2 text-center">
                                    <span
                                        :class="
                                            loan.status === 'dipinjam'
                                                ? 'rounded bg-yellow-100 px-2 py-1 text-yellow-700'
                                                : 'rounded bg-green-100 px-2 py-1 text-green-700'
                                        "
                                    >
                                        {{ loan.status }}
                                    </span>
                                </td>

                                <!-- Informasi denda -->
                                <td class="border px-3 py-2">
                                    <!-- Buku sudah dikembalikan -->
                                    <span
                                        v-if="loan.status === 'dikembalikan'"
                                    >
                                        {{ formatRupiah(loan.denda) }}
                                    </span>

                                    <!-- Buku masih dipinjam dan terlambat -->
                                    <span
                                        v-else-if="loan.hari_terlambat > 0"
                                        class="text-red-600"
                                    >
                                        Terlambat {{ loan.hari_terlambat }} hari
                                        ({{ formatRupiah(loan.perkiraan_denda) }})
                                    </span>

                                    <!-- Belum terlambat -->
                                    <span v-else>
                                        -
                                    </span>
                                </td>

                                <!-- Tombol pengembalian -->
                                <td class="border px-3 py-2 text-center">
                                    <button
                                        v-if="loan.status === 'dipinjam'"
                                        type="button"
                                        :disabled="memproses"
                                        class="text-blue-700 underline hover:text-blue-900 disabled:cursor-not-allowed disabled:opacity-50"
                                        @click="kembalikan(loan)"
                                    >
                                        Kembalikan
                                    </button>

                                    <span v-else class="text-gray-400">
                                        -
                                    </span>
                                </td>
                            </tr>

                            <!-- Jika belum ada data peminjaman -->
                            <tr v-if="props.loans.data.length === 0">
                                <td
                                    colspan="8"
                                    class="border px-3 py-4 text-center text-gray-500"
                                >
                                    Belum ada data peminjaman.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Navigasi halaman -->
                <div
                    v-if="props.loans.links"
                    class="mt-4 flex flex-wrap gap-2"
                >
                    <template
                        v-for="(link, index) in props.loans.links"
                        :key="index"
                    >
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            v-html="link.label"
                            class="rounded border px-3 py-2 hover:bg-gray-100"
                            :class="{
                                'bg-blue-600 text-white': link.active,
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
