// JavaScript básico para funcionalidades
document.addEventListener('DOMContentLoaded', function() {
    // Auto-ocultar alerts después de 5 segundos
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});