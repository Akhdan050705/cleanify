document.addEventListener('DOMContentLoaded', function() {
    const serviceRadios = document.querySelectorAll('input[name="layanan"]');
    const durationRadios = document.querySelectorAll('input[name="durasi"]');
    const displayTotal = document.getElementById('displayTotal');
    const inputTotal = document.getElementById('inputTotal');

    function calculateTotal() {
        let hargaLayanan = 0;
        let durasi = 0;

        // Cari layanan yang dipilih
        serviceRadios.forEach(radio => {
            if (radio.checked) {
                hargaLayanan = parseInt(radio.getAttribute('data-harga'));
            }
        });

        // Cari durasi yang dipilih
        durationRadios.forEach(radio => {
            if (radio.checked) {
                durasi = parseInt(radio.value);
            }
        });

        // Hitung Total
        const total = hargaLayanan * durasi;

        // Update Tampilan (Format Rupiah)
        displayTotal.innerText = "RP. " + total.toLocaleString('id-ID');
        
        // Update Input Hidden (untuk dikirim ke database)
        inputTotal.value = total;
    }

    // Pasang event listener agar hitung otomatis saat diklik
    serviceRadios.forEach(radio => {
        radio.addEventListener('change', calculateTotal);
    });

    durationRadios.forEach(radio => {
        radio.addEventListener('change', calculateTotal);
    });

    // Hitung pertama kali saat halaman dimuat
    calculateTotal();
});