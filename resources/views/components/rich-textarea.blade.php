@props(['value' => null])

@if (Firefly\Features::enabled('wysiwyg'))
    <input id="content_hidden" type="hidden" name="content">
    <input id="formatting" type="hidden" name="formatting" value="rich">
    <div id="content">{!! Firefly\Support\HtmlSanitizer::purify(old('content', $value)) !!}</div>
@else
    <x-firefly::textarea id="content" class="block mt-1 w-full" type="text" name="content" required autofocus>
        {{ old('content', $value) }}
    </x-firefly::textarea>
@endif
