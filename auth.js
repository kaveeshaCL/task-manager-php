document.addEventListener('DOMContentLoaded', () => {
    const card = document.querySelector('.auth-card');
    
    if (card) {
        // Subtle mouse-tracking glow effect for glassmorphism
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Update background with radial gradient at mouse position
            card.style.background = `
                radial-gradient(
                    circle 250px at ${x}px ${y}px, 
                    rgba(139, 92, 246, 0.15), 
                    rgba(255, 255, 255, 0.05)
                )
            `;
        });

        card.addEventListener('mouseleave', () => {
            // Revert to original background when mouse leaves
            card.style.background = 'rgba(255, 255, 255, 0.05)';
        });

        // Add a gentle staggered animation to inputs
        const inputs = document.querySelectorAll('.input-group');
        inputs.forEach((input, index) => {
            input.style.opacity = '0';
            input.style.transform = 'translateY(15px)';
            input.style.transition = 'all 0.4s ease-out';
            
            setTimeout(() => {
                input.style.opacity = '1';
                input.style.transform = 'translateY(0)';
            }, 300 + (index * 150)); // Stagger by 150ms after the initial card slide-up
        });
        
        // Button entrance animation
        const btn = document.querySelector('.btn');
        if (btn) {
            btn.style.opacity = '0';
            btn.style.transform = 'translateY(15px)';
            btn.style.transition = 'all 0.4s ease-out';
            
            setTimeout(() => {
                btn.style.opacity = '1';
                btn.style.transform = 'translateY(0)';
            }, 300 + (inputs.length * 150));
        }
    }
});
