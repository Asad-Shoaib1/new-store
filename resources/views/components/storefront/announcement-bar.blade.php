@php($announcement = \App\Models\Announcement::find(1))
@if($announcement?->enabled && trim($announcement->message) !== '')
    <section aria-label="Store announcement" class="announcement-bar relative bg-brand-950 text-brand-50" x-data="{ paused: false }" :class="{ 'is-paused': paused }" style="--announcement-duration: {{ max(10, min(90, $announcement->duration)) }}s">
        <p class="sr-only">{{ $announcement->message }}</p>
        <div class="overflow-hidden mr-12" aria-hidden="true">
            <div class="announcement-track">
                @for($copy = 0; $copy < 2; $copy++)
                    <div class="announcement-group">
                        @for($repeat = 0; $repeat < 3; $repeat++)
                            <span class="announcement-item"><span class="announcement-fire" aria-hidden="true">&#128293;</span> {{ $announcement->message }} <span class="ml-10 opacity-50">&#10022;</span></span>
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
        <button type="button" @click="paused = !paused" :aria-label="paused ? 'Play announcement' : 'Pause announcement'" :aria-pressed="paused" class="announcement-toggle absolute inset-y-0 right-0 w-12 text-sm hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">
            <span x-text="paused ? '▶' : 'Ⅱ'" aria-hidden="true">Ⅱ</span>
        </button>
    </section>
@endif
