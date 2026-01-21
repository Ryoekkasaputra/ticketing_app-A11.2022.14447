<x-layouts.admin title="Manajemen Tipe Pembayaran">

    {{-- SUCCESS --}}
    @if (session('success'))
        <div class="toast toast-bottom toast-center z-50">
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 4000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="card bg-base-100 shadow">
            <div class="card-body">

                <div class="flex justify-between items-center mb-4">
                    <h2 class="card-title text-xl">Tipe Pembayaran</h2>
                    <a href="{{ route('admin.payment-types.create') }}" class="btn btn-primary btn-sm">
                        + Tambah
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="table table-zebra">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($paymentTypes as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td class="flex gap-2">
                                        <a href="{{ route('admin.payment-types.edit', $item) }}"
                                           class="btn btn-warning btn-xs">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.payment-types.destroy', $item) }}"
                                              onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-error btn-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</x-layouts.admin>
