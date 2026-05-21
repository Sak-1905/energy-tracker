// Navbar Toggle
document.addEventListener('DOMContentLoaded', function() {
    const navbarToggle = document.getElementById('navbarToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (navbarToggle && mobileMenu) {
        navbarToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });

        // Close menu when a link is clicked
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
            });
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (mobileMenu && navbarToggle) {
            if (!mobileMenu.contains(event.target) && !navbarToggle.contains(event.target)) {
                mobileMenu.classList.remove('active');
            }
        }
    });
});
