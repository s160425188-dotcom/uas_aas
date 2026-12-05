(function () {
    const box = document.getElementById('items');
    const tpl = document.getElementById('item-template');
    const add = document.getElementById('add-item');
    if (!box || !tpl || !add) return;

    let next = parseInt(box.dataset.next || '1', 10);

    add.addEventListener('click', function () {
        box.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__INDEX__', next++));
    });

    box.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item') && box.querySelectorAll('.item-row').length > 1) {
            e.target.closest('.item-row').remove();
        }
    });
})();