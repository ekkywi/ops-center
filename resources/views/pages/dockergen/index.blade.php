@extends("layout.app")

@section("title", "Docker Generator")

@section("content")
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">

        <div class="xl:col-span-6 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            @include("pages.dockergen.partials.form")
        </div>

        <div class="xl:col-span-6 h-full min-h-[600px] flex flex-col space-y-6">
            @include("pages.dockergen.partials.result")
        </div>
    </div>
@endsection

@push("scripts")
    @include("pages.dockergen.partials.scripts")
@endpush
