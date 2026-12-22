@extends('firefly::layouts.app')

@section('content')
<h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
    {{ __('New Discussion') }}
</h2>

<x-firefly::card class="mt-4">
    <x-firefly::validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('firefly.discussion.store', $group) }}">
        @csrf

        <!-- Title -->
        <div>
            <x-firefly::label for="title" :value="__('Title')" />

            <x-firefly::input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
        </div>

        <!-- Content -->
        <div class="mt-4">
            <x-firefly::label for="content" :value="__('Content')" />

            <x-firefly::rich-textarea />
        </div>

        <div class="mt-4">
            <x-firefly::button id="submit">
                {{ __('Submit') }}
            </x-firefly::button>
        </div>
    </form>

    <x-firefly::quill-js />
</x-firefly::card>
@endsection
