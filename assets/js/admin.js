/* assets/js/admin.js */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Konfirmasi Hapus Produk / Order
    const deleteButtons = document.querySelectorAll('.btn-delete-confirm');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const message = btn.dataset.confirmMessage || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // 2. Real-time Image Preview saat Admin Upload Gambar
    const imageInput = document.getElementById('image-upload-input');
    const imagePreview = document.getElementById('image-preview-target');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.addEventListener('load', function() {
                    imagePreview.setAttribute('src', this.result);
                    imagePreview.style.display = 'block';
                });
                reader.readAsDataURL(file);
            } else {
                imagePreview.setAttribute('src', '');
                imagePreview.style.display = 'none';
            }
        });
    }
});
