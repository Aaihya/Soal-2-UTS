let cart = [];

const cartList = document.getElementById('cartList');
const cartTotal = document.getElementById('cartTotal');

function parsePrice(str) {
    // Hapus "Rp" dan titik, ubah menjadi integer
    return parseInt(str.replace(/Rp\s?|[.]/g, ''));
}

const searchInput = document.getElementById('searchInput');
const cards = document.querySelectorAll('.card'); // semua card

searchInput.addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();

    cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const jenis = card.querySelector('.card-text.text-muted').textContent.toLowerCase();
        // Tampilkan jika nama game atau jenis game mengandung query
        if (title.includes(query) || jenis.includes(query)) {
            card.parentElement.style.display = ''; // tampilkan
        } else {
            card.parentElement.style.display = 'none'; // sembunyikan
        }
    });
});

function formatPrice(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

function updateCart() {
    cartList.innerHTML = '';
    let total = 0;

    cart.forEach((item, index) => {
        total += item.harga;
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.innerHTML = `
    <span>${item.nama}</span>
    <div class="item-right">
        <span class="item-price">Rp ${item.harga.toLocaleString('id-ID')}</span>
        <button class="btn btn-sm btn-danger remove-item" data-index="${index}">Hapus</button>
    </div>
`;
        cartList.appendChild(li);
    });

    cartTotal.textContent = formatPrice(total);

    // Event listener tombol hapus
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', () => {
            const idx = button.getAttribute('data-index');
            Swal.fire({
                title: 'Apakah kamu yakin akan menghapus produk ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart.splice(idx, 1);
                    updateCart();
                    Swal.fire('Terhapus!', 'Produk telah dihapus dari keranjang.', 'success');
                }
            });
        });
    });
}

// Tombol Tambah ke Keranjang
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', () => {
        const card = button.closest('.card-body');
        const nama = card.querySelector('.card-title').textContent;
        const hargaStr = card.querySelector('.card-text.text-primary').textContent;
        const harga = parsePrice(hargaStr);

        // Cek jika item sudah ada
        const exists = cart.find(item => item.nama === nama);
        if (exists) {
            Swal.fire({
                icon: 'info',
                title: 'Produk sudah ada di keranjang!',
                confirmButtonColor: '#3085d6'
            });
        } else {
            cart.push({ nama, harga });
            updateCart();
            Swal.fire({
                icon: 'success',
                title: 'Produk berhasil ditambahkan!',
                confirmButtonColor: '#3085d6'
            });
        }
    });
});

// Filter Kategori
const filterButtons = document.querySelectorAll('#categoryFilters button');
filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        const category = button.getAttribute('data-category');

        // Hapus kelas active dari semua tombol
        filterButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        // Filter card
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            const jenisText = card.querySelector('.card-text.text-muted').textContent;

            if (category === 'all' || jenisText.includes(category)) {
                card.parentElement.style.display = '';
            } else {
                card.parentElement.style.display = 'none';
            }
        });
    });
});