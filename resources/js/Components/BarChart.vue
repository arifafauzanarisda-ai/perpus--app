
<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'

// Chart.js digunakan untuk menggambar grafik pada elemen canvas.
// chart.js/auto otomatis mendaftarkan semua jenis grafik.
import Chart from 'chart.js/auto'

// Data yang diterima dari komponen Dashboard.vue.
const props = defineProps({
    // Label sumbu X, contoh: ['Jun 2026', 'Jul 2026'].
    label: Array,

    // Jumlah peminjaman untuk setiap bulan.
    jumlah: Array,

    // Nama data yang ditampilkan pada grafik.
    judul: {
        type: String,
        default: 'Jumlah',
    },
})

// Menghubungkan variabel dengan elemen canvas.
const kanvas = ref(null)

// Menyimpan objek grafik.
let grafik = null

// Dijalankan setelah elemen canvas tampil di halaman.
onMounted(() => {
    grafik = new Chart(kanvas.value, {
        // Jenis grafik yang digunakan adalah batang.
        type: 'bar',

        data: {
            // Menyalin data label dari props.
            labels: [...props.label],

            datasets: [
                {
                    // Nama data grafik.
                    label: props.judul,

                    // Data jumlah peminjaman.
                    data: [...props.jumlah],

                    // Warna batang grafik.
                    backgroundColor: '#3b82f6',
                },
            ],
        },

        options: {
            // Ukuran grafik mengikuti wadahnya.
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                // Menyembunyikan legenda karena hanya ada satu data.
                legend: {
                    display: false,
                },
            },

            scales: {
                y: {
                    // Sumbu Y dimulai dari angka 0.
                    beginAtZero: true,

                    // Menampilkan angka bulat tanpa desimal.
                    ticks: {
                        precision: 0,
                    },
                },
            },
        },
    })
})

// Menghapus grafik sebelum komponen dilepas.
onBeforeUnmount(() => {
    if (grafik) {
        grafik.destroy()
    }
})
</script>

<template>
    <!-- Wadah grafik dengan tinggi 16rem. -->
    <div class="h-64">
        <!-- Canvas sebagai tempat menggambar grafik. -->
        <canvas ref="kanvas"></canvas>
    </div>
</template>
