
const inputTugas = document.getElementById("inputTugas");
const btnTambah = document.getElementById("btnTambah");
const daftarTugas = document.getElementById("daftarTugas");

// Event listener untuk tombol Tambah
btnTambah.addEventListener("click", function() {

    const teksTugas = inputTugas.value.trim();

    // Memeriksa apakah input kosong
    if (teksTugas === "") {
        alert("Tugas tidak boleh kosong!");
        inputTugas.focus();
        return;
    }

    // Membuat elemen li baru
    const itemTugas = document.createElement("li");

    itemTugas.textContent = teksTugas;

    // Menambahkan li ke dalam ul
    daftarTugas.appendChild(itemTugas);

    // Mengosongkan input
    inputTugas.value = "";

    // Mengembalikan fokus ke input
    inputTugas.focus();
});

// Event delegation untuk menghapus tugas
daftarTugas.addEventListener("click", function(event) {

    if (event.target.tagName === "LI") {
        event.target.remove();
    }

});
