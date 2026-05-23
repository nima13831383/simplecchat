// resources/js/chat.js

import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "reverb",

    key: import.meta.env.VITE_REVERB_APP_KEY,

    wsHost: import.meta.env.VITE_REVERB_HOST,

    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,

    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,

    forceTLS: false,

    enabledTransports: ["ws", "wss"],
});

const form = document.getElementById("chat-form");

const input = document.getElementById("body");

const messages = document.getElementById("messages");

function appendMessage(data) {
    const div = document.createElement("div");

    div.classList.add("mb-3");

    div.innerHTML = `
        <strong>${data.user.name}</strong>
        <div>${data.body}</div>
    `;

    messages.appendChild(div);

    messages.scrollTop = messages.scrollHeight;
}

form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const body = input.value;

    if (!body.trim()) {
        return;
    }

    appendMessage({
        body,
        user: {
            id: window.chat.userId,
            name: "You",
        },
    });

    input.value = "";

    await fetch(window.chat.sendUrl, {
        method: "POST",

        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },

        body: JSON.stringify({
            body,
        }),
    });
});

window.Echo.private(`chat.${window.chat.conversationId}`)

    .listen(".message.sent", (e) => {
        if (e.user.id == window.chat.userId) {
            return;
        }

        appendMessage(e);
    });
