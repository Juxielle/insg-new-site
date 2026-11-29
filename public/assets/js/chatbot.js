(() => {
    const root = document.getElementById('insg-chat');
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!root || !token) return;

    const panel = root.querySelector('.insg-chat__panel');
    const launcher = root.querySelector('.insg-chat__launcher');
    const close = root.querySelector('.insg-chat__close');
    const log = root.querySelector('.insg-chat__messages');
    const form = root.querySelector('.insg-chat__form');
    const input = form.querySelector('input');
    const suggestions = root.querySelector('.insg-chat__suggestions');
    const controls = root.querySelectorAll('.insg-chat__suggestions button, button[type="submit"]');
    let pending = false;

    function setOpen(open) {
        panel.hidden = !open;
        launcher.setAttribute('aria-expanded', String(open));
        (open ? input : launcher).focus();
        if (open) log.scrollTop = log.scrollHeight;
    }

    function appendMessage(message, action, fromUser = false) {
        const bubble = document.createElement('p');
        bubble.className = fromUser ? 'insg-chat__bubble insg-chat__bubble--user' : 'insg-chat__bubble';
        bubble.textContent = message;
        if (action) {
            const link = document.createElement('a');
            link.href = action.url;
            link.textContent = action.label;
            bubble.append(link);
        }
        log.append(bubble);
        log.scrollTop = log.scrollHeight;
    }

    async function send(message) {
        if (!message || pending) return;
        pending = true;
        controls.forEach(button => { button.disabled = true; });
        input.value = '';
        input.focus();
        appendMessage(message, null, true);

        try {
            const response = await fetch(root.dataset.endpoint, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ message }),
            });
            if (!response.ok) throw new Error(String(response.status));
            const reply = await response.json();
            appendMessage(reply.answer, reply.action);
            suggestions.hidden = true;
        } catch {
            appendMessage('L’assistant est momentanément indisponible. Veuillez réessayer dans un instant.');
            if (!input.value) input.value = message;
        } finally {
            pending = false;
            controls.forEach(button => { button.disabled = false; });
        }
    }

    launcher.addEventListener('click', () => setOpen(panel.hidden));
    close.addEventListener('click', () => setOpen(false));
    root.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !panel.hidden) {
            event.stopPropagation();
            setOpen(false);
        }
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        send(input.value.trim());
    });
    suggestions.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (button) send(button.textContent.trim());
    });
    root.hidden = false;
})();
