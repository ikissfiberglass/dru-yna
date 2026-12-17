const languageLinks = [...document.querySelectorAll('[data-locale-link]')];

for (const link of languageLinks) {
    link.addEventListener('click', () => {
        if (location.hash) {
            const url = new URL(link.href);
            url.searchParams.set('fragment', location.hash.slice(1));
            link.href = url.href;
        }
    });
}

for (const button of document.querySelectorAll('[data-locale]')) {
    button.setAttribute('aria-pressed', String(button.dataset.locale === document.documentElement.lang));
    button.addEventListener('click', () => {
        languageLinks.find(link => link.dataset.localeLink === button.dataset.locale)?.click();
    });
}
