<x-app-layout>
    <div class="space-y-6" x-data="userTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Summary Stats Cards — 100% Alpine Reactive -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Anggota Tim / User</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="users.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">User Aktif</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="users.filter(u => u.is_active).length"></h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
            <!-- Search -->
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nama / email user..." 
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>

            <!-- Create User Trigger -->
            <button @click="openAddModal()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Tambah User Baru
            </button>
        </div>

        <!-- Users Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">Info Pengguna</th>
                            <th class="p-4">Kontak (HP / Telepon)</th>
                            <th class="p-4">Hak Akses / Role</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                        <template x-for="usr in filteredUsers()" :key="usr.id">
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-zinc-650 dark:text-zinc-300" 
                                             x-text="usr.name.substring(0,2).toUpperCase()">
                                        </div>
                                        <div>
                                            <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="usr.name"></span>
                                            <span class="text-[10px] text-zinc-400 font-semibold" x-text="usr.email"></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-zinc-600 dark:text-zinc-400" x-text="usr.phone || '-'"></td>
                                <td class="p-4">
                                    <template x-for="r in usr.roles" :key="r.id">
                                        <span class="bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-bold" x-text="r.name"></span>
                                    </template>
                                    <span x-show="usr.roles.length === 0" class="text-zinc-400 italic">No Role Assigned</span>
                                </td>
                                <td class="p-4 text-center">
                                    <span :class="usr.is_active ? 'bg-green-50 text-green-700 dark:bg-green-950/20 dark:text-green-400' : 'bg-red-50 text-red-700 dark:bg-red-950/20 dark:text-red-400'"
                                          class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-black"
                                          x-text="usr.is_active ? 'Aktif' : 'Non-aktif'"></span>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button @click="editUser(usr)" :disabled="loading"
                                                class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 px-2.5 py-1.5 rounded font-bold hover:bg-zinc-50 dark:hover:bg-zinc-800 text-[10px] uppercase transition-colors">
                                            Edit
                                        </button>
                                        <button @click="deleteUser(usr)" :disabled="loading || usr.id === {{ Auth::id() }}"
                                                class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase transition-colors disabled:opacity-30">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredUsers().length === 0">
                            <td colspan="5" class="p-12 text-center text-zinc-400">
                                <span class="text-3xl">👥</span>
                                <p class="text-xs font-semibold mt-2">Belum ada user terdaftar.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD / EDIT USER MODAL -->
        <div x-show="showModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100" x-text="form.isEdit ? 'Edit User / Tim' : 'Tambah User / Anggota Tim'"></h3>
                    <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <form @submit.prevent="submitForm($el)" class="space-y-4 text-xs font-semibold">
                    <div x-show="formError" class="bg-red-900/10 border border-red-800/20 text-red-400 p-3 rounded text-[11px]" x-text="formError"></div>

                    <!-- Name -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Lengkap</label>
                        <input type="text" name="name" x-model="form.name" required placeholder="e.g. Ahmad Suwandi"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <!-- Email & Phone -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Email (Username)</label>
                            <input type="email" name="email" x-model="form.email" required placeholder="name@company.com"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">No. HP / Telepon</label>
                            <input type="text" name="phone" x-model="form.phone" placeholder="08xxxxxxxx"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">
                            Password <span x-show="form.isEdit" class="text-[9px] text-zinc-450 normal-case">(Kosongkan jika tidak ingin mengubah)</span>
                        </label>
                        <input type="password" name="password" x-model="form.password" :required="!form.isEdit" placeholder="••••••••"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <!-- Role & Status -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Hak Akses / Role</label>
                            <select name="role" x-model="form.role" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="">Pilih Hak Akses</option>
                                <template x-for="r in roles" :key="r.id">
                                    <option :value="r.name" x-text="r.name.toUpperCase()"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Status Keaktifan</label>
                            <select name="is_active" x-model="form.is_active" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="1">Aktif</option>
                                <option value="0">Non-aktif / Bekukan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showModal = false" 
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                            Batal
                        </button>
                        <button type="submit" :disabled="loading"
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors disabled:opacity-50">
                            Simpan User
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Alpine.js User/Role Coordinator -->
    <script>
        function userTerminal() {
            return {
                users: {!! json_encode($users) !!},
                roles: {!! json_encode($roles) !!},
                searchQuery: '',
                showModal: false,
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },
                form: {
                    id: '',
                    name: '',
                    email: '',
                    phone: '',
                    password: '',
                    role: '',
                    is_active: 1,
                    isEdit: false
                },

                filteredUsers() {
                    return this.users.filter(u => {
                        const term = this.searchQuery.toLowerCase();
                        return u.name.toLowerCase().includes(term) || 
                               u.email.toLowerCase().includes(term);
                    });
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                openAddModal() {
                    this.form = {
                        id: '',
                        name: '',
                        email: '',
                        phone: '',
                        password: '',
                        role: '',
                        is_active: 1,
                        isEdit: false
                    };
                    this.formError = '';
                    this.showModal = true;
                },

                editUser(usr) {
                    const currentRole = usr.roles.length > 0 ? usr.roles[0].name : '';
                    this.form = {
                        id: usr.id,
                        name: usr.name,
                        email: usr.email,
                        phone: usr.phone || '',
                        password: '',
                        role: currentRole,
                        is_active: usr.is_active ? 1 : 0,
                        isEdit: true
                    };
                    this.formError = '';
                    this.showModal = true;
                },

                async submitForm(formEl) {
                    this.loading = true;
                    this.formError = '';
                    try {
                        let url = `/t/{{ request()->route('tenant') }}/settings/users`;
                        if (this.form.isEdit) {
                            url += `/${this.form.id}`;
                        }
                        
                        const formData = new FormData(formEl);
                        if (this.form.isEdit) {
                            formData.append('_method', 'PUT');
                        }
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                        const response = await fetch(url, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: formData
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.users = data.users;
                            this.showModal = false;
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

                async deleteUser(usr) {
                    if (!confirm(`Hapus user '${usr.name}'?`)) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                        const response = await fetch(`/t/{{ request()->route('tenant') }}/settings/users/${usr.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.users = data.users;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal menghapus user.', 'error');
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>
