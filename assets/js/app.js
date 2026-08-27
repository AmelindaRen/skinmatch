/**
 * SkinMatch - Main JavaScript
 */

// Auto-hide flash messages after 4 seconds
document.addEventListener('DOMContentLoaded', function() {
    const flashMessages = document.querySelectorAll('#flash-success, #flash-error');
    flashMessages.forEach(function(el) {
        setTimeout(function() {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 500);
        }, 4000);
    });
});

/**
 * Konfirmasi hapus data
 */
function confirmDelete(formId, itemName) {
    if (confirm('Apakah Anda yakin ingin menghapus "' + itemName + '"?\nData yang dihapus tidak dapat dikembalikan.')) {
        document.getElementById(formId).submit();
    }
}
