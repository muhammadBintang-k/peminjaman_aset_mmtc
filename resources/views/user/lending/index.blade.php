@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12">
    <!-- Header -->
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl mb-4">
            Peminjaman Aset
        </h1>
        <p class="max-w-2xl mx-auto text-xl text-gray-500">
            Cari dan pinjam aset yang Anda butuhkan untuk kegiatan akademik dan operasional.
        </p>
    </div>

    <!-- Toolbar: Search & Filter -->
    <div class="mb-8">
        <div class="bg-white p-4 rounded-xl shadow-lg flex flex-col md:flex-row items-center gap-4">
            <div class="flex-grow w-full">
                <form action="{{ route('user.lending.index') }}" method="GET" class="relative">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 transition duration-150 ease-in-out sm:text-sm" 
                           placeholder="Cari nama aset...">
                </form>
            </div>
            
            <div class="w-full md:w-auto flex-shrink-0">
                <div class="relative inline-block text-left w-full">
                    <select onchange="window.location.href=this.value" 
                            class="block w-full py-3 px-4 border border-gray-200 bg-white rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition ease-in-out">
                        <option value="{{ route('user.lending.index') }}">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ route('user.lending.index', ['category' => $cat->id]) }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button onclick="openScanner()" class="w-full md:w-auto flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-md transition-all transform hover:scale-105">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                Scan QR
            </button>
        </div>
    </div>

    <!-- Asset Grid -->
    @if($assets->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($assets as $group)
        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col group">
            <div class="h-32 bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center relative overflow-hidden">
                <!-- Decorative Circle -->
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 rounded-full bg-white opacity-10"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-16 h-16 rounded-full bg-white opacity-10"></div>
                
                <h3 class="text-2xl font-bold text-white text-center px-4 relative z-10">{{ $group->nama_aset }}</h3>
            </div>
            
            <div class="p-6 flex-grow flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                        {{ $group->category->nama_kategori ?? 'Umum' }}
                    </span>
                    <div class="text-xs text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $group->location->nama_lokasi ?? 'Berbagai Lokasi' }}
                    </div>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <div class="text-gray-600 text-sm">
                        Total Unit: <span class="font-semibold text-gray-900">{{ $group->total }}</span>
                    </div>

                </div>

                <div class="mt-auto">
                    <button onclick="openBookingModal('{{ $group->nama_aset }}')" 
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors">
                        Lihat Jadwal & Pinjam
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-8">
        {{ $assets->links() }}
    </div>
    @else
        <div class="text-center py-16 bg-white rounded-xl shadow-lg">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada aset ditemukan</h3>
            <p class="mt-1 text-sm text-gray-500">Coba ubah kata kunci atau kategori pencarian Anda.</p>
        </div>
    @endif
</div>

<!-- Booking Modal -->
<div id="bookingModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeBookingModal()"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-xl leading-6 font-medium text-gray-900" id="modal-title">
                            Jadwal Peminjaman: <span id="modalAssetName" class="text-indigo-600"></span>
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500 mb-4">
                                Pilih unit aset yang tersedia di bawah ini.
                            </p>
                            
                            <!-- Groups Data Loading -->
                            <div id="modalLoading" class="hidden text-center py-10">
                                <svg class="animate-spin h-8 w-8 mx-auto text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-gray-500 mt-2 block">Memuat data...</span>
                            </div>

                            <!-- Available Units List -->
                            <div id="modalContent" class="hidden">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto p-1" id="unitsContainer">
                                    <!-- Units will be injected here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeBookingModal()">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Booking Form Modal (Nested or Separate) -->
<!-- Simplified: The 'Pinjam' button on a unit in the previous modal will switch to this view or populate a form -->
<div id="formModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
     <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black bg-opacity-50" onclick="closeFormModal()"></div>
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full relative z-10 p-6">
            <h3 class="text-lg font-bold mb-4">Form Peminjaman</h3>
            <form action="{{ route('user.lending.store') }}" method="POST">
                @csrf
                <input type="hidden" name="aset_id" id="formAssetId">
                <div class="mb-4">
                    <p class="text-sm font-semibold text-gray-700">Aset: <span id="formAssetName"></span></p>
                    <p class="text-xs text-gray-500">Kode: <span id="formAssetCode"></span></p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tgl Pinjam</label>
                        <input type="date" name="tanggal_pinjam" required class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                         <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jam Pinjam</label>
                        <input type="time" name="jam_pinjam" required class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tgl Kembali</label>
                        <input type="date" name="tanggal_kembali" required class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                         <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jam Kembali</label>
                        <input type="time" name="jam_kembali" required class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Keterangan / Keperluan</label>
                    <textarea name="keterangan" rows="2" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeFormModal()" class="px-4 py-2 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 rounded text-sm text-white hover:bg-indigo-700">Ajukan Pinjaman</button>
                </div>
            </form>
        </div>
     </div>
</div>

    <!-- Scanner Modal -->
    <div id="scannerModal" class="fixed inset-0 z-[70] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
           <div class="fixed inset-0 bg-black bg-opacity-70 transition-opacity" onclick="closeScanner()"></div>
           <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full relative z-10 p-6 transform transition-all scale-100">
               <div class="text-center mb-6">
                   <h3 class="text-lg leading-6 font-medium text-gray-900">Scan QR Code</h3>
                   <p class="text-sm text-gray-500 mt-2">Arahkan kamera ke QR Code atau ketik kode manual.</p>
               </div>
               
               <div class="space-y-4">
                   <!-- Camera Container -->
                   <div id="reader" style="width: 100%; min-height: 250px; border-radius: 0.5rem; overflow: hidden; display:none; background:#000;" class="mb-4"></div>

                   <!-- Manual Input -->
                   <div id="manualInputSection">
                       <div class="flex gap-2">
                           <input type="text" id="scanInput" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md text-center py-2" placeholder="Contoh: AST001">
                           <button onclick="performScan()" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none">
                               Cek
                           </button>
                       </div>
                   </div>

                   <!-- Scan Result Display (Initially Hidden) -->
                   <div id="scanResult" class="hidden text-left bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900" id="resName"> Nama Aset </h4>
                                <p class="text-sm text-gray-500" id="resCode"> CODE </p>
                                <p class="text-xs text-gray-400 mt-1" id="resLocation"> Lokasi </p>
                            </div>
                            <span id="resStatus" class="px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-800">Available</span>
                        </div>

                        <div class="mt-4 border-t pt-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Jadwal Peminjaman Aktif</p>
                            <ul id="resSchedule" class="text-sm space-y-1">
                                <!-- Ajax populated -->
                            </ul>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <button id="btnBookNow" class="flex-1 bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 text-sm font-bold transition">
                                Pinjam Sekarang
                            </button>
                            <button onclick="resetScanner()" class="bg-gray-200 text-gray-800 py-2 px-4 rounded-md hover:bg-gray-300 text-sm font-bold transition">
                                Scan Lagi
                            </button>
                        </div>
                   </div>

                   <button onclick="closeScanner()" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:text-sm">
                       Tutup
                   </button>
               </div>
           </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
    let html5QrcodeScanner = null;

    // ... existing booking modal functions ...

    function openBookingModal(assetName, highlightCode = null) {
        document.getElementById('bookingModal').classList.remove('hidden');
        document.getElementById('modalAssetName').innerText = assetName;
        document.getElementById('modalLoading').classList.remove('hidden');
        document.getElementById('modalContent').classList.add('hidden');

        // Fetch Details
        fetch(`{{ route('user.lending.group_details') }}?nama_aset=${encodeURIComponent(assetName)}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalLoading').classList.add('hidden');
                document.getElementById('modalContent').classList.remove('hidden');
                const container = document.getElementById('unitsContainer');
                container.innerHTML = '';

                if(data.assets.length === 0) {
                    container.innerHTML = '<p class="col-span-2 text-center text-gray-500">Tidak ada unit tersedia.</p>';
                    return;
                }

                // Flag to check if we found the highlighted asset
                let foundHighlight = false;

                data.assets.forEach(asset => {
                    let statusClass = asset.status_peminjaman === 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                    
                    // Highlight logic
                    let cardClass = "border rounded-lg p-4 hover:shadow-md transition bg-gray-50";
                    let extraAttributes = "";
                    
                    if(highlightCode && asset.kode_aset === highlightCode) {
                        cardClass = "border-2 border-indigo-500 rounded-lg p-4 shadow-lg bg-indigo-50 ring-2 ring-indigo-200 z-10 relative";
                        foundHighlight = true;
                        extraAttributes = 'id="highlighted-card"';
                    }

                    // Build Booking List
                    let bookingsHtml = '';
                    if(asset.bookings && asset.bookings.length > 0) {
                        bookingsHtml = '<div class="mt-2 text-xs text-gray-500 border-t pt-2">';
                        bookingsHtml += '<p class="font-semibold mb-1">Jadwal Terisi:</p>';
                        asset.bookings.forEach(b => {
                            // Format time to HH:MM if it has seconds
                            let start = b.jam_pinjam.length > 5 ? b.jam_pinjam.substring(0, 5) : b.jam_pinjam;
                            let end = b.jam_kembali.length > 5 ? b.jam_kembali.substring(0, 5) : b.jam_kembali;
                            bookingsHtml += `<div class="flex justify-between"><span>${b.tanggal_pinjam} ${start}</span> <span class="mx-1 text-gray-400">s/d</span> <span>${b.tanggal_kembali} ${end}</span></div>`;
                        });
                        bookingsHtml += '</div>';
                    } else {
                        bookingsHtml = '<div class="mt-2 text-xs text-green-600 border-t pt-2">Belum ada booking aktif kedepan.</div>';
                    }

                    const card = `
                        <div ${extraAttributes} class="${cardClass}">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-bold text-gray-800">${asset.kode_aset}</h4>
                                    <span class="text-xs text-gray-500">${asset.location ? asset.location.nama_lokasi : '-'}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-xs font-semibold ${statusClass}">
                                    ${asset.status_peminjaman}
                                </span>
                            </div>
                            ${bookingsHtml}
                            <button onclick='openFormModal(${asset.id}, "${asset.nama_aset}", "${asset.kode_aset}", ${JSON.stringify(asset.bookings)})' 
                                    class="mt-3 w-full bg-white border border-indigo-500 text-indigo-600 hover:bg-indigo-600 hover:text-white text-xs font-bold py-2 rounded transition-colors">
                                Pilih Unit Ini
                            </button>
                        </div>
                    `;
                    container.innerHTML += card;
                });

                // Scroll to highlighted element
                if(foundHighlight) {
                    setTimeout(() => {
                        const el = document.getElementById('highlighted-card');
                        if(el) {
                            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }, 100);
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('modalLoading').classList.add('hidden');
                alert('Gagal memuat data.');
            });
    }

    function closeBookingModal() {
        document.getElementById('bookingModal').classList.add('hidden');
    }

    // Store bookings globally for validation
    let currentAssetBookings = [];

    function openFormModal(id, name, code, bookings = []) {
        document.getElementById('formModal').classList.remove('hidden');
        document.getElementById('formAssetId').value = id;
        document.getElementById('formAssetName').innerText = name;
        document.getElementById('formAssetCode').innerText = code;
        
        // Store bookings for this specific asset
        currentAssetBookings = bookings || [];
    }

    function closeFormModal() {
        document.getElementById('formModal').classList.add('hidden');
        currentAssetBookings = []; // Clear
    }

    // Validation Check on Form Submit
    document.querySelector('#formModal form').addEventListener('submit', function(e) {
        const startDate = document.querySelector('input[name="tanggal_pinjam"]').value;
        const startTime = document.querySelector('input[name="jam_pinjam"]').value;
        const endDate = document.querySelector('input[name="tanggal_kembali"]').value;
        const endTime = document.querySelector('input[name="jam_kembali"]').value;

        if(!startDate || !startTime || !endDate || !endTime) return; // Let default required handle it

        const start = new Date(`${startDate}T${startTime}`);
        const end = new Date(`${endDate}T${endTime}`);

        if(end <= start) {
            e.preventDefault();
            alert('Waktu kembali harus setelah waktu pinjam.');
            return;
        }

        // Check Overlap
        let overlap = false;
        for(let booking of currentAssetBookings) {
             // Parse Booking Times (Assuming YYYY-MM-DD and HH:MM)
             // Handle simplistic YYYY-MM-DD HH:mm:ss if coming from DB
             let bStartStr = `${booking.tanggal_pinjam}T${booking.jam_pinjam}`;
             let bEndStr = `${booking.tanggal_kembali}T${booking.jam_kembali}`;
             
             // Fix formatting if necessary (if DB sends HH:MM:SS, it works with T)
             // If DB sends just HH:MM, it also works.
             
             let bStart = new Date(bStartStr);
             let bEnd = new Date(bEndStr);

             // Overlap Condition: (StartA < EndB) and (EndA > StartB)
             if (start < bEnd && end > bStart) {
                 overlap = true;
                 break;
             }
        }

        if(overlap) {
            e.preventDefault();
            alert('Jadwal bentrok! Aset ini sudah dipinjam pada rentang waktu tersebut. Silakan pilih waktu lain.');
        }
    });

    // --- Scanner Logic ---

    function openScanner() {
        document.getElementById('scannerModal').classList.remove('hidden');
        resetScanner();
    }

    function closeScanner() {
        document.getElementById('scannerModal').classList.add('hidden');
        stopScanner();
    }

    function resetScanner() {
        document.getElementById('scanInput').value = '';
        document.getElementById('scanResult').classList.add('hidden');
        document.getElementById('manualInputSection').classList.remove('hidden');
        startScanner();
    }

    function startScanner() {
        document.getElementById('reader').style.display = 'block';
        
        if(html5QrcodeScanner) {
            // Already running
            return;
        }

        html5QrcodeScanner = new Html5Qrcode("reader");
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        html5QrcodeScanner.start({ facingMode: "environment" }, config, onScanSuccess, onScanFailure)
        .catch(err => {
            console.error("Error starting scanner", err);
            document.getElementById('reader').style.display = 'none';
        });
    }

    function stopScanner() {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.stop().then(ignore => {
                html5QrcodeScanner.clear();
                html5QrcodeScanner = null;
                document.getElementById('reader').style.display = 'none';
            }).catch(err => {
                console.error("Failed to stop scanner", err);
            });
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        stopScanner();
        document.getElementById('scanInput').value = decodedText;
        performScan();
    }

    function onScanFailure(error) {
        // console.warn(`Code scan error = ${error}`);
    }

    function performScan() {
        let code = document.getElementById('scanInput').value;
        if(!code) return;
        
        code = code.toUpperCase().trim();

        fetch(`{{ route('user.lending.check') }}?qr_code=${encodeURIComponent(code)}`)
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    // Hide Scanner & Input
                    document.getElementById('reader').style.display = 'none';
                    document.getElementById('manualInputSection').classList.add('hidden');
                    
                    // Show Result
                    const resDiv = document.getElementById('scanResult');
                    resDiv.classList.remove('hidden');

                    document.getElementById('resName').innerText = data.asset.nama_aset;
                    document.getElementById('resCode').innerText = data.asset.kode_aset;
                    document.getElementById('resLocation').innerText = data.asset.location ? data.asset.location.nama_lokasi : 'Lokasi tidak diketahui';
                    
                    const statusEl = document.getElementById('resStatus');
                    if(data.asset.status_peminjaman === 'tersedia') {
                        statusEl.className = "px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-800";
                        statusEl.innerText = "Tersedia";
                        document.getElementById('btnBookNow').disabled = false;
                        document.getElementById('btnBookNow').classList.remove('opacity-50', 'cursor-not-allowed');
                    } else {
                        statusEl.className = "px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-800";
                        statusEl.innerText = "Tidak Tersedia";
                        document.getElementById('btnBookNow').disabled = true;
                        document.getElementById('btnBookNow').classList.add('opacity-50', 'cursor-not-allowed');
                    }

                    // Schedule
                    const scheduleList = document.getElementById('resSchedule');
                    scheduleList.innerHTML = '';
                    if(data.bookings && data.bookings.length > 0) {
                        data.bookings.forEach(b => {
                            const li = document.createElement('li');
                            li.className = "text-gray-600 flex justify-between";
                            li.innerHTML = `<span>${b.tanggal_pinjam}</span> <span class="text-gray-400">s/d</span> <span>${b.tanggal_kembali}</span>`;
                            scheduleList.appendChild(li);
                        });
                    } else {
                        scheduleList.innerHTML = '<li class="text-green-600 italic">Tidak ada jadwal aktif.</li>';
                    }

                    // Setup Book Button
                    document.getElementById('btnBookNow').onclick = function() {
                        closeScanner();
                        // Instead of opening grouping modal, maybe open form modal directly?
                        // But user might want to see grouping modal to compare units?
                        // Let's stick to openFormModal directly for exact asset match.
                        openFormModal(data.asset.id, data.asset.nama_aset, data.asset.kode_aset, data.bookings || []);
                    };

                } else {
                    alert(data.message || 'Aset tidak ditemukan');
                    resetScanner(); // Restart scanner
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan saat memproses scan.');
                resetScanner();
            });
    }

    // Add Enter key support for scanner
    document.getElementById('scanInput').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            performScan();
        }
    });
    </script>
@endsection
