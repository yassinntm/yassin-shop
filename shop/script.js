
document.addEventListener('DOMContentLoaded', () => {
    const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
    const navWrapper = document.querySelector('#nav-wrapper');
    const dropdownToggles = document.querySelectorAll('.nav-wrapper .has-dropdown > a');

    // 1. Toggle mobile navigation menu
    mobileNavToggle.addEventListener('click', () => {
        const isVisible = navWrapper.getAttribute('data-visible') === 'true';
        
        if (isVisible) {
            navWrapper.setAttribute('data-visible', 'false');
            mobileNavToggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('nav-open');
        } else {
            navWrapper.setAttribute('data-visible', 'true');
            mobileNavToggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('nav-open');
        }
    });

    // 2. Handle dropdowns on mobile (on click)
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            const isMobile = getComputedStyle(mobileNavToggle).display !== 'none';
            
            if (isMobile) {
                e.preventDefault(); // Prevent link from navigating
                const parentItem = toggle.parentElement;
                parentItem.classList.toggle('is-open');
            }
        });
    });
});
