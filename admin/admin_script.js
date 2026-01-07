const modal = document.getElementById("productModal");
const title = document.getElementById("modalTitle");
const btnSimpan = document.getElementById("btnSimpan");
const btnUpdate = document.getElementById("btnUpdate");

function openModal() {
    modal.style.display = "block";
    document.querySelector('form').reset();
    title.innerText = "Tambah Produk";
    btnSimpan.style.display = "block";
    btnUpdate.style.display = "none";
}

function closeModal() {
    modal.style.display = "none";
}

function editProduct(data) {
    modal.style.display = "block";
    title.innerText = "Edit Produk";
    
    // Isi form dengan data yang ada
    document.getElementById('prodId').value = data.id;
    document.getElementById('prodNama').value = data.nama_produk;
    document.getElementById('prodKategori').value = data.kategori;
    document.getElementById('prodHarga').value = data.harga_asli;
    document.getElementById('prodDiskon').value = data.harga_diskon;
    document.getElementById('prodDeskripsi').value = data.deskripsi;

    btnSimpan.style.display = "none";
    btnUpdate.style.display = "block";
}

window.onclick = function(event) {
    if (event.target == modal) { closeModal(); }
}