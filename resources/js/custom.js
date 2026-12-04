/*
-------------------------------------------------
        /[^\d]/g - EXPRESSÃO REGULAR REGEX
-------------------------------------------------
\d = número
^ = negação
g = substitui no texto todo

*/
let input = document.getElementById('valor');
if(input) {
    input.addEventListener('input', function() {

        // Remove letras e símbolos, mantendo apenas números (0-9)
        let inputValue = this.value.replace(/[^\d]/g, ''); 

        // Adiciona separador de milhares
        var formatterValue = (inputValue.slice(0, -2).replace(/\B(?=(\d{3})+(?!\d))/g, '.')) + '' + inputValue.slice(-2);

        // Adiciona a vírgula se houver centavos
        formatterValue = formatterValue.slice(0, -2) + ',' + formatterValue.slice(-2);

        // Atualiza o html com valor formatado
        this.value = formatterValue;
    });
}

function confirmarExclusao(event, contaId) {
    event.preventDefault();

    Swal.fire({
        title: 'Você deseja apagar?',
        text: "Essa ação não poderar ser desfeita!",
        icon: 'info',
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        cancelButtonColor: '#0d6efd',
        confirmButtonText: 'Confirmar',
        confirmButtonColor: '#dc3545',
    }).then((result) => {
        if (result.isConfirmed) {
            // Submete o formulário de exclusão
            document.getElementById(`formExcluir${contaId}`).submit();
        }
    });
}

// Quando carregar a pagina execute select2, com tema do bootstrap-5
$(function() {
    $('.select2').select2({
        theme: 'bootstrap-5'
    });
});