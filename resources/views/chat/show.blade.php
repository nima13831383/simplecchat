{{-- resources/views/chat/show.blade.php --}}
<x-app-layout>

    <div class="max-w-2xl mx-auto p-6">

        <div
            id="messages"
            class="border rounded p-4 h-[500px] overflow-y-auto mb-4">

            @foreach($messages as $message)

            <div class="mb-3">

                <strong>
                    {{ $message->user->name }}
                </strong>

                <div>
                    {{ $message->body }}
                </div>

            </div>

            @endforeach

        </div>

        <form id="chat-form">

            @csrf

            <div class="flex gap-2">

                <input
                    type="text"
                    id="body"
                    class="border rounded w-full">

                <button
                    class="bg-blue-500 text-white px-4 rounded">
                    Send
                </button>

            </div>

        </form>

    </div>

    <script>
window.chat = {
    conversationId: {{ $conversation->id }},
    userId: {{ auth()->id() }},
    sendUrl: "{{ route('chat.send', $conversation) }}"
};
</script>

    @vite('resources/js/chat.js')

</x-app-layout>
<script src="{{ asset('js/chat.js') }}"></script>
