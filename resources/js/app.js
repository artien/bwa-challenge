// Dialog konfirmasi hapus: tombol data-open-dialog membuka <dialog> dengan id yang sama.
document.querySelectorAll('[data-open-dialog]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.openDialog).showModal();
    });
});

// Filter langsung dijalankan saat pilihan berubah.
document.querySelectorAll('[data-auto-submit] select').forEach((select) => {
    select.addEventListener('change', () => select.form.requestSubmit());
});

// Bantu admin membaca nominal panjang: 72000000 tampil sebagai Rp 72.000.000.
const rupiah = new Intl.NumberFormat('id-ID');

document.querySelectorAll('[data-rupiah]').forEach((input) => {
    const preview = document.getElementById(input.dataset.rupiah);
    const update = () => {
        const digits = input.value.replaceAll('.', '');
        preview.textContent = /^\d+$/.test(digits) ? `Terbaca Rp ${rupiah.format(digits)}` : preview.dataset.hint;
    };
    input.addEventListener('input', update);
    update();
});

// Tampilkan batas unit sesuai properti yang dipilih.
const property = document.querySelector('[data-property-select]');

if (property) {
    const hint = document.getElementById('occupied_units-hint');
    const update = () => {
        const units = property.selectedOptions[0]?.dataset.units;
        hint.textContent = units ? `Dari ${units} unit di properti ini` : 'Pilih properti untuk melihat total unit';
    };
    property.addEventListener('change', update);
    update();
}
