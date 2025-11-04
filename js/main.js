// Smooth scrolling for all links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Add animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-up');
        }
    });
}, observerOptions);

// Observe all project cards
document.addEventListener('DOMContentLoaded', () => {
    const projectCards = document.querySelectorAll('.project-card');
    projectCards.forEach(card => {
        observer.observe(card);
    });
});

// Mobile menu toggle (we'll add this next)
document.addEventListener('DOMContentLoaded', () => {
    console.log('Theme JavaScript loaded! 🚀');
});

// Create a "Back to Top" button that appears when scrolling down
// Should be fixed at bottom-right corner with smooth scroll animation
document.addEventListener('DOMContentLoaded', () => {
    const btn = Object.assign(document.body.appendChild(document.createElement('button')), {
        textContent: '↑',
        className: 'back-to-top',
        style: `
            position: fixed; bottom: 20px; right: 20px; padding: 10px 15px;
            font-size: 16px; border: none; border-radius: 5px;
            background-color: #007BFF; color: #fff; cursor: pointer;
            display: none; z-index: 1000;
        `
    });

    window.addEventListener('scroll', () => {
        btn.style.display = window.scrollY > 300 ? 'block' : 'none';
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
