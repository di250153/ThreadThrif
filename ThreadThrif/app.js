// 1. Fungsi untuk tunjuk Custom Pop-up Pembayaran (Sandbox)
// Fungsi untuk tunjuk Custom Pop-up Pembayaran (Sandbox) - DIKEMASKINI
function simulasiBayaran(idPakaian, namaProduk, hargaProduk) {
    const totalHarga = hargaProduk == 0 ? "PERCUMA" : "RM " + hargaProduk.toFixed(2);
    document.getElementById('modal-icon-bg').className = "w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
    document.getElementById('modal-icon').className = "fa-solid fa-circle-info";
    
    document.getElementById('modal-title').innerText = "Konfirmasi Pembayaran Sandbox";
    document.getElementById('modal-message').innerText = "Anda memilih: " + namaProduk + " (" + totalHarga + "). Meneruskan transaksi simulasi ke Sandbox Gateway?";
    
    document.getElementById('modal-cancel-btn').classList.remove('hidden');
    document.getElementById('modal-confirm-btn').className = "w-1/2 bg-emerald-600 text-white font-bold py-2 rounded-lg hover:bg-emerald-700 transition cursor-pointer";
    document.getElementById('modal-confirm-btn').innerText = "Teruskan";
    
    // Apabila klik teruskan, hantar ke fail proses-beli.php bersama ID barang
    document.getElementById('modal-confirm-btn').onclick = function() {
        window.location.href = "proses-beli.php?id=" + idPakaian;
    };
    
    bukaModal();
}

// 2. Fungsi untuk tunjuk Custom Pop-up Pengesahan Padam
function sahkanPadam(idBarang, namaBarang) {
    document.getElementById('modal-icon-bg').className = "w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
    document.getElementById('modal-icon').className = "fa-solid fa-trash-can";
    
    document.getElementById('modal-title').innerText = "Padam Iklan Jualan?";
    document.getElementById('modal-message').innerText = "Adakah anda pasti mahu memadam iklan '" + namaBarang + "'? Tindakan ini tidak boleh diundur.";
    
    document.getElementById('modal-cancel-btn').classList.remove('hidden');
    document.getElementById('modal-confirm-btn').className = "w-1/2 bg-red-600 text-white font-bold py-2 rounded-lg hover:bg-red-700 transition cursor-pointer";
    document.getElementById('modal-confirm-btn').innerText = "Ya, Padam";
    
    document.getElementById('modal-confirm-btn').onclick = function() {
        window.location.href = "remove-item.php?id=" + idBarang;
    };
    
    bukaModal();
}

// 3. Fungsi Notifikasi Selesai
function bukaNotifikasiSelesai(tajuk, mesej, jenis) {
    if(jenis === "success") {
        document.getElementById('modal-icon-bg').className = "w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl";
        document.getElementById('modal-icon').className = "fa-solid fa-circle-check";
    }
    
    document.getElementById('modal-title').innerText = tajuk;
    document.getElementById('modal-message').innerText = mesej;
    
    document.getElementById('modal-cancel-btn').classList.add('hidden');
    document.getElementById('modal-confirm-btn').className = "w-full bg-emerald-600 text-white font-bold py-2 rounded-lg hover:bg-emerald-700 transition cursor-pointer";
    document.getElementById('modal-confirm-btn').innerText = "OK";
    document.getElementById('modal-confirm-btn').onclick = function() {
        tutupModal();
    };
    
    bukaModal();
}

function bukaModal() {
    document.getElementById('custom-modal').classList.remove('hidden');
    document.getElementById('custom-modal').classList.add('flex');
}

function tutupModal() {
    document.getElementById('custom-modal').classList.add('hidden');
    document.getElementById('custom-modal').classList.remove('flex');
}

// 4. Fungsi Live Preview Gambar untuk Borang Add/Edit
function previewImage(event, previewId, promptId) {
    const input = event.target;
    const preview = document.getElementById(previewId);
    const prompt = document.getElementById(promptId);

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if(prompt) prompt.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}