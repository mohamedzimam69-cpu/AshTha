// Floating hearts animation
function createFloatingHearts() {
    const container = document.getElementById('heartsContainer');
    if (!container) return;
    
    setInterval(() => {
        const heart = document.createElement('div');
        heart.className = 'floating-heart';
        heart.innerHTML = ['💕', '❤️', '💖', '💗', '💝'][Math.floor(Math.random() * 5)];
        heart.style.left = Math.random() * 100 + '%';
        heart.style.animationDuration = (Math.random() * 3 + 3) + 's';
        container.appendChild(heart);
        
        setTimeout(() => heart.remove(), 6000);
    }, 300);
}

// Enter story button
function enterStory() {
    const music = document.getElementById('bgMusic');
    if (music) {
        music.play().catch(e => console.log('Audio play failed:', e));
    }
    window.location.href = 'story.html';
}

// Gallery modal
function openModal(element) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const caption = document.getElementById('modalCaption');
    
    modal.style.display = 'block';
    modalImg.src = element.querySelector('img').src;
    caption.innerHTML = element.querySelector('.gallery-caption').innerHTML;
}

function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// Heart explosion effect
function createHeartExplosion(element) {
    const rect = element.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    
    for (let i = 0; i < 15; i++) {
        const heart = document.createElement('div');
        heart.innerHTML = '💕';
        heart.style.position = 'fixed';
        heart.style.left = centerX + 'px';
        heart.style.top = centerY + 'px';
        heart.style.fontSize = '2rem';
        heart.style.pointerEvents = 'none';
        heart.style.zIndex = '9999';
        document.body.appendChild(heart);
        
        const angle = (Math.PI * 2 * i) / 15;
        const velocity = 100 + Math.random() * 100;
        
        const vx = Math.cos(angle) * velocity;
        const vy = Math.sin(angle) * velocity;
        
        let x = 0, y = 0, opacity = 1;
        const animate = () => {
            x += vx * 0.016;
            y += vy * 0.016;
            opacity -= 0.02;
            
            heart.style.transform = `translate(${x}px, ${y}px)`;
            heart.style.opacity = opacity;
            
            if (opacity > 0) {
                requestAnimationFrame(animate);
            } else {
                heart.remove();
            }
        };
        animate();
    }
}

// Heart rain for anniversary
function triggerHeartRain() {
    const emojis = ['❤️', '💕', '💖', '💗', '💝', '🌹', '🌺', '🌸'];
    
    for (let i = 0; i < 150; i++) {
        setTimeout(() => {
            const emoji = emojis[Math.floor(Math.random() * emojis.length)];
            const heart = document.createElement('div');
            heart.innerHTML = emoji;
            heart.style.position = 'fixed';
            heart.style.left = Math.random() * 100 + '%';
            heart.style.top = '-50px';
            heart.style.fontSize = (Math.random() * 1.5 + 1) + 'rem';
            heart.style.pointerEvents = 'none';
            heart.style.zIndex = '9999';
            heart.style.transform = `rotate(${Math.random() * 360}deg)`;
            document.body.appendChild(heart);
            
            let y = -50;
            let rotation = Math.random() * 360;
            const speed = Math.random() * 2 + 2;
            const rotationSpeed = Math.random() * 5 - 2.5;
            const sway = Math.random() * 2 - 1;
            let x = parseFloat(heart.style.left);
            
            const animate = () => {
                y += speed;
                rotation += rotationSpeed;
                x += sway * 0.5;
                heart.style.top = y + 'px';
                heart.style.left = x + '%';
                heart.style.transform = `rotate(${rotation}deg)`;
                
                if (y < window.innerHeight + 50) {
                    requestAnimationFrame(animate);
                } else {
                    heart.remove();
                }
            };
            animate();
        }, i * 30);
    }
}

// Confetti for anniversary
function createConfetti() {
    const container = document.getElementById('confettiContainer');
    if (!container) return;
    
    const emojis = ['💕', '❤️', '💖', '💗', '💝', '🌹', '🌺', '🌸', '🎉', '✨', '💐'];
    
    for (let i = 0; i < 200; i++) {
        setTimeout(() => {
            const emoji = emojis[Math.floor(Math.random() * emojis.length)];
            const confetti = document.createElement('div');
            confetti.innerHTML = emoji;
            confetti.style.position = 'absolute';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.top = '-50px';
            confetti.style.fontSize = (Math.random() * 1.5 + 1) + 'rem';
            container.appendChild(confetti);
            
            let y = -50;
            let rotation = 0;
            const speed = Math.random() * 3 + 2;
            const rotationSpeed = Math.random() * 10 - 5;
            const sway = Math.random() * 3 - 1.5;
            let x = parseFloat(confetti.style.left);
            
            const animate = () => {
                y += speed;
                rotation += rotationSpeed;
                x += sway * 0.3;
                confetti.style.top = y + 'px';
                confetti.style.left = x + '%';
                confetti.style.transform = `rotate(${rotation}deg)`;
                
                if (y < window.innerHeight + 50) {
                    requestAnimationFrame(animate);
                } else {
                    confetti.remove();
                }
            };
            animate();
        }, i * 20);
    }
}

// Cursor heart trail
document.addEventListener('mousemove', (e) => {
    if (Math.random() > 0.9) {
        const heart = document.createElement('div');
        heart.innerHTML = '💕';
        heart.style.position = 'fixed';
        heart.style.left = e.clientX + 'px';
        heart.style.top = e.clientY + 'px';
        heart.style.fontSize = '1rem';
        heart.style.pointerEvents = 'none';
        heart.style.zIndex = '9999';
        heart.style.transition = 'all 1s';
        document.body.appendChild(heart);
        
        setTimeout(() => {
            heart.style.opacity = '0';
            heart.style.transform = 'translateY(-50px)';
        }, 10);
        
        setTimeout(() => heart.remove(), 1000);
    }
});

// Initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', createFloatingHearts);
} else {
    createFloatingHearts();
}
