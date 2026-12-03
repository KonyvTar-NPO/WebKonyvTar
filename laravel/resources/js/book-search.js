document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('input[name="q"]');
    const results = document.getElementById('results');

    if (!input || !results) return;

    let timer;
    let controller;

    input.addEventListener('input', () => {
        clearTimeout(timer);

        timer = setTimeout(async () => {
            const url = new URL(input.form.action);
            const term = input.value.trim();
            if (term !== '') url.searchParams.set('q', term);

            controller?.abort();
            controller = new AbortController();

            try {
                const res = await fetch(url, { signal: controller.signal });
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const fresh = doc.getElementById('results');

                if (fresh) {
                    results.innerHTML = fresh.innerHTML;
                    history.replaceState(null, '', url);
                }
            } catch (e) {
                if (e.name !== 'AbortError') console.error(e);
            }
        }, 300);
    });
});
