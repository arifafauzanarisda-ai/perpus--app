
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

// Data anggota dan buku diterima dari LoanController@create.
const props = defineProps({
    members: Array,
    books: Array,
})

// Data yang dikirim ke server.
const form = useForm({
    member_id: '',
    book_id: '',
})

// Mengirim data peminjaman ke LoanController@store.
function submit() {
    form.post(route('loans.store'))
}
</script>

<template>
    <Head title="Pinjam Buku" />

    <AuthenticatedLayout>
        <div class="p-4">
            <div class="mx-auto max-w-3xl rounded-lg bg-white p-6 shadow">
                <!-- Judul halaman -->
                <h1 class="mb-6 text-xl font-bold">
                    Pinjam Buku
                </h1>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Pilihan anggota -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Anggota
                        </label>

                        <select
                            v-model="form.member_id"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                            required
                        >
                            <option value="" disabled>
                                -- Pilih anggota --
                            </option>

                            <option
                                v-for="member in props.members"
                                :key="member.id"
                                :value="member.id"
                            >
                                {{ member.nama }} ({{ member.nis_nim }})
                            </option>
                        </select>

                        <div
                            v-if="form.errors.member_id"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.member_id }}
                        </div>
                    </div>

                    <!-- Pilihan buku -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Buku
                        </label>

                        <select
                            v-model="form.book_id"
                            class="w-full rounded border px-3 py-2 focus:border-blue-500 focus:outline-none"
                            required
                        >
                            <option value="" disabled>
                                -- Pilih buku --
                            </option>

                            <option
                                v-for="book in props.books"
                                :key="book.id"
                                :value="book.id"
                            >
                                {{ book.judul }} (Stok: {{ book.stok }})
                            </option>
                        </select>

                        <div
                            v-if="form.errors.book_id"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.book_id }}
                        </div>

                        <!-- Pemberitahuan jika stok buku kosong -->
                        <div
                            v-if="props.books.length === 0"
                            class="mt-2 rounded bg-yellow-100 p-3 text-sm text-yellow-700"
                        >
                            Belum ada buku dengan stok tersedia.
                        </div>
                    </div>

                    <!-- Informasi tanggal peminjaman -->
                    <div class="rounded bg-blue-50 p-3 text-sm text-gray-600">
                        Tanggal pinjam adalah hari ini. Jatuh tempo otomatis
                        7 hari setelah tanggal peminjaman.
                    </div>

                    <!-- Tombol aksi -->
                    <div class="flex gap-3 pt-2">
                        <button
                            type="submit"
                            :disabled="
                                form.processing ||
                                props.members.length === 0 ||
                                props.books.length === 0
                            "
                            class="rounded bg-blue-600 px-5 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan Peminjaman'
                            }}
                        </button>

                        <Link
                            :href="route('loans.index')"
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
