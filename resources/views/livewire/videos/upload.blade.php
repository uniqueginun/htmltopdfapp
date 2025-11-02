<?php

use function Livewire\Volt\{state};

?>

<div class="p-4" x-data="{
    uploader: null,

    progress: 0,

    handleSubmit() {
        const file = this.$refs.uploadedFile.files[0]

        this.uploader = createUpload({
            endpoint: '{{ route('videos.upload') }}',
            file,
            chunkSize: 1024,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })

        this.uploader.on('progress', (progress) => {
            this.progress = progress.detail;
        });

        this.uploader.on('success', () => {
            this.$nextTick(() => {
                this.progress = 0
                this.uploader = null
            })
        });

        this.uploader.on('chunkSuccess', ({ detail}) => {
            const { done, path, name } = JSON.parse(detail.response.body)

            if(done && path && name) {
                $wire.call('handleChunkCompleted', path, name)
            }
        });
    }
}">
    <form @submit.prevent="handleSubmit" class="max-w-lg mx-auto">
        <div class="max-w-7xl my-3 mx-auto sm:px-6 lg:px-8"
             x-data="{ shown: false, timeout: null }"
             x-init="@this.on('saved', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000); })"
             x-show.transition.out.opacity.duration.1500ms="shown"
             x-transition:leave.opacity.duration.1500ms
        >
            <div class="p-4 mt-2 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300" role="alert">
                <span class="font-medium">Well!</span> New video was uploaded successfully.
            </div>
        </div>

        <div class="mb-5">
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="large_size" >Large file input</label>
            <input
                x-ref="uploadedFile"
                class="block w-full text-lg text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                id="large_size"
                type="file"
            >
        </div>
        <div class="mb-5" x-show="!uploader">
            <button type="submit" class="py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700 disabled:bg-red-200 ">
                UPLOAD
            </button>
        </div>

        <template x-if="uploader">
            <div class="mb-5" >
                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                    <div class="bg-blue-600 h-2.5 rounded-full" :style="`width: ${progress}%`"></div>
                </div>
            </div>
        </template>
    </form>
</div>
