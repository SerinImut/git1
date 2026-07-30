<?php if (isset($_SESSION['user'])): ?>
    </main>
    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm text-slate-500">
                &copy; <?= date('Y'); ?> SIGAP - Sistem Informasi Gagas & Aspirasi Pelajar. All rights reserved.
            </p>
        </div>
    </footer>
    </div>
    </div>
<?php else: ?>
    </main>
    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm text-slate-500">
                &copy; <?= date('Y'); ?> SIGAP - Sistem Informasi Gagas & Aspirasi Pelajar. All rights reserved.
            </p>
        </div>
    </footer>
<?php endif; ?>

<!-- Native JS Logic for UI Components -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- Mobile Menu Logic ---
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuContainer = document.getElementById('mobileMenuContainer');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');
        const mobileMenuLinks = document.querySelectorAll('.mobile-menu-link');
        let isMobileMenuOpen = false;

        const toggleMobileMenu = () => {
            isMobileMenuOpen = !isMobileMenuOpen;

            if (isMobileMenuOpen) {
                // Open Menu Sequence
                if (mobileMenuToggle) mobileMenuToggle.classList.add('menu-open');
                if (mobileMenuContainer) {
                    mobileMenuContainer.classList.remove('js-hidden');
                    // Small delay to allow display block to render before applying transitions
                    setTimeout(() => {
                        mobileMenuContainer.classList.remove('opacity-0', 'scale-95');
                        mobileMenuContainer.classList.add('opacity-100', 'scale-100');
                    }, 10);
                }

                // Staggered items animation
                mobileMenuItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.classList.remove('opacity-0', 'translate-y-4');
                    }, 100 + (index * 100)); // Delay sequence matches Alpine's approach
                });

            } else {
                // Close Menu Sequence
                if (mobileMenuToggle) mobileMenuToggle.classList.remove('menu-open');

                // Hide items immediately for smoother closing effect
                mobileMenuItems.forEach(item => {
                    item.classList.add('opacity-0', 'translate-y-4');
                });

                if (mobileMenuContainer) {
                    mobileMenuContainer.classList.remove('opacity-100', 'scale-100');
                    mobileMenuContainer.classList.add('opacity-0', 'scale-95');

                    // Wait for transition to finish before hiding
                    setTimeout(() => {
                        if (!isMobileMenuOpen) mobileMenuContainer.classList.add('js-hidden');
                    }, 300); // matches duration-300
                }
            }
        };

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', toggleMobileMenu);
        }

        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', () => {
                if (isMobileMenuOpen) toggleMobileMenu();
            });
        }

        // Close menu when clicking links
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (isMobileMenuOpen) toggleMobileMenu();
            });
        });

        // --- Lightbox Logic ---
        const lightboxToggle = document.getElementById('lightboxToggle');
        const lightboxContainer = document.getElementById('lightboxContainer');
        const lightboxContent = document.getElementById('lightboxContent');
        const lightboxClose = document.getElementById('lightboxClose');
        const lightboxImage = document.getElementById('lightboxImage');
        let isLightboxOpen = false;

        const openLightbox = () => {
            if (!lightboxContainer) return;
            isLightboxOpen = true;
            lightboxContainer.classList.remove('js-hidden');

            setTimeout(() => {
                lightboxContainer.classList.remove('opacity-0');
                if (lightboxContent) {
                    lightboxContent.classList.remove('scale-95');
                    lightboxContent.classList.add('scale-100');
                }
            }, 10);
        };

        const closeLightbox = () => {
            if (!lightboxContainer) return;
            isLightboxOpen = false;
            lightboxContainer.classList.add('opacity-0');
            if (lightboxContent) {
                lightboxContent.classList.remove('scale-100');
                lightboxContent.classList.add('scale-95');
            }

            setTimeout(() => {
                if (!isLightboxOpen) lightboxContainer.classList.add('js-hidden');
            }, 300);
        };

        if (lightboxToggle) lightboxToggle.addEventListener('click', openLightbox);
        if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);

        // Close on background click
        if (lightboxContainer && lightboxImage) {
            lightboxContainer.addEventListener('click', (e) => {
                if (e.target !== lightboxImage) {
                    closeLightbox();
                }
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (isLightboxOpen) closeLightbox();
                if (isMobileMenuOpen) toggleMobileMenu();
            }
        });
    });
</script>

<!-- Scripts -->
<script>
    // Menyembunyikan flash message setelah 5 detik
    setTimeout(() => {
        const flashMessage = document.querySelector('[class*="border-l-4"]');
        if (flashMessage) {
            flashMessage.style.transition = 'opacity 0.5s ease';
            flashMessage.style.opacity = '0';
            setTimeout(() => {
                flashMessage.style.display = 'none';
            }, 500);
        }
    }, 5000);
</script>
</body>

</html>