<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:pages.posts.create :post="$post" />
                </div>
            </div>

            @persist('scrollbar')
            <div class="overflow-y-scroll" wire:scroll>
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="w-full">
                        <livewire:pages.posts.index :posts="$posts" />
                    </div>
                </div>
            </div>
            @endpersist
        </div>
    </div>
</x-app-layout>
