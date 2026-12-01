alertSuccess = document.getElementById('alertSuccess');
alertDanger = document.getElementById('alertDanger');

if (alertSuccess) {
    setTimeout(() => {
        alertSuccess.style.transition = 'opacity 0.5s ease';
        alertSuccess.style.transition = '0';
        setTimeout(() => {alertSuccess.style.display = 'none'},500)
    }, 3000)
}

if (alertDanger) {
    setTimeout(() => {
        alertDanger.style.transition = 'opacity 0.5s ease';
        alertDanger.style.transition = '0';
        setTimeout(() => {alertDanger.style.display = 'none'},500)
    }, 3000)
}