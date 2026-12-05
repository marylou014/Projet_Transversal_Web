document.addEventListener('click', (event) => {
    // OUVRIR : élément avec data-popup="id-de-la-popup"
    const bouton = event.target.closest('[data-popup]');
    if (bouton) {
        const popup = document.getElementById(bouton.dataset.popup);
        popup.querySelector('form')?.reset();

        // les autres data-xxx du bouton remplissent la pop-up
        for (const [cle, valeur] of Object.entries(bouton.dataset)) {
            const champ = popup.querySelector(`[name="${cle}"]`);
            const zone = popup.querySelector(`[data-zone="${cle}"]`);
            if (champ) champ.value = valeur;
            if (zone) zone.textContent = valeur;
        }

        popup.showModal();
    }

    // FERMER : élément avec data-fermer
    if (event.target.closest('[data-fermer]')) {
        event.target.closest('dialog').close();
    }
});