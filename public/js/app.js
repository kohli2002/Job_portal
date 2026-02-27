// JobNest – Main JavaScript

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert.alert-success, .alert.alert-danger');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // Animate stat numbers on scroll
    const statVals = document.querySelectorAll('.stat-number');
    if (statVals.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateNumber(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        statVals.forEach(el => observer.observe(el));
    }
});

function animateNumber(el) {
    const text = el.textContent;
    const num = parseFloat(text.replace(/[^0-9.]/g, ''));
    const suffix = text.replace(/[0-9.,]/g, '');
    const prefix = text.startsWith('$') ? '$' : '';
    if (isNaN(num)) return;
    
    let start = 0;
    const duration = 1500;
    const step = (timestamp) => {
        if (!start) start = timestamp;
        const progress = Math.min((timestamp - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.floor(eased * num);
        el.textContent = prefix + (num >= 1000 ? (current/1000).toFixed(0) + 'K' : current) + suffix.replace(/[0-9K]/g,'');
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = text;
    };
    requestAnimationFrame(step);
}
