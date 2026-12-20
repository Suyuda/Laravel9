// Ограничиваем количество после выбора размера. Сервер проверит его ещё раз.
const amount = document.querySelector('.purchase [name="quantity"]');
if (amount) {
    const adjust = () => {
        const selected = document.querySelector('.size input:checked');
        if (!selected) return;
        amount.max = selected.dataset.stock;
        if (Number(amount.value) > Number(amount.max)) amount.value = amount.max;
    };
    document.querySelectorAll('.size input').forEach(item => item.addEventListener('change', adjust));
    adjust();
}

// Изменённое количество ещё не вошло в серверный итог корзины.
const checkout = document.querySelector('#checkout button');
if (checkout) {
    const locked = checkout.disabled;
    const inputs = [...document.querySelectorAll('.quantity input[type=number]')];
    inputs.forEach(input => input.addEventListener('input', () => {
        const changed = inputs.some(field => field.value !== field.defaultValue);
        checkout.disabled = locked || changed;
        document.querySelector('#unsaved').hidden = !changed;
    }));
}

document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// В запрос попадают только размеры, которые входят в ряд модели.
document.querySelectorAll('.toggle').forEach(box => {
    const field = box.closest('div').querySelector('input[type=number]');
    box.addEventListener('change', () => {
        field.disabled = !box.checked;
        if (box.checked) field.select();
    });
});
document.querySelector('#replace')?.addEventListener('change', event => {
    const upload = document.querySelector('#upload');
    upload.hidden = !event.target.checked;
    upload.querySelector('input').disabled = upload.hidden;
});
