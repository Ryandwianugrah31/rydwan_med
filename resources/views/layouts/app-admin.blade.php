<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin MedisCore</title>
    
    {{-- CSS & Font --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    {{-- Alpine.js (Harus di Head agar x-data langsung terbaca saat wire:navigate aktif) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Tambahan Style untuk transisi yang lebih halus --}}
    <style>
        [x-cloak] { display: none !important; }
        * { transition-property: color, background-color, border-color, text-decoration-color, fill, stroke; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 antialiased overflow-hidden" 
    x-cloak
    x-data="{ 
        {{-- Mengambil status terakhir dari memori browser, default true jika belum ada --}}
        sidebarOpen: localStorage.getItem('sidebarState') === 'false' ? false : true 
    }" 
    {{-- Setiap kali sidebarOpen berubah, simpan statusnya ke memori browser --}}
    x-init="$watch('sidebarOpen', value => localStorage.setItem('sidebarState', value))">
    
    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        @include('layouts.sidebar-admin')

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            {{-- Header --}}
            @include('layouts.header-admin')

            {{-- Main Content Area --}}
            <main class="flex-1 overflow-y-auto p-6 md:p-10 bg-[#f8fafc]">
                <div class="max-w-7xl mx-auto">
                    {{-- Slot konten utama --}}
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

</body>
</html>