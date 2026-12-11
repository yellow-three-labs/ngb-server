<x-layouts.app.daisy :title="__('Dashboard')">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">{{ __('Bookmarks') }}</h1>
            <button class="btn btn-primary" onclick="addBookmarkModal.showModal()">{{ __('Add Bookmark') }}</button>
        </div>

        @if($folders->isEmpty() && $uncategorizedBookmarks->isEmpty())
            <div class="hero py-16">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <h2 class="text-2xl font-bold">{{ __('No bookmarks yet') }}</h2>
                        <p class="py-4">{{ __('Start saving your favorite links by adding your first bookmark.') }}</p>
                        <button class="btn btn-primary" onclick="addBookmarkModal.showModal()">{{ __('Add Your First Bookmark') }}</button>
                    </div>
                </div>
            </div>
        @else
            @foreach($folders as $folder)
                <div class="collapse bg-base-100 shadow-sm">
                    <input type="checkbox" class="collapse-arrow" />
                    <div class="collapse-title text-xl font-medium flex items-center gap-2">
                        {{ $folder->name }}
                        <div class="badge badge-ghost badge-sm">{{ $folder->bookmarks->count() }}</div>
                    </div>
                    <div class="collapse-content p-4">
                        @if($folder->bookmarks->isEmpty())
                            <p class="text-sm text-base-content/70">{{ __('No bookmarks in this folder') }}</p>
                        @else
                            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                                @foreach($folder->bookmarks as $bookmark)
                                    <div class="card bg-base-200">
                                        <div class="card-body p-4">
                                            <h3 class="card-title text-lg">{{ $bookmark->title }}</h3>
                                            <p class="text-sm text-base-content/70 line-clamp-2">{{ $bookmark->description }}</p>
                                            <div class="card-actions justify-end">
                                                <a href="{{ $bookmark->url }}" target="_blank" class="btn btn-sm btn-ghost">{{ __('Visit') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            @if($uncategorizedBookmarks->isNotEmpty())
                <div class="collapse bg-base-100 shadow-sm">
                    <input type="checkbox" class="collapse-arrow" />
                    <div class="collapse-title text-xl font-medium flex items-center gap-2">
                        {{ __('Uncategorized') }}
                        <div class="badge badge-ghost badge-sm">{{ $uncategorizedBookmarks->count() }}</div>
                    </div>
                    <div class="collapse-content p-4">
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($uncategorizedBookmarks as $bookmark)
                                <div class="card bg-base-200">
                                    <div class="card-body p-4">
                                        <h3 class="card-title text-lg">{{ $bookmark->title }}</h3>
                                        <p class="text-sm text-base-content/70 line-clamp-2">{{ $bookmark->description }}</p>
                                        <div class="card-actions justify-end">
                                            <a href="{{ $bookmark->url }}" target="_blank" class="btn btn-sm btn-ghost">{{ __('Visit') }}</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>

    <dialog id="addBookmarkModal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg mb-4">{{ __('Add New Bookmark') }}</h3>
            <form method="POST" action="{{ route('bookmarks.store') }}" class="space-y-4">
                @csrf
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">{{ __('Title') }}</legend>
                    <input type="text" name="title" class="input w-full" required placeholder="{{ __('Enter bookmark title') }}" />
                </fieldset>
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">{{ __('URL') }}</legend>
                    <input type="url" name="url" class="input w-full" required placeholder="{{ __('https://example.com') }}" />
                </fieldset>
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">{{ __('Description') }}</legend>
                    <textarea name="description" class="textarea w-full" placeholder="{{ __('Optional description') }}"></textarea>
                </fieldset>
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">{{ __('Folder') }}</legend>
                    <select name="folder_id" class="select w-full">
                        <option value="">{{ __('No folder') }}</option>
                        @foreach($folders as $folder)
                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                        @endforeach
                    </select>
                </fieldset>
                <div class="modal-action">
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <button type="button" class="btn" onclick="addBookmarkModal.close()">{{ __('Cancel') }}</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>{{ __('Close') }}</button>
        </form>
    </dialog>
</x-layouts.app.daisy>