@extends('layout')

@section('content')
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
{{ session('success') }}
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<h1 class="mb-4">Dashboard Keuangan</h1>

<!-- BAGIAN 2: CARD STATISTIK -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Saldo Bersih</h5>
                <p class="card-text fs-3">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Pemasukan</h5>
                <p class="card-text fs-3 text-success-emphasis">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Pengeluaran</h5>
                <p class="card-text fs-3 text-danger-emphasis">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- BAGIAN 3: GRAFIK (CHART.JS) -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Proporsi Pemasukan vs Pengeluaran</h5>
                <canvas id="doughnutChart"></canvas> 
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Grafik Bulanan</h5>
                <canvas id="barChart"></canvas> 
            </div>
        </div>
    </div>
</div>

<!-- BAGIAN 4: TABEL DATA (CRUD) -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Riwayat Transaksi</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            + Tambah Transaksi
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trans)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($trans->date)->format('d M Y') }}</td>
                        <td>{{ $trans->description }}</td>
                        <td>
                            @if($trans->type == 'Pemasukan')
                                <span class="badge bg-success">{{ $trans->type }}</span>
                            @else
                                <span class="badge bg-danger">{{ $trans->type }}</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($trans->amount, 0, ',', '.') }}</td>
                        <td>
                            <!-- === [INI PERUBAHANNYA] === -->
                            <!-- Tombol Edit: Ditambahkan data- attributes -->
                            <button class="btn btn-sm btn-warning btn-edit"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal"
                                    data-id="{{ $trans->id }}"
                                    data-url="{{ route('transactions.show', $trans) }}">
                                Edit
                            </button>

                            <!-- Tombol Hapus: Diubah menjadi form -->
                            <form action="{{ route('transactions.destroy', $trans) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                            <!-- === [AKHIR PERUBAHAN] === -->
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- BAGIAN 5: MODAL (TAMBAH & EDIT) -->

<!-- Modal "Tambah" (Anda sudah punya ini) -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="date" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" id="description" name="description" required>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipe Transaksi</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah (Rp)</label>
                        <input type="number" class="form-control" id="amount" name="amount" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- === [INI YANG BARU DITAMBAHKAN] === -->
<!-- Modal "Edit" -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- Form ini action-nya akan di-set oleh JavaScript -->
            <form id="editForm" method="POST"> 
                @csrf
                @method('PUT') <!-- Method PUT untuk Update -->
                <div class="modal-body">
                    <!-- Kita beri ID unik untuk setiap field -->s
                    <div class="mb-3">
                        <label for="edit_date" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="edit_date" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" id="edit_description" name="description" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_type" class="form-label">Tipe Transaksi</label>
                        <select class="form-select" id="edit_type" name="type" required>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_amount" class="form-label">Jumlah (Rp)</label>
                        <input type="number" class="form-control" id="edit_amount" name="amount" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- === [AKHIR BAGIAN BARU] === -->


@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const doughnutData = @json($doughnutData);

    const doughnutCtx = document.getElementById('doughnutChart');
    if (doughnutCtx) {
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: doughnutData.labels,
                datasets: [{
                    label: 'Proporsi Keuangan',
                    data: doughnutData.data,
                    backgroundColor: ['rgb(25, 135, 84)', 'rgb(220, 53, 69)'],
                    hoverOffset: 4
                }]
            }
        });
    }

    const barData = @json($barData);
    const barCtx = document.getElementById('barChart');
    if (barCtx) {
        const barLabels = barData.map(item => item.month_name);
        const barPemasukan = barData.map(item => item.total_pemasukan);
        const barPengeluaran = barData.map(item => item.total_pengeluaran);

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: barPemasukan,
                        backgroundColor: 'rgba(25, 135, 84, 0.7)'
                    },
                    {
                        label: 'Pengeluaran',
                        data: barPengeluaran,
                        backgroundColor: 'rgba(220, 53, 69, 0.7)'
                    }
                ]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    }

    // Modal Edit script
    const editButtons = document.querySelectorAll('.btn-edit');
    const editForm = document.getElementById('editForm');
    const editDate = document.getElementById('edit_date');
    const editDescription = document.getElementById('edit_description');
    const editType = document.getElementById('edit_type');
    const editAmount = document.getElementById('edit_amount');

    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            const url = button.dataset.url;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    editDate.value = data.date;
                    editDescription.value = data.description;
                    editType.value = data.type;
                    editAmount.value = data.amount;
                    editForm.setAttribute('action', `/transactions/${data.id}`);
                })
                .catch(err => console.error('Error fetching transaction data:', err));
        });
    });
});
</script>

@endpush