@extends("layout.app")

@section("title", "Pipeline Generator")

@section("content")
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start relative">

        <div class="xl:col-span-7 bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
            @include("pages.pipelinegen.partials.form")
        </div>

        <div class="xl:col-span-5 sticky top-6">
            <div class="flex flex-col h-[calc(100vh-50px)] min-h-[600px]">
                @include("pages.pipelinegen.partials.result")
            </div>
        </div>

    </div>
@endsection

@push("scripts")
    @include("pages.pipelinegen.partials.scripts")
@endpush
