<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- Sidebar Mobile / Header -->
        <header class="bg-white shadow p-4 flex justify-between items-center md:hidden">
            <h1 class="font-bold text-lg text-gray-800">SPP App</h1>
            <button id="menu-btn" class="text-gray-600 focus:outline-none">
                <i class="fas fa-bars fa-lg"></i>
            </button>
        </header>

        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-slate-800 text-white flex-shrink-0 hidden md:block" id="sidebar">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-8 text-center">SPP App</h2>
                <div class="flex items-center gap-3 mb-6 p-3 bg-slate-700 rounded-lg">
                    <img src="{{ $student->image ? asset('storage/'.$student->image) : 'https://ui-avatars.com/api/?name='.urlencode($student->name) }}" 
                         class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-sm truncate">{{ $student->name }}</p>
                        <p class="text-xs text-slate-300 truncate">{{ $student->email }}</p>
                    </div>
                </div>
                <nav>
                    <a href="{{ route('student.dashboard') }}" class="block py-3 px-4 bg-slate-700 rounded mb-2 text-white font-medium">
                        <i class="fas fa-home mr-2"></i> Dashboard
                    </a>
                    <a href="{{ route('student.profile.edit') }}" class="block py-3 px-4 hover:bg-slate-700 rounded mb-2 text-white transition">
                    <i class="fas fa-user-edit mr-2"></i> Edit Biodata
                    </a>
                    <form action="{{ route('student.logout') }}" method="POST">
                        @csrf
                        <button class="w-full text-left py-3 px-4 hover:bg-slate-700 rounded text-red-400 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 overflow-y-auto">
            
            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl p-6 text-white mb-8 shadow-lg">
                <h1 class="text-2xl font-bold mb-2">Halo, {{ $student->name }} 👋</h1>
                <p class="opacity-90">Kelola pembayaran SPP Anda dengan mudah dan cepat.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <!-- Status Pembayaran Terakhir -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-gray-500 text-sm font-medium uppercase">Status Terakhir</h3>
                        <div class="p-2 bg-blue-100 rounded-full text-blue-600">
                            <i class="fas fa-history"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-800">
                        @if($lastTransaction)
                            {{ ucfirst($lastTransaction->status) }}
                        @else
                            Belum Ada Tagihan
                        @endif
                    </div>
                    <p class="text-sm text-gray-400 mt-2">
                        @if($lastTransaction)
                            Update: {{ $lastTransaction->created_at->format('d M Y') }}
                        @endif
                    </p>
                </div>

                <!-- Total Tagihan Pending -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-gray-500 text-sm font-medium uppercase">Tagihan Pending</h3>
                        <div class="p-2 bg-red-100 rounded-full text-red-600">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-800">
                        Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                    </div>
                    <p class="text-sm text-gray-400 mt-2">Menunggu verifikasi admin</p>
                </div>

                 <!-- Status Akun -->
                 <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-gray-500 text-sm font-medium uppercase">Jumlah Transaksi</h3>
                        <div class="p-2 bg-green-100 rounded-full text-green-600">
                            <i class="fas fa-list"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-800">
                        {{ $transactions->count() }}
                    </div>
                    <p class="text-sm text-gray-400 mt-2">Total riwayat pembayaran</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Form Pembayaran -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-paper-plane text-blue-500 mr-2"></i> Upload Bukti Bayar
                    </h2>
                    <form action="{{ route('student.pay') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Amount -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar (Rp)</label>
                            <input type="number" name="amount" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 150000" required>
                        </div>

                        <!-- Metode -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                            <select name="payment_method" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="transfer">Transfer Bank</option>
                                <option value="ewallet">E-Wallet (OVO/Gopay/Dana)</option>
                                <option value="cash">Cash (Bayar Langsung)</option>
                            </select>
                        </div>

                        <!-- Upload Bukti -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Transfer</label>
                            <input type="file" name="payment_proof" class="w-full px-4 py-2 border rounded-lg bg-gray-50" required>
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Max 2MB)</p>
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                            <textarea name="notes" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Nomor referensi, dll..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>

                <!-- Riwayat Transaksi (Tabel Sederhana) -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Riwayat Transaksi</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-sm text-gray-500 border-b">
                                    <th class="pb-3">Tanggal</th>
                                    <th class="pb-3">Jumlah</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @forelse($transactions as $trx)
                                    <tr class="border-b last:border-0 hover:bg-gray-50">
                                        <td class="py-3 text-gray-600">{{ $trx->created_at->format('d M Y') }}</td>
                                        <td class="py-3 font-medium">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                        <td class="py-3">
                                            @if($trx->status == 'pending')
                                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">Pending</span>
                                            @elseif($trx->status == 'approved')
                                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Lunas</span>
                                            @else
                                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-6 text-center text-gray-400">Belum ada riwayat transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Script Toggle Mobile Menu -->
    <script>
        const btn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        btn.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
        });
    </script>
</body>
</html>