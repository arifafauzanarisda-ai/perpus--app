
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, onBeforeUnmount } from 'vue'

// Form tambah anggota
const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
})

// Pratinjau foto
const pratinjau = ref(null)

// URL pratinjau sebelumnya agar bisa dibersihkan
let urlFotoSementara = null

// Memilih foto
function pilihFoto(event) {
    const berkas = event.target.files[0]

    if (urlFotoSementara) {
        URL.revokeObjectURL(urlFotoSementara)
        urlFotoSementara = null
    }

    form.foto = berkas ?? null

    if (berkas) {
        urlFotoSementara = URL.createObjectURL(berkas)
        pratinjau.value = urlFotoSementara
    } else {
        pratinjau.value = null
    }
}

// Membersihkan URL pratinjau ketika halaman ditutup
onBeforeUnmount(() => {
    if (urlFotoSementara) {
        URL.revokeObjectURL(urlFotoSementara)
    }
})

// Menyimpan data anggota
function submit() {
    form.post(route('members.store'), {
        forceFormData: true,
        onSuccess: () => {
            form.reset()
            pratinjau.value = null
        },
    })
}
</script>

<template>
    <Head title="Tambah Anggota" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

                <!-- Judul halaman -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">
                        Tambah Anggota
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Silakan isi formulir untuk menambahkan anggota baru.
                    </p>
                </div>

                <!-- Form tambah anggota -->
                <div class="rounded-lg bg-white p-6 shadow-sm">

                    <form @submit.prevent="submit" class="space-y-5">

                        <!-- Nama -->
                        <div>
                            <label class="mb-1 block font-medium text-gray-700">
                                Nama Lengkap
                            </label>

                            <input
                                v-model="form.nama"
                                type="text"
                                placeholder="Masukkan nama lengkap"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                            />

                            <p v-if="form.errors.nama" class="mt-1 text-sm text-red-600">
                                {{ form.errors.nama }}
                            </p>
                        </div>

                        <!-- NIS/NIM -->
                        <div>
                            <label class="mb-1 block font-medium text-gray-700">
                                NIS/NIM
                            </label>

                            <input
                                v-model="form.nis_nim"
                                type="text"
                                placeholder="Masukkan NIS atau NIM"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                            />

                            <p v-if="form.errors.nis_nim" class="mt-1 text-sm text-red-600">
                                {{ form.errors.nis_nim }}
                            </p>
                        </div>

                        <!-- Nomor HP -->
                        <div>
                            <label class="mb-1 block font-medium text-gray-700">
                                Nomor HP
                            </label>

                            <input
                                v-model="form.no_hp"
                                type="text"
                                placeholder="Masukkan nomor HP"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                            />

                            <p v-if="form.errors.no_hp" class="mt-1 text-sm text-red-600">
                                {{ form.errors.no_hp }}
                            </p>
                        </div>

                        <!-- Foto -->
                        <div>
                            <label class="mb-1 block font-medium text-gray-700">
                                Foto Anggota
                            </label>

                            <input
                                type="file"
                                accept="image/png,image/jpeg"
                                @change="pilihFoto"
                                class="w-full rounded-md border border-gray-300 p-2"
                            />

                            <p class="mt-1 text-xs text-gray-500">
                                Format JPG atau PNG, maksimal 2 MB.
                            </p>

                            <p v-if="form.errors.foto" class="mt-1 text-sm text-red-600">
                                {{ form.errors.foto }}
                            </p>

                            <!-- Pratinjau foto -->
                            <div v-if="pratinjau" class="mt-4">
                                <p class="mb-2 text-sm font-medium text-gray-700">
                                    Pratinjau Foto:
                                </p>

                                <img
                                    :src="pratinjau"
                                    alt="Pratinjau foto anggota"
                                    class="h-32 w-32 rounded-lg border object-cover"
                                />
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="flex items-center justify-end gap-3 border-t pt-5">
                            <Link
                                href="/members"
                                class="rounded-md bg-gray-500 px-4 py-2 text-white hover:bg-gray-600"
                            >
                                Kembali
                            </Link>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Anggota' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
