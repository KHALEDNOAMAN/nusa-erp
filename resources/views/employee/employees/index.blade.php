<x-app-layout>
    <div class="space-y-6" x-data="employeeTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Summary cards — 100% Alpine Reactive -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Staf Terdaftar</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="employees.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Karyawan Aktif</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="employees.filter(e => e.status === 'active').length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Mantan Karyawan (Resign)</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-400" x-text="employees.filter(e => e.status === 'resigned').length"></h2>
            </div>
        </div>

        <!-- Action bar -->
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-stretch sm:items-center">
            <!-- Search -->
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nama karyawan / NIK / NIP..." 
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>
            
            <!-- Modal trigger -->
            <button @click="openAddModal()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Tambah Karyawan
            </button>
        </div>

        <!-- Employee Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">Staf / NIP</th>
                            <th class="p-4">NIK (KTP)</th>
                            <th class="p-4">Departemen / Jabatan</th>
                            <th class="p-4">Tanggal Bergabung</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-right">Gaji Pokok</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                        <template x-for="emp in filteredEmployees()" :key="emp.id">
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                <td class="p-4">
                                    <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="emp.name"></span>
                                    <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest" x-text="'NIP: ' + emp.employee_id"></span>
                                </td>
                                <td class="p-4 text-zinc-650 dark:text-zinc-400 font-bold" x-text="emp.nik"></td>
                                <td class="p-4">
                                    <span class="font-bold text-zinc-700 dark:text-zinc-300 block" x-text="emp.department ? emp.department.name : '-'"></span>
                                    <span class="text-[10px] text-zinc-400 font-bold" x-text="emp.position ? emp.position.name : '-'"></span>
                                </td>
                                <td class="p-4 text-zinc-600 dark:text-zinc-450" x-text="formatDate(emp.join_date)"></td>
                                <td class="p-4 text-center">
                                    <span :class="emp.status === 'active' ? 'bg-green-50 text-green-700 dark:bg-green-950/20 dark:text-green-400 border border-green-200' : 'bg-red-50 text-red-750 dark:bg-red-950/20 dark:text-red-400 border border-red-200'" 
                                          class="px-2.5 py-0.5 rounded-full text-[9px] uppercase tracking-wider font-extrabold"
                                          x-text="emp.status">
                                    </span>
                                </td>
                                <td class="p-4 text-right font-black text-sm text-zinc-800 dark:text-zinc-200" x-text="formatRupiah(emp.salary)"></td>
                                <td class="p-4 text-right">
                                    <div class="flex justify-end">
                                        <button @click="deleteEmployee(emp)" :disabled="loading"
                                                class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase tracking-wider transition-colors disabled:opacity-50">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredEmployees().length === 0">
                            <td colspan="7" class="p-12 text-center text-zinc-400">
                                <span class="text-3xl">🧑‍💼</span>
                                <p class="text-xs font-semibold mt-2">Belum ada data staf karyawan terdaftar.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- FORM MODAL INPUT KARYAWAN -->
        <div x-show="showAddModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showAddModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Registrasi Karyawan Baru</h3>
                    <button @click="showAddModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <form action="{{ route('tenant.employee.employees.store', ['tenant' => request()->route('tenant')]) }}" 
                      method="POST" class="space-y-4 text-xs font-semibold"
                      @submit.prevent="submitAddEmployee($el)">
                    @csrf

                    <!-- NIP / ID Karyawan -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">ID Karyawan (NIP)</label>
                            <input type="text" name="employee_id" required placeholder="NIP-XXXX"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">NIK (KTP)</label>
                            <input type="text" name="nik" required placeholder="16 digit NIK"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Lengkap Karyawan</label>
                        <input type="text" name="name" required placeholder="Tuliskan nama lengkap..."
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <!-- Department & Position -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Departemen</label>
                            <select name="department_id" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="">Pilih Departemen</option>
                                <template x-for="dept in departments" :key="dept.id">
                                    <option :value="dept.id" x-text="dept.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Jabatan</label>
                            <select name="position_id" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="">Pilih Jabatan</option>
                                <template x-for="pos in positions" :key="pos.id">
                                    <option :value="pos.id" x-text="pos.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <!-- Salary & Status -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Gaji Pokok</label>
                            <input type="number" name="salary" required min="0" placeholder="Nominal gaji"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Status Karyawan</label>
                            <select name="status" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="active">Active (Aktif)</option>
                                <option value="inactive">Inactive (Non-aktif)</option>
                                <option value="resigned">Resigned (Keluar)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Join Date -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tanggal Bergabung (Join Date)</label>
                        <input type="date" name="join_date" required x-model="todayDate"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <!-- Submit Actions -->
                    <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showAddModal = false" 
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Alpine.js Employee Coordinator -->
    <script>
        function employeeTerminal() {
            return {
                employees: {!! json_encode($employees) !!},
                departments: {!! json_encode($departments) !!},
                positions: {!! json_encode($positions) !!},
                searchQuery: '',
                showAddModal: false,
                todayDate: new Date().toISOString().split('T')[0],
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },

                filteredEmployees() {
                    return this.employees.filter(e => {
                        const nikMatch = e.nik ? e.nik.includes(this.searchQuery) : false;
                        const nipMatch = e.employee_id ? e.employee_id.toLowerCase().includes(this.searchQuery.toLowerCase()) : false;
                        return e.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                               nikMatch || nipMatch;
                    });
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                openAddModal() {
                    this.showAddModal = true;
                },

                async submitAddEmployee(formEl) {
                    this.loading = true;
                    this.formError = '';
                    try {
                        const response = await fetch(formEl.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(formEl)
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.employees.unshift(data.data);
                            this.showAddModal = false;
                            formEl.reset();
                            this.showToast(data.message);
                        } else {
                            this.formError = data.message || 'Terjadi kesalahan.';
                        }
                    } catch (e) {
                        this.formError = 'Koneksi gagal. Silakan coba lagi.';
                    } finally {
                        this.loading = false;
                    }
                },

                async deleteEmployee(emp) {
                    if (!confirm('Hapus data karyawan "' + emp.name + '"?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/employee/employees/${emp.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.employees = this.employees.filter(e => e.id !== emp.id);
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Koneksi gagal.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                confirmDelete(form) {
                    if (confirm('Apakah Anda yakin ingin menghapus data staf karyawan ini?')) {
                        form.submit();
                    }
                },

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
                },

                formatDate(dateString) {
                    if (!dateString) return '';
                    const d = new Date(dateString);
                    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                }
            };
        }
    </script>
</x-app-layout>
