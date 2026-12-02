
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, watch, onBeforeUnmount } from 'vue'
import axios from 'axios'

// Form tambah anggota
const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
})

// Pratinjau foto
const pratinjau = ref(null)
let urlFotoSementara = null

// Status validasi NIS/NIM
// Nilai: '', memeriksa, tersedia, terpakai, gagal
const statusNis = ref('')

// Timer debounce dan permintaan Axios
let timerNis = null
let permintaanNis = null

// Memilih foto anggota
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

// Memeriksa NIS/NIM ke server
async function periksaNis() {
    const nisYangDiperiksa = form.nis_nim.trim()

    if (!nisYangDiperiksa) {
        statusNis.value = ''
        return
    }

    // Batalkan permintaan sebelumnya
    if (permintaanNis) {
        permintaanNis.abort()
    }

    const controller = new AbortController()
    permintaanNis = controller

    statusNis.value = 'memeriksa'

    try {
        const respons = await axios.get(route('members.cek-nis'), {
            params: {
                nis_nim: nisYangDiperiksa,
            },
            signal: controller.signal,
        })

        // Abaikan respons dari permintaan yang sudah digantikan
        if (permintaanNis !== controller) {
            return
        }

        // Pastikan nilai yang diperiksa masih sama
        if (form.nis_nim.trim() !== nisYangDiperiksa) {
            return
        }

        statusNis.value = respons.data.tersedia
            ? 'tersedia'
            : 'terpakai'

    } catch (error) {
        if (
            error.code === 'ERR_CANCELED' ||
            axios.isCancel(error)
        ) {
            return
        }

        statusNis.value = 'gagal'
    }
}

// Validasi realtime ketika NIS/NIM berubah
watch(() => form.nis_nim, (nilai) => {
    clearTimeout(timerNis)

    // Batalkan permintaan sebelumnya
    if (permintaanNis) {
        permintaanNis.abort()
        permintaanNis = null
    }

    // Jika kolom kosong, hapus status
    if (!nilai || nilai.trim() === '') {
        statusNis.value = ''
        return
    }

    statusNis.value = ''

    // Tunggu 500 milidetik setelah pengguna berhenti mengetik
    timerNis = setTimeout(() => {
        periksaNis()
    }, 500)
})

// Menyimpan data anggota
function submit() {
    form.post(route('members.store'), {
        forceFormData: true,

        onSuccess: () => {
            form.reset()
            pratinjau.value = null
            statusNis.value = ''

            if (urlFotoSementara) {
                URL.revokeObjectURL(urlFotoSementara)
                urlFotoSementara = null
            }
        },
    })
}

// Membersihkan timer, permintaan, dan URL foto
onBeforeUnmount(() => {
    clearTimeout(timerNis)

    if (permintaanNis) {
        permintaanNis.abort()
    }

    if (urlFotoSementara) {
        URL.revokeObjectURL(urlFotoSementara)
    }
})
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
                    <form
                        @submit.prevent="submit"
                        class="space-y-5"
                    >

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

                            <p
                                v-if="form.errors.nama"
                                class="mt-1 text-sm text-red-600"
                            >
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

                            <!-- Status validasi realtime -->
                            <p
                                v-if="statusNis === 'memeriksa'"
                                class="mt-1 text-sm text-gray-500"
                            >
                                Memeriksa NIS/NIM...
                            </p>

                            <p
                                v-else-if="statusNis === 'tersedia'"
                                class="mt-1 text-sm text-green-700"
                            >
                                NIS/NIM ini tersedia.
                            </p>

                            <p
                                v-else-if="statusNis === 'terpakai'"
                                class="mt-1 text-sm text-red-600"
                            >
                                NIS/NIM ini sudah terdaftar. Gunakan nomor lain.
                            </p>

                            <p
                                v-else-if="statusNis === 'gagal'"
                                class="mt-1 text-sm text-yellow-700"
                            >
                                Pemeriksaan otomatis gagal. Anda tetap dapat
                                menyimpan; server akan memeriksa ulang.
                            </p>

                            <p
                                v-if="form.errors.nis_nim"
                                class="mt-1 text-sm text-red-600"
                            >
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

                            <p
                                v-if="form.errors.no_hp"
                                class="mt-1 text-sm text-red-600"
                            >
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

                            <p
                                v-if="form.errors.foto"
                                class="mt-1 text-sm text-red-600"
                            >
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
                                :disabled="form.processing || statusNis === 'terpakai'"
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
