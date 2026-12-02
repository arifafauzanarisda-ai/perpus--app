
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, watch, onBeforeUnmount } from 'vue'
import axios from 'axios'

const props = defineProps({
    member: Object,
})

const form = useForm({
    _method: 'put',
    nama: props.member.nama ?? '',
    nis_nim: props.member.nis_nim ?? '',
    no_hp: props.member.no_hp ?? '',
    foto: null,
})

const pratinjau = ref(null)
const statusNis = ref('')

let timerNis = null
let permintaanNis = null

// Memilih foto baru
function pilihFoto(event) {
    const berkas = event.target.files[0]

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value)
        pratinjau.value = null
    }

    form.foto = berkas ?? null

    if (berkas) {
        pratinjau.value = URL.createObjectURL(berkas)
    }
}

// Validasi realtime NIS/NIM
async function periksaNis() {
    if (permintaanNis) {
        permintaanNis.abort()
    }

    const controller = new AbortController()
    permintaanNis = controller

    statusNis.value = 'memeriksa'

    try {
        const respons = await axios.get(route('members.cek-nis'), {
            params: {
                nis_nim: form.nis_nim.trim(),
                abaikan: props.member.id,
            },
            signal: controller.signal,
        })

        // Abaikan hasil request yang sudah tidak berlaku
        if (permintaanNis !== controller) {
            return
        }

        statusNis.value = respons.data.tersedia
            ? 'tersedia'
            : 'terpakai'

    } catch (error) {
        if (
            error.name === 'CanceledError' ||
            axios.isCancel(error)
        ) {
            return
        }

        if (permintaanNis === controller) {
            statusNis.value = 'gagal'
        }
    }
}

// Memeriksa perubahan NIS/NIM
watch(() => form.nis_nim, (nilai) => {
    clearTimeout(timerNis)

    if (permintaanNis) {
        permintaanNis.abort()
        permintaanNis = null
    }

    if (!nilai || nilai.trim() === '') {
        statusNis.value = ''
        return
    }

    // Tidak perlu memeriksa jika nilainya sama dengan data lama
    if (nilai.trim() === (props.member.nis_nim ?? '').trim()) {
        statusNis.value = ''
        return
    }

    timerNis = setTimeout(() => {
        periksaNis()
    }, 500)
})

// Membersihkan timer dan request ketika halaman ditinggalkan
onBeforeUnmount(() => {
    clearTimeout(timerNis)

    if (permintaanNis) {
        permintaanNis.abort()
    }

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value)
    }
})

// Menyimpan perubahan anggota
function submit() {
    if (statusNis.value === 'terpakai') {
        return
    }

    form.post(route('members.update', props.member.id), {
        forceFormData: true,
        onSuccess: () => {
            if (pratinjau.value) {
                URL.revokeObjectURL(pratinjau.value)
                pratinjau.value = null
            }
        },
    })
}
</script>

<template>
    <Head title="Edit Anggota" />

    <AuthenticatedLayout>
        <div class="p-4">
            <div class="mx-auto max-w-3xl rounded-lg bg-white p-6 shadow">

                <h1 class="mb-6 text-xl font-bold">
                    Edit Anggota
                </h1>

                <form @submit.prevent="submit" class="space-y-4">

                    <!-- Nama -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Nama
                        </label>

                        <input
                            v-model="form.nama"
                            type="text"
                            class="w-full rounded border p-2"
                            required
                        >

                        <div
                            v-if="form.errors.nama"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.nama }}
                        </div>
                    </div>

                    <!-- NIS/NIM -->
                    <div>
                        <label class="mb-1 block font-medium">
                            NIS/NIM
                        </label>

                        <input
                            v-model="form.nis_nim"
                            type="text"
                            class="w-full rounded border p-2"
                        >

                        <div
                            v-if="statusNis === 'memeriksa'"
                            class="mt-1 text-sm text-gray-500"
                        >
                            Memeriksa NIS/NIM...
                        </div>

                        <div
                            v-else-if="statusNis === 'tersedia'"
                            class="mt-1 text-sm text-green-700"
                        >
                            NIS/NIM ini tersedia.
                        </div>

                        <div
                            v-else-if="statusNis === 'terpakai'"
                            class="mt-1 text-sm text-red-600"
                        >
                            NIS/NIM ini sudah terdaftar. Gunakan nomor lain.
                        </div>

                        <div
                            v-else-if="statusNis === 'gagal'"
                            class="mt-1 text-sm text-yellow-700"
                        >
                            Pemeriksaan otomatis gagal. Server akan memeriksa ulang.
                        </div>

                        <div
                            v-if="form.errors.nis_nim"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.nis_nim }}
                        </div>
                    </div>

                    <!-- Nomor HP -->
                    <div>
                        <label class="mb-1 block font-medium">
                            No. HP
                        </label>

                        <input
                            v-model="form.no_hp"
                            type="text"
                            class="w-full rounded border p-2"
                        >

                        <div
                            v-if="form.errors.no_hp"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.no_hp }}
                        </div>
                    </div>

                    <!-- Foto Saat Ini -->
                    <div>
                        <label class="mb-2 block font-medium">
                            Foto Saat Ini
                        </label>

                        <img
                            v-if="props.member.foto"
                            :src="`/storage/${props.member.foto}`"
                            alt="Foto anggota saat ini"
                            class="h-32 w-32 rounded border object-cover"
                        >

                        <span v-else class="text-gray-500">
                            Belum ada foto.
                        </span>
                    </div>

                    <!-- Ganti Foto -->
                    <div>
                        <label class="mb-1 block font-medium">
                            Ganti Foto
                        </label>

                        <p class="mb-2 text-sm text-gray-500">
                            Kosongkan jika tidak ingin mengganti foto.
                        </p>

                        <input
                            type="file"
                            accept="image/png, image/jpeg"
                            @change="pilihFoto"
                            class="w-full rounded border p-2"
                        >

                        <div
                            v-if="form.errors.foto"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.foto }}
                        </div>

                        <div v-if="pratinjau" class="mt-3">
                            <p class="mb-2 text-sm font-medium">
                                Pratinjau Foto Baru:
                            </p>

                            <img
                                :src="pratinjau"
                                alt="Pratinjau foto baru"
                                class="h-32 w-32 rounded border object-cover"
                            >
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-3 pt-4">
                        <button
                            type="submit"
                            :disabled="
                                form.processing ||
                                statusNis === 'terpakai'
                            "
                            class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan Perubahan'
                            }}
                        </button>

                        <Link
                            :href="route('members.index')"
                            class="rounded bg-gray-500 px-4 py-2 text-white hover:bg-gray-600"
                        >
                            Kembali
                        </Link>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
