@extends('firefly::layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <div class="flex items-center space-x-2">
        <div class="text-3xl font-bold">{{ $discussion->title }}</div>

        @foreach ($discussion->groups as $group)
            <a href="{{ route('firefly.group.show', $group) }}" class="rounded-full text-white font-medium text-xs px-2 py-1" style="background-color: {{ $group->color }};">
                {{ $group->name }}
            </a>
        @endforeach

        <div class="flex space-x-1">
            @if ($discussion->is_private)
                <x-firefly::icon name="private" />
            @endif

            @if ($discussion->pinned_at)
                <x-firefly::icon name="pin" />
            @endif

            @if ($discussion->locked_at)
                <x-firefly::icon name="lock" />
            @endif
        </div>
    </div>

    @if (Auth::check())
        <x-firefly::discussion-options :discussion="$discussion" />
    @endif
</div>

<div class="space-y-5">
    <x-firefly::search :search="$search" />

    @if (! $posts->count())
        <x-firefly::no-results>
            {{ __('There are no posts; You could be the first to create one.') }}
        </x-firefly::no-results>
    @endif

    @foreach ($posts as $post)
        <x-firefly::post-item :post="$post" />
    @endforeach
</div>

@can ('reply', $discussion)
    <x-firefly::card class="mt-5">
        <x-firefly::validation-errors class="mb-4" :errors="$errors" />

        <form action="{{ route('firefly.post.store', [$discussion->id, $discussion->slug]) }}" method="POST">
            @csrf

            <div>
                <x-firefly::label for="content" :value="__('Content')" />

                <x-firefly::rich-textarea />
            </div>

            <div class="mt-4">
                <x-firefly::button id="submit">
                    {{ __('Submit') }}
                </x-firefly::button>
            </div>
        </form>
    </x-firefly::card>
    <x-firefly::quill-js />
@endcan
@endsection
