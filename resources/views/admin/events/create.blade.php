<x-app-layout>
    <x-page-header eyebrow="Panitia"
                   title="Buat acara"
                   description="Lengkapi detail kegiatan sekolah, lalu terbitkan saat siap.">
        <x-slot name="actions">
            <a href="{{ route('admin.events.index') }}" class="btn btn--outline btn--sm">Batal</a>
        </x-slot>
    </x-page-header>

    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.events._form')
    </form>
</x-app-layout>
