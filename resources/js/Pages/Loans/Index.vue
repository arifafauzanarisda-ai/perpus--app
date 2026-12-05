
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    loans: Object,
})
</script>

<template>
    <Head title="Data Peminjaman" />

    <AuthenticatedLayout>
        <div class="p-4">
            <div class="rounded-lg bg-white p-6 shadow">
                <!-- Judul halaman -->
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
                                <th class="border px-3 py-2 text-center">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="loan in loans.data"
                                :key="loan.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="border px-3 py-2">
                                    {{ loan.member?.nama ?? '-' }}
                                </td>

                                <td class="border px-3 py-2">
                                    {{ loan.book?.judul ?? '-' }}
                                </td>

                                <td class="border px-3 py-2">
                                    {{ loan.tanggal_pinjam }}
                                </td>

                                <td class="border px-3 py-2">
                                    {{ loan.tanggal_kembali_rencana }}
                                </td>

                                <td class="border px-3 py-2 text-center">
                                    <span
                                        :class="
                                            loan.status === 'dipinjam'
                                                ? 'rounded bg-yellow-100 px-3 py-1 text-yellow-700'
                                                : 'rounded bg-green-100 px-3 py-1 text-green-700'
                                        "
                                    >
                                        {{ loan.status }}
                                    </span>
                                </td>
                            </tr>

                            <!-- Jika belum ada data -->
                            <tr v-if="loans.data.length === 0">
                                <td
                                    colspan="5"
                                    class="border px-3 py-4 text-center text-gray-500"
                                >
                                    Belum ada data peminjaman.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Navigasi pagination -->
                <div
                    v-if="loans.links"
                    class="mt-4 flex flex-wrap gap-2"
                >
                    <template
                        v-for="(link, index) in loans.links"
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
