(function () {
    'use strict';

    var toggle = document.querySelector('.menu-toggle');
    var navigation = document.querySelector('#main-navigation');

    if (!toggle || !navigation) {
        return;
    }

    toggle.addEventListener('click', function () {
        var isOpen = navigation.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    navigation.addEventListener('click', function (event) {
        if (event.target.tagName === 'A') {
            navigation.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
})();
