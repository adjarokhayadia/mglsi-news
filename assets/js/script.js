// Confirmation avant toute suppression (article ou catégorie)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.confirm-delete').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const label = link.dataset.label || 'cet élément';
            if (!confirm('Supprimer ' + label + ' ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
});
