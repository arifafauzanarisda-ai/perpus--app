
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    members: Object,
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

// Data anggota yang ditampilkan
const daftarAnggota = computed(() => {
    return hasilCari.value ?? props.members.data ?? [];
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
        const respons = await axios.get(route('members.search'), {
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

// Pencarian otomatis ketika pengguna mengetik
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

// Menghapus data anggota
function hapus(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(route('members.destroy', id), {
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
        <div class="p-4">

            <!-- Judul halaman -->
            <h1 class="text-xl font-bold mb-4">
                Data Anggota
            </h1>

            <!-- Pesan sukses -->
            <div
                v-if="$page.props.flash.success"
                class="my-2 text-green-700"
            >
                {{ $page.props.flash.success }}
            </div>

            <!-- Tombol tambah dan pencarian -->
            <div class="my-3 flex flex-wrap items-center gap-3">

                <Link
                    href="/members/create"
                    class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    + Tambah Anggota
                </Link>

                <!-- Kolom pencarian -->
                <input
                    v-model="keyword"
                    type="text"
                    placeholder="Ketik nama atau NIS/NIM..."
                    class="rounded border border-gray-300 px-3 py-2"
                >

                <!-- Indikator pencarian -->
                <span
                    v-if="sedangMencari"
                    class="text-gray-500"
                >
                    Mencari...
                </span>
            </div>

            <!-- Pesan jika pencarian gagal -->
            <div
                v-if="pesanError"
                class="my-2 text-red-600"
            >
                {{ pesanError }}
            </div>

            <!-- Tabel data anggota -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-3 py-2">Foto</th>
                            <th class="border px-3 py-2">NIS/NIM</th>
                            <th class="border px-3 py-2">Nama</th>
                            <th class="border px-3 py-2">No. HP</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Menampilkan daftar anggota -->
                        <tr
                            v-for="member in daftarAnggota"
                            :key="member.id"
                            class="hover:bg-gray-50"
                        >
                            <!-- Foto anggota -->
                            <td class="border px-3 py-2 text-center">
                                <img
                                    v-if="member.foto"
                                    :src="`/storage/${member.foto}`"
                                    alt="Foto anggota"
                                    class="mx-auto h-16 w-16 rounded object-cover"
                                >

                                <span v-else>
                                    -
                                </span>
                            </td>

                            <!-- NIS/NIM -->
                            <td class="border px-3 py-2">
                                {{ member.nis_nim }}
                            </td>

                            <!-- Nama -->
                            <td class="border px-3 py-2">
                                {{ member.nama }}
                            </td>

                            <!-- Nomor HP -->
                            <td class="border px-3 py-2">
                                {{ member.no_hp }}
                            </td>

                            <!-- Tombol aksi -->
                            <td class="border px-3 py-2 text-center">
                                <div class="flex justify-center gap-2">

                                    <Link
                                        :href="`/members/${member.id}/edit`"
                                        class="rounded bg-yellow-500 px-3 py-1 text-white hover:bg-yellow-600"
                                    >
                                        Edit
                                    </Link>

                                    <button
                                        type="button"
                                        @click="hapus(member.id)"
                                        class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                    >
                                        Hapus
                                    </button>

                                </div>
                            </td>
                        </tr>

                        <!-- Pesan jika data kosong -->
                        <tr v-if="daftarAnggota.length === 0">
                            <td
                                colspan="5"
                                class="border px-3 py-4 text-center text-gray-500"
                            >
                                {{
                                    keyword.trim() !== ''
                                        ? 'Tidak ada anggota yang ditemukan.'
                                        : 'Belum ada data anggota.'
                                }}
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <!-- Pagination daftar bawaan -->
            <div
                v-if="hasilCari === null"
                class="mt-4 flex flex-wrap gap-3"
            >
                <template
                    v-for="link in members.links"
                    :key="link.label"
                >
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                    />

                    <span
                        v-else
                        v-html="link.label"
                        class="text-gray-400"
                    />
                </template>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
