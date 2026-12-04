(() => {
    const control = document.querySelector('.seasons-card-image-control');
    if (!control) {
        return;
    }

    const field = control.querySelector('input');
    const preview = control.querySelector('.seasons-card-image-preview');
    const choose = control.querySelector('.seasons-card-image-select');
    const remove = control.querySelector('.seasons-card-image-remove');
    const picker = wp.media({ library: { type: 'image' }, multiple: false });

    picker.on('open', () => {
        const selection = picker.state().get('selection');
        selection.reset();
        if (Number(field.value)) {
            selection.add(wp.media.attachment(Number(field.value)));
        }
    });

    picker.on('select', () => {
        const image = picker.state().get('selection').first().toJSON();
        const thumbnail = document.createElement('img');
        thumbnail.src = image.sizes?.medium?.url || image.url;
        thumbnail.alt = '';
        thumbnail.style.maxWidth = '100%';
        thumbnail.style.height = 'auto';
        field.value = image.id;
        preview.replaceChildren(thumbnail);
        remove.hidden = false;
    });

    choose.addEventListener('click', () => picker.open());
    remove.addEventListener('click', () => {
        field.value = '0';
        preview.replaceChildren();
        remove.hidden = true;
        choose.focus();
    });
})();
