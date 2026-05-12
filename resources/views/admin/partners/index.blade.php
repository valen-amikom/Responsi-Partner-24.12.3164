@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">
        Data Partner
    </h1>

    <div class="bg-white p-6 rounded shadow mb-8">
        <form action="{{ route('admin.partners.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Nama Partner
                </label>

                <input type="text" name="name" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Logo URL
                </label>

                <input type="text" name="logo_url" class="w-full border rounded p-2" value="https://placehold.co/200x200" required>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                Simpan Partner
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($partners as $partner)
        <div class="bg-white rounded shadow p-4">

            <img src="{{ $partner->logo_url }}" alt="logo" class="w-full h-40 object-cover rounded mb-4">

            <h2 class="text-lg font-bold">
                {{ $partner->name }}
            </h2>
            <div class="flex gap-2 mt-4">

                <a href="{{ route('admin.partners.edit', $partner->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">
                    Edit
                </a>

                <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">
                        Hapus
                    </button>
                </form>

            </div>

        </div>
        @endforeach

    </div>

</div>
@endsection