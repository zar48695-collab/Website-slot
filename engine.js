// Di dalam fungsi handleSpin setelah menerima data dari server:
if (data.is_freespin) {
    document.querySelector('.slot-machine').style.border = "5px solid gold";
    document.getElementById('spin-btn').innerText = "FREE";
    document.getElementById('spin-btn').style.background = "purple";
} else {
    document.querySelector('.slot-machine').style.border = "4px solid #444";
    document.getElementById('spin-btn').innerText = "SPIN";
}

if (data.message !== "") {
    alert(data.message); // Tampilkan notifikasi "SCATTER!"
}
