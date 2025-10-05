<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BMKG PTK System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-blue-600 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Dashboard Admin BMKG PTK System</h1>
                <div>
                    <span class="mr-4">Selamat datang, {{ Auth::user()->name }} (Admin)</span>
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
                        :class="activeTab === 'pengajuan' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Pengajuan</button></li>
                <li class="mr-2"><button @click="activeTab = 'panduan'"
                        :class="activeTab === 'panduan' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Panduan</button></li>
                <li class="mr-2"><button @click="activeTab = 'pembayaran'"
                        :class="activeTab === 'pembayaran' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Pembayaran</button></li>
                <li class="mr-2"><button @click="activeTab = 'upload'"
                        :class="activeTab === 'upload' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Upload File</button></li>
                <li class="mr-2"><button @click="activeTab = 'arsip'"
                        :class="activeTab === 'arsip' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Arsip</button></li>
                <li class="mr-2"><button @click="activeTab = 'pengguna'"
                        :class="activeTab === 'pengguna' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-t-lg font-medium">Pengguna</button></li>
            </ul>
        </div>

        <!-- Tab Contents -->
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Tab 1: Manajemen Pengajuan -->
            <div x-show="activeTab === 'pengajuan'">
                <h2 class="text-xl font-bold mb-4">Manajemen Pengajuan</h2>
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
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Judul</th>
                                <th class="px-4 py-2 border">User </th>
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
                                    <td class="px-4 py-2 border">{{ $pengajuan->user->name }}</td>
                                    <td class="px-4 py-2 border">
                                        <span
                                            class="px-2 py-1 rounded text-xs bg-{{ $pengajuan->status == 'pending' ? 'yellow' : ($pengajuan->status == 'verified' ? 'blue' : ($pengajuan->status == 'rejected' ? 'red' : 'green')) }}-200">
                                            {{ ucfirst($pengajuan->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border">{{ $pengajuan->tanggal_pengajuan->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-2 border">
                                        @if ($pengajuan->status == 'pending')
                                            <form method="POST" action="{{ route('pengajuan.verify', $pengajuan) }}"
                                                class="inline">
                                                @csrf
                                                <select name="status" class="mr-1 p-1 border">
                                                    <option value="verified">Terima</option>
                                                    <option value="rejected">Tolak</option>
                                                </select>
                                                <input type="text" name="alasan" placeholder="Alasan tolak"
                                                    class="mr-1 p-1 border w-32">
                                                <button type="submit"
                                                    class="bg-blue-500 text-white px-2 py-1 rounded">Verifikasi</button>
                                            </form>
                                        @endif
                                        @if ($pengajuan->file_surat)
                                            <br><a href="{{ Storage::url($pengajuan->file_surat) }}" target="_blank"
                                                class="text-blue-500">Download Surat</a>
                                        @endif
                                        @if ($pengajuan->alasan_tolak)
                                            <br><small class="text-red-500">Alasan:
                                                {{ $pengajuan->alasan_tolak }}</small>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Manajemen Panduan -->
            <div x-show="activeTab === 'panduan'">
                <h2 class="text-xl font-bold mb-4">Manajemen Panduan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded">
                        <h3 class="font-bold mb-2">Tambah Panduan Baru</h3>
                        <form method="POST" action="{{ route('panduan.store') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="text" name="judul" placeholder="Judul"
                                class="w-full p-2 border mb-2 rounded" required value="{{ old('judul') }}">
                            <textarea name="isi" placeholder="Isi Panduan" class="w-full p-2 border mb-2 rounded" rows="4" required>{{ old('isi') }}</textarea>
                            <input type="file" name="file_panduan" class="w-full p-2 border mb-2 rounded">
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Tambah</button>
                        </form>
                    </div>
                    <div>
                        <h3 class="font-bold mb-2">Daftar Panduan</h3>
                        @foreach ($panduans as $panduan)
                            <div class="border p-3 mb-3 rounded">
                                <h4 class="font-bold">{{ $panduan->judul }}</h4>
                                <p>{{ Str::limit($panduan->isi, 100) }}</p>
                                @if ($panduan->file_panduan)
                                    <a href="{{ Storage::url($panduan->file_panduan) }}" target="_blank"
                                        class="text-blue-500">Download File</a>
                                @endif
                                <form method="POST" action="{{ route('panduan.update', $panduan) }}" class="mt-2"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="text" name="judul" value="{{ $panduan->judul }}"
                                        class="p-1 border mr-1 w-32" required>
                                    <textarea name="isi" class="p-1 border mr-1 w-64" rows="2" required>{{ $panduan->isi }}</textarea>
                                    <input type="file" name="file_panduan" class="p-1 border mr-1">
                                    <button type="submit"
                                        class="bg-yellow-500 text-white px-2 py-1 rounded">Update</button>
                                </form>
                                <form method="POST" action="{{ route('panduan.destroy', $panduan) }}"
                                    class="inline mt-1">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded"
                                        onclick="return confirm('Hapus?')">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Tab 3: Manajemen Pembayaran -->
            <div x-show="activeTab === 'pembayaran'">
                <h2 class="text-xl font-bold mb-4">Manajemen Pembayaran</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">Pengajuan ID</th>
                                <th class="px-4 py-2 border">User </th>
                                <th class="px-4 py-2 border">Status Pembayaran</th>
                                <th class="px-4 py-2 border">Nominal</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans->whereIn('status', ['verified', 'paid']) as $pengajuan)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $pengajuan->id }}</td>
                                    <td class="px-4 py-2 border">{{ $pengajuan->user->name }}</td>
                                    <td class="px-4 py-2 border">
                                        <span
                                            class="px-2 py-1 rounded text-xs bg-{{ $pengajuan->pembayaran->status == 'pending' ? 'yellow' : ($pengajuan->pembayaran->status == 'verified' ? 'green' : 'red') }}-200">
                                            {{ ucfirst($pengajuan->pembayaran->status ?? 'Belum') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border">Rp
                                        {{ number_format($pengajuan->pembayaran->nominal ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 border">
                                        @if ($pengajuan->status == 'verified' && !$pengajuan->pembayaran->file_ebilling)
                                            <form method="POST"
                                                action="{{ route('pembayaran.upload-ebilling', $pengajuan) }}"
                                                enctype="multipart/form-data" class="inline">
                                                @csrf
                                                <input type="file" name="file_ebilling" class="mr-1 p-1 border"
                                                    required>
                                                <input type="number" name="nominal" placeholder="Nominal"
                                                    class="mr-1 p-1 border" required>
                                                <button type="submit"
                                                    class="bg-green-500 text-white px-2 py-1 rounded">Upload
                                                    E-Billing</button>
                                            </form>
                                        @endif
                                        @if ($pengajuan->pembayaran->file_bukti)
                                            <br><a href="{{ Storage::url($pengajuan->pembayaran->file_bukti) }}"
                                                target="_blank" class="text-blue-500">Download Bukti</a>
                                        @endif
                                        @if ($pengajuan->pembayaran->status == 'pending' && $pengajuan->pembayaran->file_bukti)
                                            <form method="POST"
                                                action="{{ route('pembayaran.verify', $pengajuan->pembayaran) }}"
                                                class="inline mt-1">
                                                @csrf
                                                <select name="status" class="mr-1 p-1 border">
                                                    <option value="verified">Verifikasi</option>
                                                    <option value="rejected">Tolak</option>
                                                </select>
                                                <input type="file" name="file_verifikasi" class="mr-1 p-1 border"
                                                    placeholder="File Verifikasi (opsional)">
                                                <button type="submit"
                                                    class="bg-blue-500 text-white px-2 py-1 rounded">Verifikasi</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 4: Upload Data/File -->
            <div x-show="activeTab === 'upload'">
                <h2 class="text-xl font-bold mb-4">Upload Data/File Hasil</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">Pengajuan ID</th>
                                <th class="px-4 py-2 border">Judul</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans->where('status', 'paid') as $pengajuan)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $pengajuan->id }}</td>
                                    <td class="px-4 py-2 border">{{ $pengajuan->judul }}</td>
                                    <td class="px-4 py-2 border">{{ ucfirst($pengajuan->status) }}</td>
                                    <td class="px-4 py-2 border">
                                        <form method="POST" action="{{ route('file-upload.store', $pengajuan) }}"
                                            enctype="multipart/form-data" class="inline">
                                            @csrf
                                            <input type="text" name="nama_file" placeholder="Nama File"
                                                class="mr-1 p-1 border w-32" required>
                                            <input type="file" name="path_file" class="mr-1 p-1 border" required>
                                            <textarea name="deskripsi" placeholder="Deskripsi" class="mr-1 p-1 border w-64" rows="1"></textarea>
                                            <button type="submit"
                                                class="bg-green-500 text-white px-2 py-1 rounded">Upload</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 5: Manajemen Pengarsipan -->
            <div x-show="activeTab === 'arsip'">
                <h2 class="text-xl font-bold mb-4">Manajemen Arsip (Riwayat Lengkap)</h2>
                <form method="POST" action="{{ route('arsip.filter') }}" class="mb-4 p-4 bg-gray-50 rounded">
                    @csrf
                    <label>Filter:</label>
                    <select name="filter_type" class="mr-2 p-1 border">
                        <option value="harian">Harian</option>
                        <option value="bulanan">Bulanan</option>
                        <option value="tahunan">Tahunan</option>
                    </select>
                    <input type="date" name="tanggal" class="mr-2 p-1 border"
                        @if (old('filter_type') != 'tahunan') required @endif>
                    <input type="number" name="tahun" placeholder="Tahun" class="mr-2 p-1 border" min="2000"
                        max="2100" @if (old('filter_type') == 'tahunan') required @endif>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded">Filter</button>
                </form>
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Judul</th>
                                <th class="px-4 py-2 border">User </th>
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Riwayat</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
