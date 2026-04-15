<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Biodata - SPP App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-slate-800 text-white flex-shrink-0 hidden md:block">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-8 text-center">SPP App</h2>
                <div class="flex items-center gap-3 mb-6 p-3 bg-slate-700 rounded-lg">
                    <img src="{{ $student->image ? asset('storage/'.$student->image) : 'https://ui-avatars.com/api/?name='.urlencode($student->name) }}" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-sm truncate">{{ $student->name }}</p>
                        <p class="text-xs text-slate-300">{{ $student->email }}</p>
                    </div>
                </div>
                <nav>
                    <a href="{{ route('student.dashboard') }}" class="block py-3 px-4 hover:bg-slate-700 rounded mb-2 transition">
                        <i class="fas fa-home mr-2"></i> Dashboard
                    </a>
                    <a href="{{ route('student.profile.edit') }}" class="block py-3 px-4 bg-slate-700 rounded mb-2 text-white font-medium">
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
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
            @endif

            <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-sm">
                <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-user-circle text-blue-500 mr-2"></i> Edit Biodata Siswa
                </h1>

                <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Grid 2 Kolom -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $student->email) }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. Handphone</label>
                            <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <!-- Password Baru (Opsional) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Kosongkan jika tidak ingin ganti)</label>
                            <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Konfirmasi Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <hr class="my-6">

                    <!-- Upload Foto -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                        <div class="flex items-center gap-4">
                            <img src="{{ $student->image ? asset('storage/'.$student->image) : 'https://ui-avatars.com/api/?name='.urlencode($student->name) }}" class="w-16 h-16 rounded-full object-cover border">
                            <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Upload Scan Ijazah -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Scan Ijazah</label>
                        <div class="flex items-center gap-4">
                            @if($student->scanijazah)
                                <a href="{{ asset('storage/'.$student->scanijazah) }}" target="_blank" class="text-blue-600 underline text-sm">Lihat File Saat Ini</a>
                            @else
                                <span class="text-gray-400 text-sm italic">Belum ada file</span>
                            @endif
                            <input type="file" name="scanijazah" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        @error('scanijazah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tombol Submit -->
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('student.dashboard') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">Batal</a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition shadow">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>