<?php

use App\Models\Post;
use function Livewire\Volt\{state, on};

state([
    'posts' => fn() => $posts,
    'postToDelete' => null
]);

on(['postCreated' => function ($newPost) {
    $this->posts->push(Post::find($newPost));
}]);

on(['postUpdated' => function ($newPost) {
    $post = Post::find($newPost);

    $this->posts->map(function ($item) use ($post) {
        return $item->id === $post->id ? $post : $item;
    });
}]);

$cancel = function () {
    $this->postToDelete = null;
};

$deletePost = function (int $postId) {
    $this->postToDelete = $postId;

    $this->dispatch('open-modal', 'confirm-post-deletion');
};

$confirmDeletion = function() {
    Post::find($this->postToDelete)->delete();

    $this->posts->filter(function ($item) {
        return (int)$item->id !== (int)$this->postToDelete;
    });

    $this->dispatch('close-modal');

    $this->postToDelete = null;
};
?>

<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
        <tr>
            <th scope="col" class="px-6 py-3">
                #
            </th>
            <th scope="col" class="px-6 py-3">
                Title
            </th>
            <th scope="col" class="px-6 py-3">
                Body
            </th>
            <th scope="col" class="px-6 py-3">
                Creator
            </th>
            <th scope="col" class="px-6 py-3">
                Action
            </th>
        </tr>
        </thead>
        <tbody>
        @forelse($posts as $post)
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{ $loop->index + 1 }}
                </th>
                <td class="px-6 py-4">
                    {{$post->title}}
                </td>
                <td class="px-6 py-4">
                    {{$post->body}}
                </td>
                <td class="px-6 py-4">
                    {{$post->user_id}}
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('posts.landing', $post->id) }}" wire:navigate class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                    <a href="#" wire:click.prevent="deletePost({{$post->id}})" class="font-medium text-red-600 dark:text-red-500 hover:underline">Delete</a>
                </td>
            </tr>
        @empty
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th colspan="5" scope="row"
                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    No Data Found
                </th>
            </tr>
        @endforelse
        </tbody>
    </table>

    <x-modal name="confirm-post-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="confirmDeletion" class="p-6">

            <h2 class="text-lg font-medium text-gray-900">
                {{ __("Are you sure you want to delete Post #{$postToDelete}?") }}
            </h2>

            <div class="mt-6 flex justify-end">
                <x-secondary-button wire:click="cancel" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Delete Post') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</div>
