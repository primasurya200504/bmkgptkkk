<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - BMKG PTK System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-600 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Dashboard User BMKG PTK System</h1>
                <div>
                    <span class="mr-4">Selamat datang, {{ Auth::user()->name }} (User )</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 px-4" x-data="{ activeTab: 'pengajuan' }">
        <!-- Tab Navigation -->
        <div class="bg-white rounded-lg shadow mb-6">
            <ul class="flex flex-wrap border-b">
                <li class="mr-2"><button @click="activeTab = 'pengajuan'"
                        :class="activeTab === 'pengajuan' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Pengajuan Saya</button></li>
                <li class="mr-2"><button @click="activeTab = 'panduan'"
                        :class="activeTab === 'panduan' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Panduan</button></li>
                <li class="mr-2"><button @click="activeTab = 'pembayaran'"
                        :class="activeTab === 'pembayaran' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Pembayaran & Bukti</button></li>
                <li class="mr-2"><button @click="activeTab = 'download'"
                        :class="activeTab === 'download' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Download Hasil</button></li>
            </ul>
        </div>

        <!-- Tab Contents -->
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Tab 1: Pengajuan Saya -->
            <div x-show="activeTab === 'pengajuan'">
                <h2 class="text-xl font-bold mb-4">Pengajuan Data Saya</h2>
                @if (session('success'))
                    <div class="bg-green-100 p-4 rounded mb-4">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 p-4 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <!-- Form Ajukan Baru -->
                <div class="bg-gray-50 p-4 rounded mb-6">
                    <h3 class="font-bold mb-2">Ajukan Pengajuan Baru</h3>
                    <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="judul" placeholder="Judul Pengajuan"
                            class="w-full p-2 border mb-2 rounded" required value="{{ old('judul') }}">
                        <textarea name="deskripsi" placeholder="Deskripsi" class="w-full p-2 border mb-2 rounded" rows="3" required>{{ old('deskripsi') }}</textarea>
                        <input type="date" name="tanggal_pengajuan" class="w-full p-2 border mb-2 rounded" required
                            value="{{ old('tanggal_pengajuan') }}">
                        <input type="file" name="file_surat" class="w-full p-2 border mb-2 rounded">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Ajukan</button>
                    </form>
                </div>
                <!-- Daftar Pengajuan -->
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Judul</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans as $pengajuan)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $pengajuan->id }}</td>
                                    <td class="px-4 py-2 border">{{ $pengajuan->judul }}</td>
                                    <td class="px-4 py-2 border">
                                        <span
                                            class="px-2 py-1 rounded text-xs bg-{{ $pengajuan->status == 'pending' ? 'yellow' : ($pengajuan->status == 'verified' ? 'blue' : ($pengajuan->status == 'rejected' ? 'red' : 'green')) }}-200">
                                            {{ ucfirst($pengajuan->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border">{{ $pengajuan->tanggal_pengajuan->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-2 border">
                                        @if ($pengajuan->status == 'rejected')
                                            <form method="POST" action="{{ route('pengajuan.resubmit', $pengajuan) }}"
                                                enctype="multipart/form-data" class="inline">
                                                @csrf
                                                <input type="file" name="file_surat" class="mr-1 p-1 border"
                                                    required>
                                                <button type="submit"
                                                    class="bg-yellow-500 text-white px-2 py-1 rounded">Resubmit</button>
                                            </form>
                                        @endif
                                        @if ($pengajuan->alasan_tolak)
                                            <br><small class="text-red-500">Alasan Tolak:
                                                {{ $pengajuan->alasan_tolak }}</small>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Panduan -->
            <div x-show="activeTab === 'panduan'">
                <h2 class="text-xl font-bold mb-4">Panduan Pengajuan</h2>
                @foreach ($panduans as $panduan)
                    <div class="border p-4 mb-4 rounded">
                        <h3 class="font-bold">{{ $panduan->judul }}</h3>
                        <p class="mb-2">{{ $panduan->isi }}</p>
                        @if ($panduan->file_panduan)
                            <a href="{{ Storage::url($panduan->file_panduan) }}" target="_blank"
                                class="text-blue-500">Download Panduan PDF</a>
                        @endif
                    </div>
                @endforeach
                @if ($panduans->isEmpty())
                    <p class="text-gray-500">Tidak ada panduan saat ini.</p>
                @endif
            </div>

            <!-- Tab 3: Pembayaran & Upload Bukti -->
            <div x-show="activeTab === 'pembayaran'">
                <h2 class="text-xl font-bold mb-4">Pembayaran & Upload Bukti</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">Pengajuan ID</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">E-Billing</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans->where('status', 'paid') as $pengajuan)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $pengajuan->id }}</td>
                                    <td class="px-4 py-2 border">{{ ucfirst($pengajuan->status) }}</td>
                                    <td class="px-4 py-2 border">
                                        @if ($pengajuan->pembayaran && $pengajuan->pembayaran->file_ebilling)
                                            <a href="{{ Storage::url($pengajuan->pembayaran->file_ebilling) }}"
                                                target="_blank" class="text-blue-500">Download E-Billing (Rp
                                                {{ number_format($pengajuan->pembayaran->nominal, 0, ',', '.') }})</a>
                                        @else
                                            <span class="text-gray-500">Menunggu E-Billing dari Admin</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border">
                                        @if ($pengajuan->status == 'paid' && !$pengajuan->pembayaran->file_bukti)
                                            <form method="POST"
                                                action="{{ route('pembayaran.upload-bukti', $pengajuan) }}"
                                                enctype="multipart/form-data" class="inline">
                                                @csrf
                                                <input type="file" name="file_bukti" class="mr-1 p-1 border"
                                                    required accept="image/*,application/pdf">
                                                <button type="submit"
                                                    class="bg-blue-500 text-white px-2 py-1 rounded">Upload
                                                    Bukti</button>
                                            </form>
                                        @elseif($pengajuan->pembayaran->file_bukti)
                                            <span class="text-green-500">Bukti Terupload, Menunggu Verifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 4: Download Hasil -->
            <div x-show="activeTab === 'download'">
                <h2 class="text-xl font-bold mb-4">Download Hasil Pengajuan</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">Pengajuan ID</th>
                                <th class="px-4 py-2 border">Judul</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">File Hasil</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans->where('status', 'completed') as $pengajuan)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $pengajuan->id }}</td>
                                    <td class="px-4 py-2 border">{{ $pengajuan->judul }}</td>
                                    <td class="px-4 py-2 border">
                                        <span class="px-2 py-1 rounded text-xs bg-green-200">Selesai</span>
                                    </td>
                                    <td class="px-4 py-2 border">
                                        @foreach ($pengajuan->fileUploads as $file)
                                            <p class="text-sm">{{ $file->nama_file }} -
                                                {{ $file->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-2 border">
                                        @foreach ($pengajuan->fileUploads as $file)
                                            <a href="{{ route('file-upload.download', $file) }}"
                                                class="text-blue-500 mr-2 block">Download {{ $file->nama_file }}</a>
                                        @endforeach
                                        @if ($pengajuan->fileUploads->isEmpty())
                                            <span class="text-gray-500">Tidak ada file hasil.</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($pengajuans->where('status', 'completed')->isEmpty())
                    <p class="text-gray-500 mt-4">Belum ada hasil pengajuan yang selesai.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2024 BMKG PTK System. All rights reserved.</p>
    </footer>
</body>

</html>
