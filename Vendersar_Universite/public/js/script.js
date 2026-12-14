// script.js : petits comportements de l'interface

// 1. Menu burger (affichage mobile)
var burger = document.getElementById('burger');
var menu = document.getElementById('menu');

if (burger && menu) {
    burger.addEventListener('click', function () {
        var ouvert = menu.classList.toggle('ouvert');
        burger.setAttribute('aria-expanded', ouvert);
    });
}

// 2. Compteur de caractères du message (page contact)
var message = document.getElementById('message');
var compteur = document.getElementById('compteur');

if (message && compteur) {
    message.addEventListener('input', function () {
        compteur.textContent = message.value.length + ' caractère(s)';
    });
}
