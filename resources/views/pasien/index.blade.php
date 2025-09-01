<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="w-fit justify-start items-start mb-6">                        
                        <a href="{{ route('pasien.create') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            +&nbsp&nbspTambah Data Pasien
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-800 dark:bg-green-800 dark:text-green-100 dark:border-green-700 rounded-md text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-6">
                        <select id="filter-rs" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-200">
                            <option value="all">Semua Rumah Sakit</option>
                            @foreach($rumahSakits as $rs)
                                <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full w-full divide-y divide-gray-200 dark:divide-gray-700" id="table-pasien">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Pasien</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Alamat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No Telpon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Rumah Sakit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($pasiens as $p)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-100">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">{{ $p->nama_pasien }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $p->alamat }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $p->no_telpon }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $p->rumahSakit->nama_rumah_sakit }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                            <a href="{{ route('pasien.edit', $p) }}"
                                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                                Edit
                                            </a>
                                            <span>&nbsp|&nbsp</span>
                                            <button class="btn-delete-pasien inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                                                    data-id="{{ $p->id }}">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Tidak ada data pasien.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    $(document).ready(function() {
        $('#filter-rs').on('change', function() {
    let id = $(this).val();
    $.get(`/pasien/filter/${id}`, function(data) {
        let rows = '';
        data.forEach(p => {
            rows += `<tr>
                <td>${p.nama_pasien}</td>
                <td>${p.alamat}</td>
                <td>${p.no_telpon}</td>
                <td>${p.rumah_sakit.nama_rumah_sakit}</td>
                <td>
                    <a href="/pasien/${p.id}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm btn-delete-pasien" data-id="${p.id}">Hapus</button>
                </td>
            </tr>`;
        });
        $('#table-pasien tbody').html(rows);
        bindDeleteEvents();
    }).fail(function(xhr) {
        console.error('Ajax error:', xhr.responseText);
    });
});

        function bindDeleteEvents() {
            $('.btn-delete-pasien').off('click').on('click', function() {
                if (!confirm('Yakin hapus?')) return;
                let id = $(this).data('id');
                $.ajax({
                    url: `/pasien/${id}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        alert(res.success);
                        location.reload();
                    }
                });
            });
        }

        bindDeleteEvents();
    });
    </script>
    @endpush
</x-app-layout>