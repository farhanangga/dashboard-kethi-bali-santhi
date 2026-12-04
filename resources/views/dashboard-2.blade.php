<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard 2</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" href="/img/logo.png">
</head>

<body class="bg-white font-sans">
    <!-- WRAPPER -->
    <div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside id="sidebar"
      class="w-64 h-full bg-white shadow-md border border-r-gray-200 transform -translate-x-full md:translate-x-0 fixed md:relative z-40 transition-transform duration-300 ease-in-out">
      <div class="px-10 py-4 flex items-center justify-between">
        <img src="/img/logo.png" alt="Logo" class="w-25" />
      </div>
      <nav class="mt-2">
        <ul>
          <li class="px-6 py-3 hover:bg-blue-50 text-gray-700 rounded-md mx-2 my-1">
            <a href="/" class="block w-full">Identifikasi</a>
          </li>
          <li class="px-6 py-3 bg-blue-500 text-white rounded-md mx-2 my-1">
            <a href="/dashboard-2" class="block w-full">Registrasi</a>
          </li>
          <li class="px-6 py-3 hover:bg-blue-50 text-gray-700 rounded-md mx-2 my-1">
            <a href="/dashboard-3" class="block w-full">Penerbitan</a>
          </li>
          <li class="px-6 py-3 hover:bg-blue-50 text-gray-700 rounded-md mx-2 my-1">
            <a href="/dashboard-4" class="block w-full">Penindakan</a>
          </li>
          <li class="px-6 py-3 hover:bg-blue-50 text-gray-700 rounded-md mx-2 my-1">
            <a href="/dashboard-5" class="block w-full">Pengaduan</a>
          </li>
        </ul>
      </nav>
    </aside>

    <!-- OVERLAY MOBILE -->
    <div id="overlay"
      class="fixed inset-0 bg-black bg-opacity-40 hidden z-30 md:hidden transition-opacity duration-300 ease-in-out"></div>

            <!-- MAIN CONTENT -->
            <div class="flex-1 flex flex-col md:ml-0">

            <!-- TOP NAVBAR -->
            <header class="flex justify-between items-center bg-white px-6 py-4 shadow relative z-20">
                <!-- HAMBURGER -->
                <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                </button>

                <h2 class="text-xl font-semibold flex-1 text-center md:text-left">Dashboard / Registrasi</h2>

                <div class="flex items-center space-x-3">
                <span class="font-medium">Jaring</span>
                    <div class="bg-gray-200 text-gray-500 rounded-full w-10 h-10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 2a5 5 0 015 5v1a5 5 0 11-10 0V7a5 5 0 015-5zm-7 18a7 7 0 0114 0H5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </header>

            <!-- CONTENT AREA -->
            <main class="p-6 overflow-y-auto">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6">
                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Registrasi
                            </p>
                            <div class="bg-blue-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db1-1.png') }}" alt="Total Registrasi" class="w-6 ">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">500,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Komersial Registrasi
                            </p>
                            <div class=" top-4 right-4 bg-green-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db1-2.png') }}" alt="Total Komersial" class="w-6">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">40,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Registrasi Aktif
                            </p>
                            <div class=" top-4 right-4 bg-purple-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db1-3.png') }}" alt="Total Aktif" class="w-6 ">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">10,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Registrasi Non Aktif
                            </p>
                            <div class=" top-4 right-4 bg-red-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db1-4.png') }}" alt="Non Aktif" class="w-6 ">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">5,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Pengulangan Registrasi
                            </p>
                            <div class=" top-4 right-4 bg-yellow-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db1-5.png') }}" alt="Pengulangan" class="w-6">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">5,689</h3>
                    </div>
                </div>

                <!-- CHARTS GRID -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">

                    <div class="bg-white  rounded-lg  p-4 shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                        <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-gray-800">Total Registrasi Periode</h3>
                        <div class="range-group flex flex-wrap gap-2 text-xs sm:text-sm" data-chart="lineChart">
                          <button data-range="7" class="range-btn bg-blue-600 text-white border border-blue-600 px-3 py-1 rounded-full">7 Hari</button>
                          <button data-range="14" class="range-btn border px-3 py-1 rounded-full text-gray-600">14 Hari</button>
                          <button data-range="month" class="range-btn border px-3 py-1 rounded-full text-gray-600">1 Bulan</button>
                        </div>
                        </div>
                        <canvas id="lineChart" height="180"></canvas>
                    </div>

                    <div class="bg-white  rounded-lg  p-4 shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                        <h3 class="font-semibold text-gray-800 mb-4">Total Registrasi Jenis Kendaraan</h3>
                        <canvas id="pieChart" height="180"></canvas>
                    </div>

                </div>

            </main>
        </div>
    </div>
