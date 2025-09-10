<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Monitoring PLN (Enhanced)</title>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Bootstrap CSS & JS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Overpass:wght@400;600;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <!-- Styling -->
  <style>
    :root {
    --primary-gradient: linear-gradient(135deg, #125d72 0%, #14a2ba 100%);  /* Biru tua → Biru muda */
    --success-gradient: linear-gradient(135deg, #fefb72 0%, #efe62f 100%);  /* Kuning glossy */
    --danger-gradient: linear-gradient(135deg, #d9d9d9 0%, #bfbfbf 100%);   /* Abu glossy */
    --secondary-gradient: linear-gradient(135deg, #14a2ba 0%, #38d3e0 100%);/* Biru muda glossy */
    --light-bg: #e7f6f9;

    --card-shadow: 0 10px 30px rgba(0,0,0,0.1);
    --card-hover-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    body, html {
    font-family: "Overpass", sans-serif;
    background: var(--light-bg);
    min-height: 100vh;
    }

    /* Header */
    .main-header {
    background: var(--primary-gradient);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
    border-radius: 0 0 30px 30px;
    box-shadow: var(--card-shadow);
    position: relative;
    overflow: hidden;
    }
    .main-header::after {
    content: '';
    position: absolute;
    top: 0; left: -50%;
    width: 200%; height: 100%;
    background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,0.2) 50%, transparent 70%);
    animation: shimmer 4s infinite;
    }
    @keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
    }

    /* Cards */
    .stat-card {
    border: none;
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    transition: all 0.3s ease;
    overflow: hidden;
    margin-bottom: 1.5rem;
    position: relative;
    }
    .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--card-hover-shadow);
    }
    .stat-card.primary { background: var(--primary-gradient); color: white; }
    .stat-card.success { background: var(--success-gradient); color: #333; }
    .stat-card.danger  { background: var(--secondary-gradient); color: white; }

    .stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; height: 4px;
    background: rgba(255,255,255,0.4);
    }
    .stat-card .card-body { padding: 2rem; text-align: center; }

    /* Buttons */
    .btn-primary {
    background: var(--secondary-gradient);
    border: none;
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    position: relative;
    overflow: hidden;
    }
    .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(20, 162, 186, 0.4);
    }
    .btn-primary:hover::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.2) 50%, transparent 70%);
    animation: shimmer 0.6s ease-out;
    }
    .btn-secondary {
    background: var(--danger-gradient);
    border: none;
    border-radius: 12px;
    padding: 0.5rem 1.5rem;
    transition: all 0.3s ease;
    color: #333;
    }
    .btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* Table */
    .table-dark { background: var(--primary-gradient); }
    .badge.bg-success { background: var(--success-gradient) !important; color: #333; }
    .badge.bg-danger  { background: var(--secondary-gradient) !important; color: white; }

    /* Alert */
    .alert-success {
    background: var(--success-gradient);
    border: none;
    border-radius: 12px;
    color: #333;
    font-weight: 600;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="main-header">
    <div class="container text-center">
      <h1>Dashboard Monitoring PLN</h1>
      <p class="mb-0 opacity-75">Real-time Power Distribution Monitoring System</p>
    </div>
  </div>

  <div class="container">
    <a href="#formGangguan" class="btn btn-secondary mb-3">Scroll ke Form Tambah Gangguan</a>

    <!-- Statistik Cards -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="stat-card primary animate-card">
          <div class="card-body">
            <h5>Total Gangguan</h5>
            <p class="fs-3">{{ $total }}</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card success animate-card">
          <div class="card-body">
            <h5>Selesai</h5>
            <p class="fs-3">{{ $selesai }}</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card danger animate-card">
          <div class="card-body">
            <h5>Proses</h5>
            <p class="fs-3">{{ $proses }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Pie Chart -->
    <div class="chart-card animate-card">
      <div class="chart-container">
        <canvas id="myPieChart" width="400" height="400"></canvas>
      </div>
    </div>

    <!-- Form Tambah -->
    <div class="form-card animate-card" id="formGangguan">
      <div class="card-body">
        <h3 class="mb-4">Tambah Gangguan Baru</h3>
        <form method="POST" action="{{ route('gangguan.store') }}">
          @csrf
          <div class="row mb-3">
            <div class="col-md-4">
              <input type="text" name="pelanggan" class="form-control" placeholder="Nama Pelanggan" required>
            </div>
            <div class="col-md-4">
              <input type="text" name="jenis_gangguan" class="form-control" placeholder="Jenis Gangguan" required>
            </div>
            <div class="col-md-2">
              <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="col-md-2">
              <select name="status" class="form-select">
                <option value="Proses">Proses</option>
                <option value="Selesai">Selesai</option>
              </select>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Tambah Gangguan</button>
          @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
          @endif
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="table-card animate-card">
      <div class="card-body">
        <h3 class="card-title">Daftar Gangguan</h3>

        <!-- Filters -->
        <div class="filter-section mb-3">
          <div class="row">
            <div class="col-md-3">
              <select id="filterBulan" class="form-select">
                <option value="">Semua Bulan</option>
                <option value="-01-">Januari</option>
                <option value="-02-">Februari</option>
                <option value="-03-">Maret</option>
                <option value="-04-">April</option>
                <option value="-05-">Mei</option>
                <option value="-06-">Juni</option>
                <option value="-07-">Juli</option>
                <option value="-08-">Agustus</option>
                <option value="-09-">September</option>
                <option value="-10-">Oktober</option>
                <option value="-11-">November</option>
                <option value="-12-">Desember</option>
              </select>
            </div>
            <div class="col-md-3">
              <select id="filterTahun" class="form-select">
                <option value="">Semua Tahun</option>
                <option value="2024">2024</option>
                <option value="2025">2025</option>
                <option value="2026">2026</option>
              </select>
            </div>
          </div>
        </div>

        <!-- DataTable -->
        <table id="gangguanTable" class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Pelanggan</th>
              <th>Jenis Gangguan</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($gangguan as $g)
              <tr>
                <td>{{ $g->id }}</td>
                <td>{{ $g->pelanggan }}</td>
                <td>{{ $g->jenis_gangguan }}</td>
                <td>{{ $g->tanggal }}</td>
                <td>
                  <span class="badge {{ $g->status == 'Selesai' ? 'bg-success' : 'bg-danger' }}">{{ $g->status }}</span>
                </td>
                <td>
                                      
                    <!-- Tombol Edit -->
                  <button 
                    class="btn btn-warning btn-sm editBtn"
                    data-id="{{ $g->id }}"
                    data-pelanggan="{{ $g->pelanggan }}"
                    data-jenis="{{ $g->jenis_gangguan }}"
                    data-tanggal="{{ $g->tanggal }}"
                    data-status="{{ $g->status }}">
                    Edit
                  </button>

                    <!-- Tombol Delete -->
                    <button 
                    class="btn btn-danger btn-sm deleteBtn"
                    data-id="{{ $g->id }}">
                    Delete
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal fade" id="editGangguanModal" tabindex="-1" aria-labelledby="editGangguanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="editGangguanLabel">Edit Data Gangguan</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editGangguanForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editId">

            <div class="row mb-3">
              <div class="col-md-4">
                <input type="text" name="pelanggan" id="editPelanggan" class="form-control" required>
              </div>
              <div class="col-md-4">
                <input type="text" name="jenis_gangguan" id="editJenisGangguan" class="form-control" required>
              </div>
              <div class="col-md-2">
                <input type="date" name="tanggal" id="editTanggal" class="form-control" required>
              </div>
              <div class="col-md-2">
                <select name="status" id="editStatus" class="form-select">
                  <option value="Proses">Proses</option>
                  <option value="Selesai">Selesai</option>
                </select>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteGangguanModal" tabindex="-1" aria-labelledby="deleteGangguanLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deleteGangguanLabel">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <p>Apakah kamu yakin ingin menghapus data ini?</p>
        <form id="deleteGangguanForm" method="POST">
          @csrf
          @method('DELETE')
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
    <!-- End Modal Delete -->

  <!-- Scripts -->
  <script>
    // Pie Chart
    const ctx = document.getElementById('myPieChart').getContext('2d');
    const myPieChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Selesai', 'Proses'],
        datasets: [{
        data: [{{ $selesai }}, {{ $proses }}],
        backgroundColor: ['#efe62f', '#125d72'], // kuning & biru tua
        borderColor: '#fff',
        borderWidth: 2
        }]
    }
    });

    // DataTables
    $(document).ready(function() {
      if ($.fn.DataTable) {
        var table = $('#gangguanTable').DataTable({
          order: [[3, 'desc']],
          pageLength: 10,
          language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
              first: "First", previous: "Previous", next: "Next", last: "Last"
            }
          }
        });

        $('#filterBulan').on('change', function() {
          var bulan = $(this).val();
          table.column(3).search(bulan, true, false).draw();
        });

        $('#filterTahun').on('change', function() {
          var tahun = $(this).val();
          table.column(3).search(tahun, true, false).draw();
        });
      }

      // Smooth Scroll
      $('a[href^="#"]').on('click', function(e) {
        var target = $($(this).attr('href'));
        if (target.length) {
          e.preventDefault();
          $('html, body').animate({ scrollTop: target.offset().top - 20 }, 800);
        }
      });

      // Hover effect
      $('.stat-card').hover(
        function() { $(this).addClass('shadow-lg'); },
        function() { $(this).removeClass('shadow-lg'); }
      );
    });

    // Modal Edit
    $(document).on('click', '.editBtn', function() {
      let id = $(this).data('id');
      let pelanggan = $(this).data('pelanggan');
      let jenis = $(this).data('jenis');
      let tanggal = $(this).data('tanggal');
      let status = $(this).data('status');

      $('#editId').val(id);
      $('#editPelanggan').val(pelanggan);
      $('#editJenisGangguan').val(jenis);
      $('#editTanggal').val(tanggal);
      $('#editStatus').val(status);

      $('#editGangguanForm').attr('action', '/gangguan/' + id);

      var modal = new bootstrap.Modal(document.getElementById('editGangguanModal'));
      modal.show();
    });

    // Modal Delete
    $(document).on('click', '.deleteBtn', function() {
      let id = $(this).data('id');
      $('#deleteGangguanForm').attr('action', '/gangguan/' + id);
      var modal = new bootstrap.Modal(document.getElementById('deleteGangguanModal'));
      modal.show();
    });
  </script>
</body>
</html>
