// assets/js/main.js

// ========================================
// 1. AFFICHER LES ALERTES AUTOMATIQUEMENT
// ========================================
document.addEventListener('DOMContentLoaded', function() {

    // Faire disparaître les alertes après 4 secondes
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 4000);
    });

    // ========================================
    // 2. ANIMER LES BARRES DE PROGRESSION
    // ========================================
    const progressBars = document.querySelectorAll('.progress-fill');
    progressBars.forEach(function(bar) {
        const width = bar.getAttribute('data-width');
        bar.style.width = '0%';
        setTimeout(function() {
            bar.style.width = width + '%';
        }, 300);
    });

    // ========================================
    // 3. MENU ACTIF DANS LA NAVBAR
    // ========================================
    const currentPage = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(function(link) {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });

});

// ========================================
// 4. CONFIRMER UNE SUPPRESSION
// ========================================
function confirmerSuppression(message) {
    return confirm(message || 'Voulez-vous vraiment supprimer cet élément ?');
}

// ========================================
// 5. APERCU IMAGE AVANT UPLOAD
// ========================================
function apercuImage(input, imgId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(imgId)