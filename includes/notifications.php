<!-- Toast Container -->
<div id="toastContainer" class="toast-container"></div>

<?php if (isset($_SESSION['flash'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof showToast === 'function') {
            showToast("<?php echo $_SESSION['flash']['message']; ?>", "<?php echo $_SESSION['flash']['type']; ?>");
        }
    });
</script>
<?php unset($_SESSION['flash']); ?>
<?php endif; ?>
