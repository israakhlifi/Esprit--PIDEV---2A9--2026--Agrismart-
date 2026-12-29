/**
 * frontoffice/js/chatbot.js
 * Logique du chatbot agricole AgriSmart.
 * Les URLs REPLY_URL et RESET_URL sont injectées via data-attributes sur #chat-form.
 */
(function () {
    const form     = document.getElementById('chat-form');
    if (!form) return;

    const REPLY_URL = form.dataset.replyUrl;
    const RESET_URL = form.dataset.resetUrl;

    const box      = document.getElementById('chatbox');
    const input    = document.getElementById('chat-input');
    const btnSend  = document.getElementById('btn-send');
    const btnReset = document.getElementById('btn-reset');

    function scrollBottom() { box.scrollTop = box.scrollHeight; }

    function addBubble(text, role) {
        const div = document.createElement('div');
        div.className = 'msg-bubble ' + (role === 'user' ? 'msg-user' : 'msg-bot');
        div.innerHTML = text;
        box.appendChild(div);
        scrollBottom();
        return div;
    }

    function sendMessage(text) {
        text = text.trim();
        if (!text) return;

        input.value = '';
        btnSend.disabled = true;
        addBubble(escapeHtml(text), 'user');

        const typing = document.createElement('div');
        typing.className = 'msg-typing';
        typing.textContent = 'AgriSmart réfléchit…';
        box.appendChild(typing);
        scrollBottom();

        fetch(REPLY_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: text })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            box.removeChild(typing);
            addBubble(data.reply || 'Désolé, une erreur est survenue.', 'bot');
        })
        .catch(function() {
            box.removeChild(typing);
            addBubble('⚠️ Impossible de joindre l\'assistant.', 'bot');
        })
        .finally(function() {
            btnSend.disabled = false;
            input.focus();
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage(input.value);
    });

    document.querySelectorAll('.suggest').forEach(function(btn) {
        btn.addEventListener('click', function() {
            sendMessage(this.dataset.msg);
        });
    });

    if (btnReset) {
        btnReset.addEventListener('click', function() {
            fetch(RESET_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: '{}'
            }).then(function() {
                box.innerHTML = '<div class="msg-bubble msg-bot">Conversation réinitialisée. 🌱 Comment puis-je vous aider ?</div>';
            });
        });
    }

    function escapeHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    scrollBottom();
})();
