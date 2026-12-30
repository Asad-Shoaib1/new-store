@component('layouts.admin', ['title' => 'Homepage video'])
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Homepage background video</h2>
            <p class="mt-2 text-sm text-slate-500">Choose your banner video, cover image and section height. Videos play silently on repeat.</p>
        </div>
        <x-admin-flash />
        @if($errors->any())
            <div role="alert" class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('admin.hero.update') }}" enctype="multipart/form-data" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <input type="hidden" name="enabled" value="0">
            <label class="flex items-center gap-3 text-sm font-medium"><input type="checkbox" name="enabled" value="1" @checked(old('enabled', $hero->enabled)) class="rounded border-slate-300 text-indigo-600"> Enable background video</label>
            <div>
                <label for="video" class="block text-sm font-medium">Upload replacement video</label>
                <input id="video" name="video" type="file" accept="video/mp4,video/webm" class="mt-2 block w-full text-sm">
                <p class="mt-2 text-xs text-slate-500">MP4 or WebM, up to 250 MB. Landscape 4K (3840 × 2160) is ideal. A short clip loads faster.</p>
            </div>
            <div>
                <label for="video_url" class="block text-sm font-medium">Or use a direct video URL</label>
                <input id="video_url" name="video_url" value="{{ old('video_url', $hero->video_url) }}" class="mt-2 block w-full rounded-lg border-slate-300" maxlength="2000">
                <p class="mt-2 text-xs text-slate-500">Use a playable MP4 or WebM file link, not a YouTube or stock-video page. Uploading a file replaces this URL.</p>
            </div>
            <div>
                <label for="poster" class="block text-sm font-medium">Cover image</label>
                <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm">
                <p class="mt-2 text-xs text-slate-500">Shown while loading, when video is disabled, or when a visitor prefers reduced motion. Up to 10 MB.</p>
                <label for="poster_url" class="mt-3 block text-sm font-medium">Or cover image URL</label>
                <input id="poster_url" name="poster_url" value="{{ old('poster_url', $hero->poster_url) }}" class="mt-2 block w-full rounded-lg border-slate-300" maxlength="2000">
            </div>
            <div>
                <label for="height" class="block text-sm font-medium">Banner height (% of screen)</label>
                <input id="height" name="height" type="number" min="30" max="100" required value="{{ old('height', $hero->height) }}" class="mt-2 w-32 rounded-lg border-slate-300">
                <p class="mt-2 text-xs text-slate-500">50 fills half the screen. On smaller screens the banner expands enough to keep the text and buttons readable.</p>
            </div>
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Save video settings</button>
        </form>
        @if($hero->video_url)
            <div class="overflow-hidden rounded-xl bg-slate-900">
                <video controls muted playsinline preload="none" poster="{{ $hero->poster_url }}" class="aspect-video w-full" src="{{ $hero->video_url }}"></video>
            </div>
        @endif
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-block text-sm font-medium text-indigo-600">View storefront &rarr;</a>
    </div>
@endcomponent
