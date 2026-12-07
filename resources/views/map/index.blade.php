@extends('layouts.app')

@section('content')
<!-- Container Utama (Responsif: Flex-col di HP, Flex-row di Desktop) -->
<div class="flex flex-col-reverse md:flex-row h-auto md:h-[calc(100vh-80px)] w-full overflow-hidden bg-[#f4ebd8]">

    <!-- SIDEBAR KIRI (Konten & Filter) -->
    <!-- Di HP: full width, tinggi auto. Di Desktop: lebar 96, tinggi full -->
    <div class="w-full md:w-96 bg-[#1b263b] shadow-2xl z-20 flex flex-col md:h-full border-r border-[#2a3b5c]">
        
        <!-- Header Sidebar -->
        <div class="p-6 border-b border-gray-600/50 bg-[#152033]">
            <h1 class="text-3xl font-serif font-bold text-white mb-2">Lokasi Sejarah</h1>
            <p class="text-sm text-gray-300">Jelajahi jejak masa lalu dari Sabang hingga Merauke.</p>
        </div>

        <!-- Filter & Pencarian -->
        <div class="p-6 pb-2">
            <div class="relative mb-6">
                <input type="text" id="search-input" placeholder="Cari lokasi..." class="w-full px-4 py-2.5 pl-10 rounded-xl border border-gray-500 bg-[#2a3b5c] text-white placeholder-gray-400 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] outline-none text-sm shadow-sm transition">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div class="flex flex-wrap gap-2 mb-4">
                <button onclick="filterMap('all')" class="filter-btn active px-3 py-1.5 text-xs font-semibold rounded-full bg-[#b48c4b] text-white border border-[#b48c4b] transition">Semua</button>
                <button onclick="filterMap('Kerajaan')" class="filter-btn px-3 py-1.5 text-xs font-semibold rounded-full bg-[#2a3b5c] text-gray-300 border border-gray-500 hover:border-[#b48c4b] hover:text-white transition">👑 Kerajaan</button>
                <button onclick="filterMap('Kolonial')" class="filter-btn px-3 py-1.5 text-xs font-semibold rounded-full bg-[#2a3b5c] text-gray-300 border border-gray-500 hover:border-[#b48c4b] hover:text-white transition">🏰 Kolonial</button>
                <button onclick="filterMap('Kemerdekaan')" class="filter-btn px-3 py-1.5 text-xs font-semibold rounded-full bg-[#2a3b5c] text-gray-300 border border-gray-500 hover:border-[#b48c4b] hover:text-white transition">⭐ Kemerdekaan</button>
            </div>
        </div>

        <!-- List Lokasi (Scrollable) -->
        <!-- Di HP: tinggi maksimal 40vh agar tidak terlalu panjang -->
        <div class="flex-1 md:overflow-y-auto p-4 space-y-3 custom-scrollbar max-h-[40vh] md:max-h-full" id="location-list">
            <!-- Data List akan dirender lewat JavaScript -->
        </div>
    </div>

    <!-- PETA (Kanan) -->
    <!-- Di HP: tinggi 50vh dan tampil di atas. Di Desktop: Full height. -->
    <div class="w-full md:flex-1 h-[50vh] md:h-full relative bg-[#d4c3b3] p-2">
        <div class="w-full h-full rounded-xl overflow-hidden shadow-2xl border-4 border-[#e8dcc5] relative z-10">
            <div id="mapCanvas" class="w-full h-full z-0"></div>
        </div>
        <!-- Ornamen Kompas -->
        <div class="absolute bottom-8 right-8 z-20 opacity-30 pointer-events-none hidden md:block">
            <svg class="w-32 h-32 text-[#5c4033]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"/></svg>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('mapCanvas', { zoomControl: false }).setView([-2.548926, 118.0148634], 5);
        L.control.zoom({ position: 'bottomleft' }).addTo(map);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        const locations = @json($locations);
        let markers = [];

        function getIcon(category) {
            let color = '#b48c4b';
            let symbol = '📍';
            if(category === 'Kerajaan') { color = '#d4a373'; symbol = '👑'; }
            if(category === 'Kolonial') { color = '#6c757d'; symbol = '🏰'; }
            if(category === 'Kemerdekaan') { color = '#e63946'; symbol = '⭐'; }

            return L.divIcon({
                className: 'custom-icon',
                html: `<div style="background-color:${color}; width:32px; height:32px; border-radius:50% 50% 50% 0; transform: rotate(-45deg); border:2px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center;">
                        <span style="transform: rotate(45deg); font-size:16px;">${symbol}</span>
                       </div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 32]
            });
        }

        function renderLocations(data) {
            markers.forEach(m => map.removeLayer(m));
            markers = [];
            
            const listContainer = document.getElementById('location-list');
            listContainer.innerHTML = '';

            if(data.length === 0) {
                listContainer.innerHTML = '<p class="text-gray-400 text-center text-sm mt-4">Lokasi tidak ditemukan.</p>';
                return;
            }

            data.forEach(loc => {
                const marker = L.marker([loc.lat, loc.lng], { icon: getIcon(loc.category) })
                    .addTo(map)
                    .bindPopup(`
                        <div style="font-family: 'Inter', sans-serif; width: 220px;">
                            <img src="${loc.image}" alt="${loc.title}" style="width: 100%; height: 110px; object-fit: cover; border-radius: 8px; margin-bottom: 8px;">
                            <h3 style="font-family: 'Playfair Display', serif; font-weight: bold; font-size: 16px; color: #1b263b; margin: 0 0 4px 0;">${loc.title}</h3>
                            <p style="font-size: 11px; color: #b48c4b; font-weight: bold; margin-bottom: 8px;">Era ${loc.category} &bull; ${loc.year}</p>
                            <p style="font-size: 12px; color: #4a3b2c; margin-bottom: 12px; line-height: 1.4;">${loc.description}</p>
                        </div>
                    `);
                
                markers.push(marker);

                const card = document.createElement('div');
                card.className = "bg-[#2a3b5c]/80 p-3 rounded-xl border border-gray-600 shadow-sm hover:border-[#b48c4b] hover:bg-[#2a3b5c] cursor-pointer transition flex gap-4 group backdrop-blur-sm";
                card.onclick = () => {
                    map.flyTo([loc.lat, loc.lng], 9, { duration: 1.5 });
                    marker.openPopup();
                    // Scroll ke atas agar peta terlihat saat card di klik di HP
                    if(window.innerWidth < 768) {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                };
                
                card.innerHTML = `
                    <div class="w-16 h-16 rounded-lg bg-gray-800 shrink-0 overflow-hidden border border-gray-600">
                        <img src="${loc.image}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-sm leading-tight mb-1 group-hover:text-[#b48c4b] transition">${loc.title}</h4>
                        <p class="text-[10px] text-[#b48c4b] font-semibold mb-1 uppercase tracking-wider">${loc.category}</p>
                        <p class="text-xs text-gray-300 line-clamp-2">${loc.description}</p>
                    </div>
                `;
                listContainer.appendChild(card);
            });
        }

        renderLocations(locations);

        window.filterMap = function(category) {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-[#b48c4b]', 'text-white', 'border-[#b48c4b]');
                btn.classList.add('bg-[#2a3b5c]', 'text-gray-300', 'border-gray-500');
            });
            event.target.classList.remove('bg-[#2a3b5c]', 'text-gray-300', 'border-gray-500');
            event.target.classList.add('bg-[#b48c4b]', 'text-white', 'border-[#b48c4b]');

            if (category === 'all') {
                renderLocations(locations);
            } else {
                const filtered = locations.filter(loc => loc.category === category);
                renderLocations(filtered);
            }
        }

        document.getElementById('search-input').addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            const filtered = locations.filter(loc => 
                loc.title.toLowerCase().includes(query) || 
                loc.description.toLowerCase().includes(query)
            );
            renderLocations(filtered);
        });
    });
</script>

<style>
    .leaflet-layer { filter: sepia(40%) contrast(90%) brightness(105%) hue-rotate(-10deg); }
    .leaflet-container { background: #e8ded1; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #1b263b; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #b48c4b; border-radius: 10px; }
    
    .leaflet-popup-content-wrapper {
        background-color: #fcfaf6;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        padding: 4px;
    }
    .leaflet-popup-content { margin: 12px; }
    .leaflet-popup-tip { background-color: #fcfaf6; }
</style>
@endsection