function renderBookingAlternatives(alternatives, hasSlots, formatTime) {
    const details = document.getElementById('slotAlternatives');
    if (!details) return;

    const list = details.querySelector('ul');
    list.replaceChildren();
    for (const [time, dentists] of Object.entries(alternatives || {})) {
        const item = document.createElement('li');
        item.textContent = formatTime(time) + ' is unavailable with your selected dentist. Available with: ' + dentists.join(', ') + '.';
        list.appendChild(item);
    }
    details.hidden = list.children.length === 0;
    details.open = !hasSlots && !details.hidden;
}
