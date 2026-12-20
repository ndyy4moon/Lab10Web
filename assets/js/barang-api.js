async function loadBarang() {
    const container = document.getElementById('daftar-barang');

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/lab10_php_oop/api/barang.php');
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((barang) => {
            const item = document.createElement('article');
            const nama = document.createElement('h3');
            const kategori = document.createElement('p');
            const harga = document.createElement('p');
            const stok = document.createElement('p');

            nama.textContent = barang.nama;
            kategori.textContent = 'Kategori: ' + barang.kategori;
            harga.textContent = 'Harga: Rp ' +
                Number(barang.harga_jual).toLocaleString('id-ID');
            stok.textContent = 'Stok: ' + barang.stok;

            item.append(nama, kategori, harga, stok);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada data barang.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}


// Mengirim data barang menggunakan POST
const formBarang = document.getElementById('form-barang');

if (formBarang) {
    formBarang.addEventListener('submit', async function(event) {
        event.preventDefault();

        const pesan = document.getElementById('pesan-api');
        const formData = new FormData(formBarang);

        const data = Object.fromEntries(formData.entries());

        data.harga_jual = Number(data.harga_jual);
        data.harga_beli = Number(data.harga_beli);
        data.stok = Number(data.stok);

        pesan.textContent = 'Menyimpan data...';

        try {
            const response = await fetch('/lab10_php_oop/api/barang.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Gagal menyimpan barang');
            }

            pesan.textContent = result.message;

            formBarang.reset();

            await loadBarang();

        } catch (error) {
            pesan.textContent = error.message;
            console.error(error);
        }
    });
}


// Memuat data saat halaman dibuka
document.addEventListener('DOMContentLoaded', loadBarang);
