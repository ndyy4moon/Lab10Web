const listContainer = document.getElementById('barang-list');
const paginationContainer = document.getElementById('pagination');
const searchInput = document.getElementById('search');
const statusContainer = document.getElementById('status');

let searchTimer = null;

async function loadBarang(page = 1) {
    statusContainer.textContent = 'Memuat data...';

    try {
        const keyword = searchInput.value.trim();

        const response = await fetch(
            `/lab10_php_oop/api/barang-list.php?page=${page}&keyword=${encodeURIComponent(keyword)}`
        );

        if (!response.ok) {
            throw new Error('Gagal mengambil data');
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Terjadi kesalahan');
        }

        renderBarang(result.data);
        renderPagination(result.pagination);

        statusContainer.textContent =
            `Menampilkan ${result.data.length} dari ${result.pagination.total_data} barang.`;

    } catch (error) {
        listContainer.textContent = 'Gagal memuat data barang.';
        paginationContainer.innerHTML = '';
        statusContainer.textContent = error.message;
    }
}

function renderBarang(barang) {
    listContainer.innerHTML = '';

    if (barang.length === 0) {
        listContainer.textContent = 'Barang tidak ditemukan.';
        return;
    }

    barang.forEach(item => {
        const card = document.createElement('div');

        const nama = document.createElement('h3');
        nama.textContent = item.nama;

        const kategori = document.createElement('p');
        kategori.textContent = `Kategori: ${item.kategori}`;

        const harga = document.createElement('p');
        harga.textContent = `Harga: Rp ${Number(item.harga_jual).toLocaleString('id-ID')}`;

        const stok = document.createElement('p');
        stok.textContent = `Stok: ${item.stok}`;

        card.append(nama, kategori, harga, stok);
        listContainer.appendChild(card);
    });
}

function renderPagination(pagination) {
    paginationContainer.innerHTML = '';

    if (pagination.total_pages <= 1) {
        return;
    }

    const previous = document.createElement('button');
    previous.textContent = 'Sebelumnya';
    previous.disabled = pagination.current_page <= 1;

    previous.addEventListener('click', () => {
        loadBarang(pagination.current_page - 1);
    });

    const info = document.createElement('span');
    info.textContent =
        ` Halaman ${pagination.current_page} dari ${pagination.total_pages} `;

    const next = document.createElement('button');
    next.textContent = 'Berikutnya';
    next.disabled =
        pagination.current_page >= pagination.total_pages;

    next.addEventListener('click', () => {
        loadBarang(pagination.current_page + 1);
    });

    paginationContainer.append(previous, info, next);
}

searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        loadBarang(1);
    }, 350);
});

loadBarang();
