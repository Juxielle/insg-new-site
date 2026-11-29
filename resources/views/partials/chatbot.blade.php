@push('scripts')
    <script src="{{ asset('assets/js/chatbot.js') }}" defer></script>
@endpush

<div class="insg-chat" id="insg-chat" data-endpoint="{{ route('chatbot.respond') }}" hidden>
    <section class="insg-chat__panel" id="insg-chat-panel" aria-labelledby="insg-chat-title" hidden>
        <div class="insg-chat__header">
            <img src="{{ asset('assets/images/insg-logo.png') }}" alt="" width="36" height="36">
            <h2 id="insg-chat-title">Assistant INSG</h2>
            <button type="button" class="insg-chat__close" aria-label="Fermer l’assistant">×</button>
        </div>
        <div class="insg-chat__messages" role="log" aria-label="Conversation">
            <p class="insg-chat__bubble">Bonjour ! Comment puis-je vous orienter sur le site de l’INSG ?</p>
        </div>
        <div class="insg-chat__suggestions" role="group" aria-label="Questions suggérées">
            <button type="button">Comment m’inscrire ?</button>
            <button type="button">Quelles formations proposez-vous ?</button>
            <button type="button">Découvrir le campus</button>
            <button type="button">Contacter l’INSG</button>
        </div>
        <form class="insg-chat__form">
            <input aria-label="Votre question" maxlength="800" autocomplete="off" placeholder="Votre question…" required>
            <button type="submit">Envoyer</button>
        </form>
    </section>
    <button type="button" class="insg-chat__launcher" aria-label="Besoin d’aide ?" aria-expanded="false" aria-controls="insg-chat-panel">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4zM8 9h8m-8 4h5"/></svg>
        <span>Besoin d’aide ?</span>
    </button>
</div>
