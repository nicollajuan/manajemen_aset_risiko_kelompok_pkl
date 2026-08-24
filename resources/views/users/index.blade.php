<x-app-layout>
    <!-- STYLING SELECT2 SIMMAGANG -->
    <style>
        .select2-container--default .select2-selection--single {
            height: 34px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
            color: #374151 !important;
            padding-left: 10px !important;
            font-size: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
            right: 6px !important;
        }
        .select2-dropdown {
            border: 1px solid #d1d5db !important;
            border-radius: 4px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
            font-size: 12px !important;
            z-index: 99999 !important;
        }
        .select2-search--dropdown {
            padding: 5px 6px !important;
        }
        .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db !important;
            border-radius: 3px !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
            outline: none !important;
        }
        .select2-results__options {
            max-height: 200px !important;
            overflow-y: auto !important;
        }
        .select2-results__option {
            padding: 6px 10px !important;
            font-size: 12px !important;
            color: #1f2937 !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected],
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
    </style>

    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4">
        
        <!-- Header Judul Hijau & Breadcrumb Formal -->
        <div>
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">
                Sistem Informasi Manajemen Pengguna (User Management)
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-4 py-2.5 rounded border border-gray-200 shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#159a48] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-500">Pengaturan</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Manajemen Pengguna</span>
            </nav>
        </div>

        {{-- Flash Message Success --}}
        @if(session('success'))
            <div id="user-flash-box" class="p-3 bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs rounded flex items-center justify-between font-medium transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeUserFlash()" class="text-emerald-700 hover:text-emerald-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        {{-- Flash Message Error --}}
        @if(session('error'))
            <div id="user-error-flash" class="p-3 bg-red-50 border border-red-300 text-red-950 text-xs rounded font-medium">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- CARDS RINGKASAN STATISTIK PENGGUNA -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Akun Terdaftar</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ method_exists($users, 'total') ? $users->total() : $users->count() }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tim SPBE (Admin)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $users->where('role', 'admin')->count() }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Unit Kerja (User)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $users->where('role', 'user')->count() }}</p>
            </div>
        </div>

        <!-- PANEL UTAMA -->
        <div class="bg-white border border-gray-200 rounded p-5 space-y-4 shadow-2xs">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 gap-2">
                <h2 class="text-base font-semibold text-[#20b2aa]">
                    Daftar Pengguna Pengelola SPBE
                </h2>
                <button type="button" onclick="openAddUserModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-3.5 py-1.5 rounded text-xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 shadow-xs cursor-pointer">
                    + Tambah Pengguna Baru
                </button>
            </div>

            <!-- FILTER & SEARCH BAR -->
            <div class="space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-gray-700 font-medium mb-1">Filter Role Pengguna</label>
                        <select id="userRoleFilter" class="searchable-select w-full text-xs">
                            <option value="">-- Semua Role --</option>
                            <option value="admin">Admin (Tim SPBE)</option>
                            <option value="user">User (Unit Kerja)</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 items-center w-full pt-1">
                    <div class="flex-1 min-w-[200px] flex items-center">
                        <input type="text" id="searchInput" onkeyup="searchUserTable()" placeholder="Ketik Data Yang Anda Cari..." class="w-full text-xs rounded-l border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] focus:outline-none transition">
                        <button type="button" onclick="searchUserTable()" title="Cari Pengguna" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white px-3.5 py-2 text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetUserFilter()" title="Segarkan Pencarian" class="bg-[#f59e0b] hover:bg-[#d97706] text-white px-3.5 py-2 rounded-r text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TABEL DATA PENGGUNA -->
            <div class="overflow-x-auto rounded border border-gray-300 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-300">
                    <thead class="bg-white text-gray-900 font-bold border-b border-gray-300">
                        <tr>
                            <th class="p-2.5 w-10 text-center border-r border-gray-300">No.</th>
                            <th class="p-2.5 w-32 border-r border-gray-300">Username / ID</th>
                            <th class="p-2.5 border-r border-gray-300">Nama Lengkap</th>
                            <th class="p-2.5 border-r border-gray-300">Email</th>
                            <th class="p-2.5 w-44 border-r border-gray-300">Unit Kerja / OPD</th>
                            <th class="p-2.5 w-24 text-center border-r border-gray-300">Role</th>
                            <th class="p-2.5 w-24 text-center border-r border-gray-300">Status</th>
                            <th class="p-2.5 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($users as $u)
                            <tr class="user-row hover:bg-gray-50/80 transition-colors">
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">{{ $loop->iteration }}</td>
                                <td class="p-2.5 font-mono font-medium text-gray-900 border-r border-gray-200">{{ $u->username ?? '-' }}</td>
                                <td class="p-2.5 font-medium text-gray-900 border-r border-gray-200">{{ $u->name }}</td>
                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $u->email }}</td>
                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $u->unit_kerja ?? 'Tim SPBE' }}</td>
                                <td class="p-2.5 text-center border-r border-gray-200 text-gray-800 font-medium">
                                    {{ $u->role === 'admin' ? 'Admin' : 'User' }}
                                </td>
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    <span class="{{ $u->is_active ? 'text-emerald-700 font-semibold' : 'text-gray-400 font-medium' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-center whitespace-nowrap">
                                    <button type="button" onclick='openEditUserModal(@json($u))' class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2.5 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-6 text-center text-gray-400 italic">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="8" class="py-8 text-center text-gray-500 italic">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Pagination -->
            <div class="pt-2 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 gap-2">
                <div>
                    @if(method_exists($users, 'firstItem'))
                        Menampilkan {{ $users->firstItem() ?? 0 }} sampai {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data
                    @else
                        Total Menampilkan {{ $users->count() }} data
                    @endif
                </div>
                <div>
                    @if(method_exists($users, 'links'))
                        {{ $users->links() }}
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL TAMBAH PENGGUNA BARU (RESPONSIF, CENTERED & SCROLLABLE) -->
    <div id="addUserModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 p-4 transition-opacity duration-200">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-2xl border border-gray-200 flex flex-col max-h-[85vh] overflow-hidden animate-fade-in my-auto">
            
            <!-- HEADER MODAL -->
            <div class="bg-gray-100 text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center flex-shrink-0">
                <span class="tracking-wide uppercase">Pendaftaran Akun Pengguna Unit Kerja</span>
                <button type="button" onclick="checkAddUserClose()" class="text-gray-400 hover:text-gray-700 font-bold text-base focus:outline-none cursor-pointer">✕</button>
            </div>
            
            <!-- FORM BODY (Scrollable Area) -->
            <form id="addUserForm" action="{{ route('users.store') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                
                <div class="p-5 space-y-3.5 text-xs text-gray-700 overflow-y-auto flex-1 sidebar-no-scrollbar">
                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Username / ID Unik <span class="text-red-500">*</span> :</label>
                        <input type="text" name="username" placeholder="Contoh: andi_diskominfo" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Nama Lengkap <span class="text-red-500">*</span> :</label>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap..." required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Email Resmi <span class="text-red-500">*</span> :</label>
                        <input type="email" name="email" placeholder="andi@kedirikota.go.id" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Unit Kerja / OPD <span class="text-red-500">*</span> :</label>
                        <input type="text" name="unit_kerja" placeholder="Contoh: Diskominfo / Seksi Aplikasi" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Role Hak Akses <span class="text-red-500">*</span> :</label>
                        <select name="role" id="add_role_select" required class="searchable-select w-full text-xs">
                            <option value="user">User (Unit Kerja)</option>
                            <option value="admin">Admin (Tim Koordinasi SPBE)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Password Login <span class="text-red-500">*</span> :</label>
                        <div class="relative flex items-center">
                            <input type="password" name="password" id="add_password" required placeholder="Minimal 6 karakter..." class="w-full text-xs rounded border border-gray-300 px-3 py-2 pr-9 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                            <button type="button" onclick="togglePasswordVisibility('add_password', 'add_eye_icon')" class="absolute right-2.5 text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer">
                                <svg id="add_eye_icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FOOTER MODAL (Terkunci di Bawah) -->
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex justify-end gap-2 flex-shrink-0">
                    <button type="button" onclick="checkAddUserClose()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1.5 px-4 rounded text-xs transition cursor-pointer active:scale-95">Batal</button>
                    <button type="button" onclick="openConfirmSaveModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold py-1.5 px-4 rounded text-xs transition shadow-xs cursor-pointer active:scale-95">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENGGUNA (RESPONSIF, CENTERED & SCROLLABLE) -->
    <div id="editUserModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 p-4 transition-opacity duration-200">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-2xl border border-gray-200 flex flex-col max-h-[85vh] overflow-hidden animate-fade-in my-auto">
            
            <!-- HEADER MODAL -->
            <div class="bg-gray-100 text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center flex-shrink-0">
                <span class="tracking-wide uppercase">Perbarui Data Akun Pengguna</span>
                <button type="button" onclick="checkEditUserClose()" class="text-gray-400 hover:text-gray-700 font-bold text-base focus:outline-none cursor-pointer">✕</button>
            </div>
            
            <!-- FORM BODY (Scrollable Area) -->
            <form id="editUserForm" action="" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                @method('PUT')
                
                <div class="p-5 space-y-3.5 text-xs text-gray-700 overflow-y-auto flex-1 sidebar-no-scrollbar">
                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Username / ID Unik <span class="text-red-500">*</span> :</label>
                        <input type="text" name="username" id="edit_username" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Nama Lengkap <span class="text-red-500">*</span> :</label>
                        <input type="text" name="name" id="edit_name" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Email Resmi <span class="text-red-500">*</span> :</label>
                        <input type="email" name="email" id="edit_email" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Unit Kerja / OPD <span class="text-red-500">*</span> :</label>
                        <input type="text" name="unit_kerja" id="edit_unit_kerja" required class="w-full text-xs rounded border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Role Hak Akses <span class="text-red-500">*</span> :</label>
                            <select name="role" id="edit_role" required class="searchable-select w-full text-xs">
                                <option value="user">User (Unit Kerja)</option>
                                <option value="admin">Admin (Tim Koordinasi SPBE)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Status Akun <span class="text-red-500">*</span> :</label>
                            <select name="is_active" id="edit_is_active" required class="searchable-select w-full text-xs">
                                <option value="1">Aktif</option>
                                <option value="0">Non-Aktif (Pembekuan Akses)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Password Baru :</label>
                        <div class="relative flex items-center">
                            <input type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak diubah" class="w-full text-xs rounded border border-gray-300 px-3 py-2 pr-9 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] outline-none">
                            <button type="button" onclick="togglePasswordVisibility('edit_password', 'edit_eye_icon')" class="absolute right-2.5 text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer">
                                <svg id="edit_eye_icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FOOTER MODAL (Terkunci di Bawah) -->
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex justify-end gap-2 flex-shrink-0">
                    <button type="button" onclick="checkEditUserClose()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1.5 px-4 rounded text-xs transition cursor-pointer active:scale-95">Batal</button>
                    <button type="button" onclick="openConfirmUpdateModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold py-1.5 px-4 rounded text-xs transition shadow-xs cursor-pointer active:scale-95">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI SIMPAN TAMBAH AKUN -->
    <div id="confirmSaveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Pendaftaran Akun</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">Apakah Anda yakin data akun pengguna baru ini sudah diisi dengan benar dan siap disimpan?</div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeConfirmSaveModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                <button type="button" onclick="submitAddUserForm()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">Ya, Simpan</button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI PERUBAHAN AKUN -->
    <div id="confirmUpdateModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Perubahan Akun</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">Apakah Anda yakin perubahan data akun pengguna ini sudah sesuai dan siap diperbarui?</div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeConfirmUpdateModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                <button type="button" onclick="submitEditUserForm()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">Ya, Perbarui</button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI BATAL / KEMBALI -->
    <div id="confirmBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Pembatalan</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Formulir telah diisi/diubah.</p>
                <p class="text-gray-500">Apakah Anda yakin ingin membatalkan tanpa menyimpan perubahan?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeConfirmBackModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Lanjutkan</button>
                <button type="button" onclick="forceCloseActiveModal()" class="bg-gray-600 hover:bg-gray-700 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition cursor-pointer">Ya, Batalkan</button>
            </div>
        </div>
    </div>

    <script>
    let userFormDiisi = false;
    let activeModalType = '';

    document.getElementById('addUserForm').addEventListener('input', () => { userFormDiisi = true; activeModalType = 'add'; });
    document.getElementById('editUserForm').addEventListener('input', () => { userFormDiisi = true; activeModalType = 'edit'; });

    function searchUserTable() {
        const inputSearch = document.getElementById("searchInput").value.toLowerCase().trim();
        const selectedRole = $('#userRoleFilter').val() ? $('#userRoleFilter').val().toLowerCase().trim() : '';
        const rows = document.querySelectorAll(".user-row");
        const noDataRow = document.getElementById("noDataSearchRow");
        let visibleCount = 0;

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const matchesSearch = !inputSearch || rowText.includes(inputSearch);
            const matchesRole = !selectedRole || rowText.includes(selectedRole);

            if (matchesSearch && matchesRole) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        if (visibleCount === 0) {
            if (noDataRow) noDataRow.classList.remove("hidden");
        } else {
            if (noDataRow) noDataRow.classList.add("hidden");
        }
    }

    function resetUserFilter() {
        document.getElementById("searchInput").value = "";
        $('#userRoleFilter').val(null).trigger('change');
        searchUserTable();
    }

    function openAddUserModal() {
        activeModalType = 'add';
        userFormDiisi = false;
        document.getElementById('addUserForm').reset();
        $('#add_role_select').val('user').trigger('change');
        document.getElementById('addUserModal').classList.remove('hidden');
    }

    function checkAddUserClose() {
        activeModalType = 'add';
        if (userFormDiisi) {
            document.getElementById('confirmBackModal').classList.remove('hidden');
        } else {
            forceCloseActiveModal();
        }
    }

    function checkEditUserClose() {
        activeModalType = 'edit';
        if (userFormDiisi) {
            document.getElementById('confirmBackModal').classList.remove('hidden');
        } else {
            forceCloseActiveModal();
        }
    }

    function closeConfirmBackModal() {
        document.getElementById('confirmBackModal').classList.add('hidden');
    }

    function forceCloseActiveModal() {
        if (activeModalType === 'add') {
            document.getElementById('addUserForm').reset();
            $('#add_role_select').val('user').trigger('change');
            document.getElementById('addUserModal').classList.add('hidden');
        } else if (activeModalType === 'edit') {
            document.getElementById('editUserForm').reset();
            document.getElementById('editUserModal').classList.add('hidden');
        }
        userFormDiisi = false;
        document.getElementById('confirmBackModal').classList.add('hidden');
    }

    function openConfirmSaveModal() {
        const form = document.getElementById('addUserForm');
        if (form.checkValidity()) {
            document.getElementById('confirmSaveModal').classList.remove('hidden');
        } else {
            form.reportValidity();
        }
    }

    function closeConfirmSaveModal() {
        document.getElementById('confirmSaveModal').classList.add('hidden');
    }

    function submitAddUserForm() {
        document.getElementById('addUserForm').submit();
    }

    function openEditUserModal(user) {
        activeModalType = 'edit';
        userFormDiisi = false;
        
        document.getElementById('editUserForm').action = `/users/${user.id}`;
        document.getElementById('edit_username').value = user.username ?? '';
        document.getElementById('edit_name').value = user.name ?? '';
        document.getElementById('edit_email').value = user.email ?? '';
        document.getElementById('edit_unit_kerja').value = user.unit_kerja ?? '';
        document.getElementById('edit_password').value = '';

        $('#edit_role').val(user.role || 'user').trigger('change');
        $('#edit_is_active').val(user.is_active != null ? String(user.is_active) : '1').trigger('change');

        document.getElementById('editUserModal').classList.remove('hidden');
    }

    function openConfirmUpdateModal() {
        const form = document.getElementById('editUserForm');
        if (form.checkValidity()) {
            document.getElementById('confirmUpdateModal').classList.remove('hidden');
        } else {
            form.reportValidity();
        }
    }

    function closeConfirmUpdateModal() {
        document.getElementById('confirmUpdateModal').classList.add('hidden');
    }

    function submitEditUserForm() {
        document.getElementById('editUserForm').submit();
    }

    function closeUserFlash() {
        const flashBox = document.getElementById('user-flash-box');
        if (flashBox) {
            flashBox.style.opacity = '0';
            setTimeout(() => { flashBox.remove(); }, 300);
        }
    }

    function togglePasswordVisibility(inputId, eyeIconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeIconId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a8.962 8.962 0 012.122-.363c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21M3 3l18 18" />
            `;
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    }

    $(document).ready(function() {
        $('#userRoleFilter').select2({
            width: '100%',
            placeholder: "-- Semua Role --",
            allowClear: false
        }).on('change', function() {
            searchUserTable();
        });

        $('#add_role_select').select2({
            width: '100%',
            dropdownParent: $('#addUserModal')
        }).on('change', function() {
            userFormDiisi = true;
        });

        $('#edit_role, #edit_is_active').select2({
            width: '100%',
            dropdownParent: $('#editUserModal')
        }).on('change', function() {
            userFormDiisi = true;
        });

        const flashBox = document.getElementById('user-flash-box');
        if (flashBox) setTimeout(() => { closeUserFlash(); }, 4000);

        const errorFlash = document.getElementById('user-error-flash');
        if (errorFlash) setTimeout(() => { errorFlash.remove(); }, 4000);
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('addUserModal')) checkAddUserClose();
        if (e.target == document.getElementById('editUserModal')) checkEditUserClose();
        if (e.target == document.getElementById('confirmSaveModal')) closeConfirmSaveModal();
        if (e.target == document.getElementById('confirmUpdateModal')) closeConfirmUpdateModal();
        if (e.target == document.getElementById('confirmBackModal')) closeConfirmBackModal();
    }
    </script>
</x-app-layout>