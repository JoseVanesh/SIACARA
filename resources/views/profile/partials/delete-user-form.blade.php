<section>
    <header>
        <h2 class="text-lg font-semibold tracking-tight text-ink">Hapus akun</h2>
        <p class="mt-1 text-sm text-muted">
            Setelah akun dihapus, seluruh data dan sumber dayanya akan terhapus permanen. Unduh dulu data yang ingin disimpan.
        </p>
    </header>

    <div class="mt-5">
        <x-danger-button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >Hapus akun</x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold tracking-tight text-ink">Yakin ingin menghapus akun?</h2>
            <p class="mt-1 text-sm text-muted">
                Seluruh data akan terhapus permanen dan tidak dapat dikembalikan.
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-danger-button>Hapus akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
