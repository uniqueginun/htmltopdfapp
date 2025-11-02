<div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
        <tr>
            <th scope="col" class="px-6 py-3">File Name</th>
            <th scope="col" class="px-6 py-3">File Path</th>
            <th scope="col" class="px-6 py-3">Play</th>
        </tr>
        </thead>
        <tbody>
        @forelse($videos as $video)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <td class="px-6 py-4">{{ $video->filename }}</td>
                <td class="px-6 py-4">{{ $video->filepath }}</td>
                <td class="px-6 py-4">{{ $video->filepath }}</td>
            </tr>
        @empty
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <th scope="row" colspan="3" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    No videos were uploaded.
                </th>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

