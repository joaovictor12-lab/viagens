// Seleção de elementos
const menuToggle = document.getElementById('mobile-menu');
const navLinks = document.querySelector('.nav-links');

// Evento de clique para abrir/fechar menu no mobile
menuToggle.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    
    // Animação simples do ícone (opcional)
    const icon = menuToggle.querySelector('i');
    if (navLinks.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});

// Fechar menu ao clicar em um link (melhora UX no mobile)
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
    });
});

// Efeito de mudar cor do header ao rolar (Scroll)
window.addEventListener('scroll', () => {
    const header = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        header.style.padding = '10px 0';
        header.style.background = '#fff';
    } else {
        header.style.padding = '20px 0';
    }
});