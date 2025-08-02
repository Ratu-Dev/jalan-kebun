<template>
  <div class="w3-container">
    <h2 class="w3-center">Input & Monitoring Jalan Kebun</h2>

    <!-- FILTER -->
    <div class="w3-bar w3-margin-top">
    <select v-model="filters.kategori" class="w3-select w3-bar-item w3-border" style="width: 200px">
        <option value="">Semua Kategori</option>
        <option value="baik">Baik</option>
        <option value="rusak">Rusak</option>
    </select>

    <input v-model="filters.kecamatan" placeholder="Cari Kecamatan"
        class="w3-input w3-bar-item w3-border" style="width: 200px">
    
    <button class="w3-button w3-blue w3-bar-item" @click="exportExcel">⬇️ Unduh Excel</button>
    </div>

    <!-- FORM UPLOAD -->
    <form class="w3-card w3-padding w3-margin-top" @submit.prevent="submitData">
      <input v-model="form.nama_lokasi" class="w3-input w3-margin-bottom" placeholder="Nama Lokasi" required>
      <input v-model="form.kecamatan" class="w3-input w3-margin-bottom" placeholder="Kecamatan" required>
      <input v-model="form.latitude" type="number" class="w3-input w3-margin-bottom" placeholder="Latitude" required>
      <input v-model="form.longitude" type="number" class="w3-input w3-margin-bottom" placeholder="Longitude" required>
      <textarea v-model="form.keterangan" class="w3-input w3-margin-bottom" placeholder="Keterangan"></textarea>
      <select v-model="form.kategori" class="w3-select w3-margin-bottom" required>
        <option value="baik">Baik</option>
        <option value="rusak">Rusak</option>
      </select>
      <input type="file" @change="handleFile('gambar', $event)" class="w3-input w3-margin-bottom" accept="image/*" required>
      <input type="file" @change="handleFile('video', $event)" class="w3-input w3-margin-bottom" accept="video/*">
      <button class="w3-button w3-green">Kirim</button>
    </form>

    <!-- PETA INTERAKTIF -->
    <div id="map" class="w3-margin-top" style="height: 400px;"></div>

    <!-- TABEL DATA -->
    <table class="w3-table-all w3-margin-top">
      <tr><th>Lokasi</th><th>Gambar</th><th>Video</th><th>Kategori</th></tr>
      <tr v-for="item in filteredData" :key="item.id">
        <td>{{ item.nama_lokasi }}</td>
        <td><img :src="`/storage/${item.gambar}`" width="100" /></td>
        <td v-if="item.video">
          <video width="150" controls>
            <source :src="`/storage/${item.video}`" type="video/mp4">
          </video>
        </td>
        <td v-else>-</td>
        <td :class="item.kategori === 'rusak' ? 'w3-text-red' : 'w3-text-green'">
          {{ item.kategori }}
        </td>
      </tr>
    </table>
  </div>
    <button class="w3-button w3-blue w3-bar-item" @click="exportExcel">
        ⬇️ Unduh Excel
    </button>

</template>

<script>
export default {
  data() {
    return {
      form: {
        nama_lokasi: '',
        kecamatan: '',
        latitude: '',
        longitude: '',
        keterangan: '',
        kategori: 'baik',
        gambar: null,
        video: null,
      },
      data: [],
      map: null
    };
  },
  methods: {
    handleFile(field, e) {
      this.form[field] = e.target.files[0];
    },
    async submitData() {
      const formData = new FormData();
      for (let key in this.form) {
        formData.append(key, this.form[key]);
      }
      await fetch('/api/jalan', {
        method: 'POST',
        body: formData,
      });
      this.loadData();
    },
    async loadData() {
      const res = await fetch('/api/jalan');
      this.data = await res.json();
      this.updateMap();
    },
    updateMap() {
      if (!this.map) {
        this.map = L.map('map').setView([-2.5, 118], 5); // default view Indonesia
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors'
        }).addTo(this.map);
      }

      this.map.eachLayer(layer => {
        if (layer instanceof L.CircleMarker) this.map.removeLayer(layer);
      });

      this.data.forEach(item => {
        const iconColor = item.kategori === 'rusak' ? 'red' : 'green';
        const marker = L.circleMarker([item.latitude, item.longitude], {
          color: iconColor,
          radius: 8,
        }).bindPopup(`<b>${item.nama_lokasi}</b><br>${item.keterangan || ''}`);
        marker.addTo(this.map);
      });
      this.map.on('click', (e) => {
        this.form.latitude = e.latlng.lat.toFixed(7);
        this.form.longitude = e.latlng.lng.toFixed(7);
        alert(`Lokasi diklik: ${this.form.latitude}, ${this.form.longitude}`);
        });
    },
    exportExcel() {
        window.open('/export', '_blank');
    }
  },
  filters: {
    kategori: '',
    kecamatan: '',
   },
  computed: {
    filteredData() {
        return this.data.filter(item => {
        const matchKategori = this.filters.kategori === '' || item.kategori === this.filters.kategori;
        const matchKecamatan = item.kecamatan?.toLowerCase().includes(this.filters.kecamatan.toLowerCase());
        return matchKategori && matchKecamatan;
        });
    }
    },
  mounted() {
    this.loadData();
  }, 
  

}
</script>
