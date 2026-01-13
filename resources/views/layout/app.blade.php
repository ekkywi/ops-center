<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>OpsCenter Enterprise</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    @include("layout.partials.styles")
</head>

<body class="bg-[#F3F4F6] text-slate-800 font-sans antialiased overflow-hidden">

    <div class="flex h-screen">

        @include("layout.partials.sidebar")

        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F3F4F6]">
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-10 px-8 flex justify-between items-center transition-all animate-[enter_0.4s_ease-out_both]">
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">@yield("title")</h2>
                <div class="flex items-center gap-4">
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full border border-green-200 flex items-center gap-2 shadow-sm hover:shadow-md transition-shadow cursor-default">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        System Healthy
                    </span>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 scroll-smooth">
                <div class="page-content max-w-7xl mx-auto">
                    @yield("content")
                </div>
            </div>
        </main>
    </div>

    @include("layout.partials.scripts")

    @stack("scripts")
</body>

</html>
