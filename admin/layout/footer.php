      </main>

      <footer class="bg-white border-t border-slate-200 px-6 py-4 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
        <div>© <?= date('Y') ?> <b>PT. Andrian Jaya Abadi</b>. Seluruh hak cipta dilindungi.</div>
        <div class="mt-2 sm:mt-0">Panel Kontrol Resmi • PJK3 Cilegon Banten</div>
      </footer>
    </div>
  </div>

  <script>
    // Sidebar toggle for mobile
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
      });
    }

    if (overlay) {
      overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      });
    }

    // Modal open/close helpers
    function openModal(modalId) {
      const el = document.getElementById(modalId);
      if (el) {
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeModal(modalId) {
      const el = document.getElementById(modalId);
      if (el) {
        el.classList.add('hidden');
        el.classList.remove('flex');
        document.body.style.overflow = '';
      }
    }
  </script>
</body>
</html>
