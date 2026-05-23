{{-- resources/views/chat/index.blade.php --}}
<x-app-layout>

    <div class="max-w-2xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-5">
            Chats
        </h1>

        <div class="bg-white rounded shadow">

            @foreach($users as $user)

            <a
                href="{{ route('chat.start', $user) }}"
                class="block p-4 border-b hover:bg-gray-50">
                {{ $user->name }}
            </a>

            @endforeach

        </div>

    </div>

</x-app-layout>
<script src="{{ asset('js/chat.js') }}"></script>
