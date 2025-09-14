<x-layouts.app :title="__('Inicio')">
    <x-container>
        @auth
        @if(auth()->id() !== $user->id && !auth()->user()->isRelated($user))
        <form action="{{ route('friends.store', $user) }}" class="px-4 mb-8" method="POST">
            @csrf
            <x-submit-button>Add Friend</x-submit-button>
        </form>
        @endif
        @endauth

        @foreach($posts as $post)
        <!-- <a href="" class="px-6 mb-2 flex items-center gap-2 font-medium text-slate-100">
            Icono de usuario 
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A4 4 0 0112 14a4 4 0 016.879 3.804M12 12a5 5 0 100-10 5 5 0 000 10z" />
            </svg>

            {{$post->user->name}}
        </a>-->

        <x-card class="mb-4">
            {{ $post->body }}
            <div class="text-xs text-slate-500">
                {{$post->created_at->diffForHumans()}}
            </div>
        </x-card>
        @endforeach
    </x-container>
</x-layouts.app>