<style>
    .asms-ai-bot {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 1000;
        font-family: Inter, ui-sans-serif, system-ui, sans-serif;
    }

    .asms-ai-bot-toggle {
        width: 58px;
        height: 58px;
        border: 0;
        border-radius: 999px;
        padding: 9px;
        color: #fff;
        background: linear-gradient(135deg, #4f46e5, #9333ea);
        box-shadow: 0 12px 30px rgba(79, 70, 229, .35);
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .asms-ai-bot-toggle:hover {
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 16px 34px rgba(79, 70, 229, .45);
    }

    .asms-ai-bot-toggle img {
        width: 100%;
        height: 100%;
        border-radius: 999px;
        object-fit: cover;
    }

    .asms-ai-bot-panel {
        display: none;
        position: absolute;
        right: 0;
        bottom: 72px;
        width: min(380px, calc(100vw - 32px));
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .22);
    }

    .asms-ai-bot.is-open .asms-ai-bot-panel { display: block; }

    .asms-ai-bot-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        color: #fff;
        background: linear-gradient(135deg, #4338ca, #7e22ce);
    }

    .asms-ai-bot-title { font-size: 14px; font-weight: 700; }
    .asms-ai-bot-subtitle { margin-top: 2px; font-size: 11px; opacity: .8; }

    .asms-ai-bot-close {
        border: 0;
        color: #fff;
        background: transparent;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
    }

    .asms-ai-bot-messages {
        display: flex;
        flex-direction: column;
        gap: 10px;
        height: 300px;
        overflow-y: auto;
        padding: 14px;
        background: #f8fafc;
    }

    .asms-ai-bot-message {
        max-width: 86%;
        padding: 9px 11px;
        border-radius: 12px;
        color: #1e293b;
        background: #e2e8f0;
        font-size: 13px;
        line-height: 1.45;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .asms-ai-bot-message.user {
        align-self: flex-end;
        color: #fff;
        background: #4f46e5;
    }

    .asms-ai-bot-message.error { color: #991b1b; background: #fee2e2; }

    .asms-ai-bot-form {
        display: flex;
        gap: 8px;
        padding: 12px;
        border-top: 1px solid #e2e8f0;
        background: #fff;
    }

    .asms-ai-bot-input {
        min-width: 0;
        flex: 1;
        resize: none;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 9px 10px;
        outline: none;
        font-size: 13px;
    }

    .asms-ai-bot-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, .12); }

    .asms-ai-bot-send {
        align-self: flex-end;
        border: 0;
        border-radius: 10px;
        padding: 9px 13px;
        color: #fff;
        background: #4f46e5;
        cursor: pointer;
    }

    .asms-ai-bot-send:disabled { cursor: wait; opacity: .6; }

    @media (max-width: 640px) {
        .asms-ai-bot { right: 16px; bottom: 16px; }
        .asms-ai-bot-panel { bottom: 70px; }
    }
</style>

<div class="asms-ai-bot" id="asmsAiBot">
    <section class="asms-ai-bot-panel" aria-label="AI Assistant">
        <header class="asms-ai-bot-header">
            <div>
                <div class="asms-ai-bot-title">AI Assistant</div>
                <div class="asms-ai-bot-subtitle">Ask about your society or anything else</div>
            </div>
            <button type="button" class="asms-ai-bot-close" id="asmsAiBotClose" aria-label="Close">&times;</button>
        </header>
        <div class="asms-ai-bot-messages" id="asmsAiBotMessages">
            <div class="asms-ai-bot-message">Hi {{ auth()->user()->name }}! How can I help?</div>
        </div>
        <form class="asms-ai-bot-form" id="asmsAiBotForm">
            @csrf
            <textarea class="asms-ai-bot-input" id="asmsAiBotInput" rows="1" placeholder="Ask anything..." required></textarea>
            <button class="asms-ai-bot-send" id="asmsAiBotSend" type="submit">Send</button>
        </form>
    </section>
    <button type="button" class="asms-ai-bot-toggle" id="asmsAiBotToggle" aria-label="Open AI Assistant" aria-expanded="false">
        <img src="{{ asset('robo.png') }}" alt="AI Assistant">
    </button>
</div>

<script>
(() => {
    const bot = document.getElementById('asmsAiBot');
    const toggle = document.getElementById('asmsAiBotToggle');
    const close = document.getElementById('asmsAiBotClose');
    const form = document.getElementById('asmsAiBotForm');
    const input = document.getElementById('asmsAiBotInput');
    const send = document.getElementById('asmsAiBotSend');
    const messages = document.getElementById('asmsAiBotMessages');
    let conversationId = null;

    const addMessage = (text, type = '') => {
        const message = document.createElement('div');
        message.className = `asms-ai-bot-message ${type}`.trim();
        message.textContent = text;
        messages.appendChild(message);
        messages.scrollTop = messages.scrollHeight;
        return message;
    };

    const setOpen = (open) => {
        bot.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        if (open) input.focus();
    };

    toggle.addEventListener('click', () => setOpen(!bot.classList.contains('is-open')));
    close.addEventListener('click', () => setOpen(false));

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const prompt = input.value.trim();
        if (!prompt) return;

        addMessage(prompt, 'user');
        input.value = '';
        input.disabled = true;
        send.disabled = true;
        const loading = addMessage('Thinking...');

        try {
            const response = await fetch('{{ route('ai.ask') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ prompt, model_selection: 'auto', conversation_id: conversationId }),
            });
            const data = await response.json();
            loading.remove();
            if (!response.ok || !data.status) throw new Error(data.message || 'Unable to get a response.');
            conversationId = data.conversation_id || conversationId;
            addMessage(data.data?.content || 'I could not generate a response.');
        } catch (error) {
            loading.remove();
            addMessage(error.message, 'error');
        } finally {
            input.disabled = false;
            send.disabled = false;
            input.focus();
        }
    });
})();
</script>
