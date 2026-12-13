// Names, emails etc. are typed in by users, so escape them before putting them
// in innerHTML. Blade's {{ }} does this for us, template literals do not.
function escapeHtml(value) {
    const characters = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

    return String(value ?? '').replace(/[&<>"']/g, (character) => characters[character]);
}
