<?php

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use function Livewire\Volt\{state, rules, on, computed, booted};

state(['title' => '', 'body' => '', 'id' => null]);

state(['post' => fn() => $post]);

booted(function () {
    $this->title = $this->post?->title ?? '';
    $this->body = $this->post?->body ?? '';
    $this->id = $this->post?->id ?? null;
});

rules([
    'title' => 'required|string|max:150',
    'body' => 'required|string',
    'id' => 'nullable|exists:posts'
]);

$btnLabel = computed(function () {
    return is_null($this->id) ? 'Create Post' : 'Edit Post';
});

$submit = function () {
    $this->validate();

    $post = Auth::user()->posts()->updateOrCreate(
        $this->only(['id']),
        $this->only(['title', 'body'])
    );

    $message = 'Post Created successfully.';

    if(is_null($this->id)) {
        $this->dispatch('postCreated', $post->id);
    } else {
        $this->dispatch('postUpdated', $post->id);
        $message = 'Post Updated successfully.';
    }

    $this->reset(['title', 'body', 'id']);

    Session::flash('status', $message);
};

on(['editPost' => function ($postId) {
    $post = Post::find($postId);

    $this->title = $post->title;
    $this->body = $post->body;
    $this->id = $postId;
}]);
?>


<form wire:submit.prevent="submit">

    <x-auth-session-status class="mb-4" :status="session('status')"/>

    <div>
        <label for="title-error"
               class="block mb-2 text-sm font-medium" @class(['text-red-700 dark:text-red-500' => $errors->has('title')])>Title</label>
        <input type="text" wire:model="title" id="title-error"
               class="bg-red-50 border text-sm rounded-lg dark:bg-gray-700 block w-full p-2.5">
        @error('title')
        <p class="mt-2 text-sm text-red-600 dark:text-red-500"><span class="font-medium">Oops!</span> {{ $message }}!
        </p>
        @enderror
    </div>

    <div class="mt-5">
        <label for="body-error"
               class="block mb-2 text-sm font-medium" @class(['text-red-700 dark:text-red-500' => $errors->has('body')])>Body</label>
        <textarea rows="5" wire:model="body" id="body-error"
                  class="bg-red-50 border text-sm rounded-lg dark:bg-gray-700 block w-full p-2.5"></textarea>
        @error('body')
        <p class="mt-2 text-sm text-red-600 dark:text-red-500"><span class="font-medium">Oops!</span> {{ $message }}!
        </p>
        @enderror
    </div>

    <div class="mt-5">
        <button type="submit"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            {{$this->btnLabel}}
        </button>

        <a type="button" href="{{ route('posts.landing') }}" wire:navigate
                class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
            Cancel
        </a>
    </div>
</form>

