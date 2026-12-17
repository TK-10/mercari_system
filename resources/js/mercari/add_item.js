window.addEventListener('load', function () {
    const rdt = window.addItemRedirect || null;
    if (rdt !== null) {
        if (typeof $ !== 'undefined' && $('#exampleModal').length) {
            $('#exampleModal').modal('show');
        }
    }
});
