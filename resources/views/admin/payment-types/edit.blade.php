<x-layouts.admin title="Edit Tipe Pembayaran">

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="toast toast-bottom toast-center z-50">
            <ul class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 4000)
        </script>
    @endif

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
                <h2 class="card-title text-xl mb-4">Edit Tipe Pembayaran</h2>

                <form method="POST" action="{{ route('admin.payment-types.update', $paymentType) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Nama Tipe Pembayaran</span>
                        </label>
                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama', $paymentType->nama) }}"
                            class="input input-bordered w-full"
                            required>
                    </div>

                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.payment-types.index') }}" class="btn btn-ghost">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layouts.admin>
