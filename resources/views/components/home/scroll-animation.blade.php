<!-- Scroll Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealElement = (el) => {
                el.classList.add('opacity-100', 'translate-y-0');
                el.classList.remove('opacity-0', 'translate-y-4');
            };
            const formatNumber = (val) => new Intl.NumberFormat('id-ID').format(val);

            if (prefersReducedMotion) {
                document.querySelectorAll('.scroll-animate').forEach(revealElement);
                document.querySelectorAll('.stat-counter').forEach((el) => {
                    const target = parseInt(el.getAttribute('data-target'), 10) || 0;
                    el.textContent = formatNumber(target);
                });
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.target.classList.contains('scroll-animate') && entry.target.classList.contains('opacity-0')) {
                            revealElement(entry.target);
                        }

                        if (entry.target.classList.contains('stat-counter')) {
                            const target = parseInt(entry.target.getAttribute('data-target'), 10);
                            if (target > 0) {
                                const duration = 1400;
                                const start = performance.now();
                                const step = (timestamp) => {
                                    let progress = (timestamp - start) / duration;
                                    if (progress > 1) progress = 1;
                                    const easeProgress = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);

                                    const currentVal = Math.floor(easeProgress * target);
                                    entry.target.textContent = formatNumber(currentVal);

                                    if (progress < 1) {
                                        window.requestAnimationFrame(step);
                                    } else {
                                        entry.target.textContent = formatNumber(target);
                                    }
                                };
                                window.requestAnimationFrame(step);
                            } else {
                                entry.target.textContent = '0';
                            }
                        }

                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            document.querySelectorAll('.scroll-animate, .stat-counter').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
