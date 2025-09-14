<x-layouts.app :title="__('Inicio')">
    <x-container>
        <form action="{{ route('posts.store') }}" class="px-4 mb-8" method="POST">
            @csrf
            <textarea
                name="body"
                rows="3"
                class="w-full p-3 mb-2 text-white bg-gray-800 border border-slate-700 rounded focus:border-yellow-400 focus:ring-2 focus:ring-yellow-500 resize-y"
                placeholder="Write your query here..."></textarea>


            <x-submit-button>Post</x-submit-button>
        </form>

        @foreach($posts as $post)
        <a href="{{ route('profile.show', $post->user) }}" class="px-6 mb-2 flex items-center gap-2 font-medium text-slate-100">
            <!-- Icono de usuario -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A4 4 0 0112 14a4 4 0 016.879 3.804M12 12a5 5 0 100-10 5 5 0 000 10z" />
            </svg>

            {{$post->user->name}}
        </a>

        <x-card class="mb-4">
            {{ $post->body }}
            <div class="text-xs text-slate-500">
                {{$post->created_at->diffForHumans()}}
            </div>
        </x-card>
        @endforeach
    </x-container>
</x-layouts.app>