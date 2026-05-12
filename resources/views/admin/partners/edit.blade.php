@extends('layouts.admin')

@section('content')

<div class="container mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">
        Edit Partner
    </h1>

    <div class="bg-white p-6 rounded shadow">

        <form
            action="{{ route('admin.partners.update', $partner->id) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Nama Partner
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ $partner->name }}"
                    class="w-full border rounded p-2"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Logo URL
                </label>

                <input
                    type="text"
                    name="logo_url"
                    value="{{ $partner->logo_url }}"
                    class="w-full border rounded p-2"
                    required
                >

            </div>

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Update Partner
            </button>

        </form>

    </div>

</div>

@endsection