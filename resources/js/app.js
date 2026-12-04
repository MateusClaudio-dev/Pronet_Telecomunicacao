// Arquivo bootstrap
import './bootstrap';

// PopUp Bootstrap 5 (coluna situação da tabela)
document.addEventListener('DOMContentLoaded', function () {
    // Procura por todos os elementos com data-bs-toggle="popover"
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    
    // Transforma cada um em um Popover do Bootstrap
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => {
        return new bootstrap.Popover(popoverTriggerEl, {
            trigger: 'hover', // Força o hover via JS também
            html: true         // Permite HTML dentro do conteúdo se precisar
        });
    });
});