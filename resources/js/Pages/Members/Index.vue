
<script setup>
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({
    members: Object,
    search: String,
})

const hapusAnggota = (id) => {
    if (confirm('Apakah kamu yakin ingin menghapus data anggota ini?')) {
        router.delete(`/members/${id}`)
    }
}
</script>

<template>
    <Head title="Data Anggota" />

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="mx-auto max-w-6xl rounded-lg bg-white p-6 shadow">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Data Anggota
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar anggota perpustakaan.
                </p>
            </div>

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <form action="/members" method="GET" class="flex gap-2">
                    <input
                        type="text"
                        name="search"
                        :value="search"
                        placeholder="Cari nama atau NIS/NIM..."
                        class="rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
                    />

                    <button
                        type="submit"
                        class="rounded-md bg-gray-700 px-4 py-2 text-white hover:bg-gray-800"
                    >
                        Cari
                    </button>
                </form>

                <Link
                    href="/members/create"
                    class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    + Tambah Anggota
                </Link>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200 text-gray-800">
                            <th class="border p-3">No</th>
                            <th class="border p-3">Foto</th>
                            <th class="border p-3">Nama</th>
                            <th class="border p-3">NIS/NIM</th>
                            <th class="border p-3">No HP</th>
                            <th class="border p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="(member, index) in members.data"
                            :key="member.id"
                            class="hover:bg-gray-50"
                        >
                            <td class="border p-3 text-center">
                                {{ (members.from || 1) + index }}
                            </td>

                            <td class="border p-3 text-center">
                                <img
                                    v-if="member.foto"
                                    :src="`/storage/${member.foto}`"
                                    alt="Foto Anggota"
                                    class="mx-auto h-14 w-14 rounded-full border object-cover"
                                />

                                <span v-else class="text-sm text-gray-400">
                                    Belum ada foto
                                </span>
                            </td>

                            <td class="border p-3">
                                {{ member.nama }}
                            </td>

                            <td class="border p-3">
                                {{ member.nis_nim || '-' }}
                            </td>

                            <td class="border p-3">
                                {{ member.no_hp || '-' }}
                            </td>

                            <td class="border p-3">
                                <div class="flex flex-wrap justify-center gap-2">
                                    <Link
                                        :href="`/members/${member.id}`"
                                        class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white hover:bg-blue-600"
                                    >
                                        Detail
                                    </Link>

                                    <Link
                                        :href="`/members/${member.id}/edit`"
                                        class="rounded-md bg-yellow-500 px-3 py-1 text-sm text-white hover:bg-yellow-600"
                                    >
                                        Edit
                                    </Link>

                                    <button
                                        type="button"
                                        @click="hapusAnggota(member.id)"
                                        class="rounded-md bg-red-600 px-3 py-1 text-sm text-white hover:bg-red-700"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="members.data.length === 0">
                            <td
                                colspan="6"
                                class="border p-4 text-center text-gray-500"
                            >
                                Data anggota belum tersedia.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                <Link
                    v-for="(link, index) in members.links"
                    :key="index"
                    :href="link.url || '#'"
                    v-html="link.label"
                    class="rounded border px-3 py-2 text-sm"
                    :class="{
                        'bg-blue-600 text-white': link.active,
                        'pointer-events-none text-gray-400': !link.url,
                    }"
                />
            </div>

        </div>
    </div>
</template>
