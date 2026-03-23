    </div><!-- /adm-content -->
  </div><!-- /adm-main -->
</div><!-- /adm-layout -->

<script>
// Sidebar overlay close on mobile
document.addEventListener('click', function(e) {
  const sidebar = document.getElementById('admSidebar');
  const toggle  = document.getElementById('admMobileToggle');
  if (sidebar && sidebar.classList.contains('open') && toggle &&
      !sidebar.contains(e.target) && !toggle.contains(e.target)) {
    sidebar.classList.remove('open');
  }
});

// Confirm delete
function confirmDelete(url, msg) {
  if (confirm(msg || 'Bu kaydı silmek istediğinize emin misiniz?')) {
    window.location.href = url;
  }
}

// Image preview
document.querySelectorAll('.adm-image-upload-box input[type="file"]').forEach(input => {
  input.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      let preview = this.closest('.adm-image-upload-box').querySelector('.adm-image-preview');
      if (!preview) {
        preview = document.createElement('img');
        preview.className = 'adm-image-preview';
        this.closest('.adm-image-upload-box').insertBefore(preview, this.closest('.adm-image-upload-box').firstChild);
      }
      preview.src = e.target.result;
    };
    reader.readAsDataURL(file);
  });
});

// Auto dismiss alerts
setTimeout(() => {
  document.querySelectorAll('.adm-alert').forEach(el => {
    el.style.transition = 'opacity 0.5s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 500);
  });
}, 5000);
</script>
</body>
</html>
