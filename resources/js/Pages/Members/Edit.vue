
<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    member: Object,
})

const form = useForm({
    nama: props.member.nama ?? '',
    nis_nim: props.member.nis_nim ?? '',
    no_hp: props.member.no_hp ?? '',
    foto: null,
    _method: 'put',
})

const previewFoto = (event) => {
    const file = event.target.files[0]

    if (file) {
        form.foto = file
    }
}

const submit = () => {
    form.post(`/members/${props.member.id}`, {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Edit Anggota" />

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Edit Data Anggota
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Perbarui informasi anggota perpustakaan.
                </p>
            </div>

            <form @submit.prevent="submit" enctype="multipart/form-data">

                <div class="mb-4">
                    <label class="mb-2 block font-medium text-gray-700">
                        Nama Anggota
                    </label>

                    <input
                        v-model="form.nama"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2"
                        placeholder="Masukkan nama anggota"
                    />

                    <div v-if="form.errors.nama" class="mt-1 text-sm text-red-600">
                        {{ form.errors.nama }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="mb-2 block font-medium text-gray-700">
                        NIS/NIM
                    </label>

                    <input
                        v-model="form.nis_nim"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2"
                        placeholder="Masukkan NIS/NIM"
                    />

                    <div v-if="form.errors.nis_nim" class="mt-1 text-sm text-red-600">
                        {{ form.errors.nis_nim }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="mb-2 block font-medium text-gray-700">
                        Nomor HP
                    </label>

                    <input
                        v-model="form.no_hp"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2"
                        placeholder="Masukkan nomor HP"
                    />

                    <div v-if="form.errors.no_hp" class="mt-1 text-sm text-red-600">
                        {{ form.errors.no_hp }}
                    </div>
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-gray-700">
                        Foto Anggota
                    </label>

                    <div v-if="props.member.foto" class="mb-3">
                        <p class="mb-2 text-sm text-gray-600">
                            Foto saat ini:
                        </p>

                        <img
                            :src="`/storage/${props.member.foto}`"
                            alt="Foto Anggota"
                            class="h-28 w-28 rounded-lg border object-cover"
                        />
                    </div>

                    <input
                        type="file"
                        accept="image/png,image/jpeg"
                        @change="previewFoto"
                        class="w-full rounded-md border border-gray-300 p-2"
                    />

                    <p class="mt-1 text-xs text-gray-500">
                        Kosongkan jika tidak ingin mengganti foto. Format JPG,
                        JPEG, atau PNG maksimal 2 MB.
                    </p>

                    <div v-if="form.errors.foto" class="mt-1 text-sm text-red-600">
                        {{ form.errors.foto }}
                    </div>
                </div>

                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>

                    <Link
                        href="/members"
                        class="rounded-md bg-gray-500 px-5 py-2 text-white hover:bg-gray-600"
                    >
                        Kembali
                    </Link>
                </div>

            </form>
        </div>
    </div>
</template>
