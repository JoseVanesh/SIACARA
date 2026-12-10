<x-app-layout>
    <x-page-header eyebrow="Panitia"
                   title="Edit acara"
                   description="{{ $event->title }}">
        <x-slot name="actions">
            <a href="{{ route('events.show', $event) }}" target="_blank" class="btn btn--outline btn--sm">Lihat halaman</a>
            <a href="{{ route('admin.events.index') }}" class="btn btn--ghost btn--sm">Kembali</a>
        </x-slot>
    </x-page-header>

    <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.events._form', ['event' => $event])
    </form>
</x-app-layout>
