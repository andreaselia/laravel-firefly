@props(['discussion', 'showGroups' => true])

<a class="block" href="{{ route('firefly.discussion.show', [$discussion->id, $discussion->slug]) }}">
    <x-firefly::card>
        <div class="flex flex-col sm:flex-row grow justify-between sm:items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $discussion->title }}</h3>

                <div class="mt-2 text-sm text-gray-500">
                    {{ __('Posted by') }} {{ $discussion->user->name }} &#8226; {{ $discussion->created_at->diffForHumans() }}
                </div>
            </div>

            <div class="mt-2 sm:mt-0 flex space-x-2 text-sm">
                @if ($discussion->is_private)
                    <x-firefly::icon name="private" />
                @endif

                @if ($discussion->pinned_at)
                    <x-firefly::icon name="pin" />
                @endif

                @if ($discussion->locked_at)
                    <x-firefly::icon name="lock" />
                @endif

                @if (Firefly\Features::enabled('watchers') && $discussion->is_being_watched)
                    <x-firefly::icon name="watching" />
                @endif

                @if ($showGroups)
                    @foreach ($discussion->groups as $group)
                        <x-firefly::tag :group="$group" />
                    @endforeach
                @endif

                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-medium bg-white text-gray-700">
                    {{ $discussion->reply_count }} {{ $discussion->reply_count === 1 ? __('reply') : __('replies') }}
                </span>
            </div>
        </div>
    </x-firefly::card>
</a>