</div>
    <!-- JS HAMBURGER -->
  <script>
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const menuBtn = document.getElementById("menu-btn");

    menuBtn.addEventListener("click", () => {
      sidebar.classList.toggle("-translate-x-full");
      overlay.classList.toggle("hidden");
    });

    overlay.addEventListener("click", () => {
      sidebar.classList.add("-translate-x-full");
      overlay.classList.add("hidden");
    });
  </script>
<script>
  /* =========================================================
     RENTANG TANGGAL
     - "7"     : 7 hari terakhir (termasuk hari ini)
     - "14"    : 14 hari terakhir (termasuk hari ini)
     - "month" : 1 bulan = 30 hari terakhir (termasuk hari ini)
     ========================================================= */
  function getDateRange(range, endDate = new Date()) {
    const end = new Date(endDate.getFullYear(), endDate.getMonth(), endDate.getDate());
    const days = range === "month" ? 30 : Number(range);
    const start = new Date(end);
    start.setDate(end.getDate() - (days - 1));
    const dates = [];
    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
      dates.push(new Date(d));
    }
    return dates;
  }

  function formatLabel(d) {
    const dd = String(d.getDate()).padStart(2, "0");
    const mm = String(d.getMonth() + 1).padStart(2, "0");
    const yy = String(d.getFullYear()).slice(-2);
    return `${dd}/${mm}/${yy}`;
  }

  /* =========================================================
     SUMBER DATA
     Sementara data dummy (konsisten per tanggal).
     GANTI dengan fetch ke API/backend, contoh:
       const res = await fetch(`/api/registrasi?range=${range}`);
       return await res.json();   // { labels: [...], values: [...] }
     ========================================================= */
  function pseudoRandom(seed) {
    const x = Math.sin(seed * 12.9898) * 43758.5453;
    return x - Math.floor(x);
  }

  function getLineData(range) {
    const dates = getDateRange(range);
    return {
      labels: dates.map(formatLabel),
      values: dates.map(d => {
        const serial = Math.floor(d.getTime() / 86400000);
        return Math.round(8 + pseudoRandom(serial * 31) * 30);
      })
    };
  }

  /* =========================================================
     LINE CHART
     ========================================================= */
  const initial = getLineData("7");
  const lineChart = new Chart(document.getElementById("lineChart"), {
    type: "line",
    data: {
      labels: initial.labels,
      datasets: [{
        label: "Registrasi",
        data: initial.values,
        fill: true,
        borderColor: "#0095FF",
        backgroundColor: "#009DFF51",
        tension: 0.4,
        pointRadius: 5,
        pointBackgroundColor: "#0095FF"
      }]
    },
    options: {
      scales: {
        y: { beginAtZero: true }
      },
      plugins: {
        legend: { display: false }
      }
    }
  });

  function updateLineChart(range) {
    const data = getLineData(range);
    lineChart.data.labels = data.labels;
    lineChart.data.datasets[0].data = data.values;
    // titik dikecilkan jika datanya banyak
    lineChart.data.datasets[0].pointRadius = data.labels.length > 14 ? 3 : 5;
    lineChart.update();
  }

  const ACTIVE = ["bg-blue-600", "text-white", "border-blue-600"];
  const INACTIVE = ["text-gray-600"];

  document.querySelectorAll(".range-group").forEach(group => {
    group.querySelectorAll(".range-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        group.querySelectorAll(".range-btn").forEach(b => {
          b.classList.remove(...ACTIVE);
          b.classList.add(...INACTIVE);
        });
        btn.classList.remove(...INACTIVE);
        btn.classList.add(...ACTIVE);
        updateLineChart(btn.dataset.range);
      });
    });
  });

  /* =========================================================
     DOUGHNUT CHART (tidak berubah)
     ========================================================= */
  const ctxPie = document.getElementById("pieChart");

  new Chart(ctxPie, {
    type: "doughnut",
    data: {
      labels: ["Motor", "Mobil", "Truk", "Pickup", "Trailer", "Bus 3/4", "Bus Besar", "Fusu"],
      datasets: [{
        data: [25, 20, 10, 15, 5, 10, 8, 7],
        backgroundColor: [
          "#3b82f6", "#fca5a5", "#f97316", "#22c55e",
          "#6366f1", "#f59e0b", "#ef4444", "#14b8a6"
        ],
        borderWidth: 1
      }]
    },
    options: {
      cutout: "60%",
      aspectRatio: 1.5,
      plugins: {
        legend: {
          position: "bottom",
          labels: {
            usePointStyle: true,
            pointStyle: "circle",
            boxWidth: 10,
            boxHeight: 10
          }
        }
      }
    }
  });
</script>

</body>
</html>