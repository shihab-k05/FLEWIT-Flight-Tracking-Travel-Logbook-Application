</main>

    <!-- ═══ FOOTER ══════════════════════════════════════════════ -->
    <footer class="footer " >
        <div class="footer-inner">

            <!-- Left: Logo + Links -->
            <div class="footer-left">
                <a href="<?= base_url() ?>" class="footer-logo">
                    <img style="width: 127.97px; height: 32px;" src="<?= base_url()?>assets/icons/flewlt-footer-logo.png" alt="">
                </a>
                <div class="footer-links">
                    <a href="#" class="footer-link"><?= lang('footer_help') ?></a>
                    <a href="#" class="footer-link"><?= lang('footer_faqs') ?></a>
                    <a href="#" class="footer-link"><?= lang('footer_privacy') ?></a>
                    <a href="#" class="footer-link"><?= lang('footer_terms') ?></a>
                </div>
            </div>

            <!-- Right: Social -->
            <div class="footer-right">
                <span class="footer-social-label"><?= lang('footer_follow') ?></span>
                <a href="#" class="footer-social-btn" title="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="#" class="footer-social-btn" title="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
            </div>

        </div>
    </footer>
    <!-- ✅ PRO MODAL VIEW -->
    <?php $this->load->view('landing/pro_modal'); ?>

    <script>
        (function () {
            var getProBtn    = document.getElementById('go-pro-btn');
            var mobileProBtn = document.querySelector('.mobile-get-pro');

            // Free user — modal open karo
            if (getProBtn && !getProBtn.classList.contains('btn-already-pro')) {
                getProBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (typeof openProModal === 'function') openProModal();
                });
            }

            if (mobileProBtn && !mobileProBtn.classList.contains('mobile-already-pro')) {
                mobileProBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (typeof openProModal === 'function') openProModal();
                });
            }

            // Pro user — href se redirect hoga, kuch nahi karna
        })();
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Alert Helper -->
    <script>
        const showAlert = {
            success: function(title, message = '', redirectUrl = null) {
                Swal.fire({
                    icon: 'success', title: title, text: message,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0057F5',
                    allowOutsideClick: false,
                    didClose: () => { if (redirectUrl) window.location.href = redirectUrl; }
                });
            },
            error: function(title, message = '') {
                Swal.fire({
                    icon: 'error', title: title, text: message,
                    confirmButtonText: 'Try Again',
                    confirmButtonColor: '#F05F6E'
                });
            },
            warning: function(title, message = '') {
                Swal.fire({
                    icon: 'warning', title: title, text: message,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FFBB15'
                });
            },
            info: function(title, message = '') {
                Swal.fire({
                    icon: 'info', title: title, text: message,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0057F5'
                });
            },
            custom: function(options = {}) { Swal.fire({ ...options }); }
        };
    </script>

    <!-- Sidebar JS -->
    <script>
        (function () {
            const toggleBtn = document.getElementById('mobileMenuToggle');
            const sidebar   = document.getElementById('mobileSidebar');
            const overlay   = document.getElementById('sidebarOverlay');
            const closeBtn  = document.getElementById('sidebarClose');

            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (overlay)   overlay.addEventListener('click', closeSidebar);
            if (closeBtn)  closeBtn.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
        })();
    </script>

</body>
</html>