<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard 4</title>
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
          <li class="px-6 py-3 hover:bg-blue-50 text-gray-700 rounded-md mx-2 my-1">
            <a href="/dashboard-2" class="block w-full">Registrasi</a>
          </li>
          <li class="px-6 py-3 hover:bg-blue-50 text-gray-700 rounded-md mx-2 my-1">
            <a href="/dashboard-3" class="block w-full">Penerbitan</a>
          </li>
          <li class="px-6 py-3 bg-blue-500 text-white rounded-md mx-2 my-1">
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

        <h2 class="text-xl font-semibold flex-1 text-center md:text-left">Dashboard / Penindakan</h2>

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

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Non Registrasi
                            </p>
                            <div class="bg-red-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db3-1.png') }}" alt="Total Komersial" class="w-6">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">500,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Pelanggaran Overstay
                            </p>
                            <div class=" top-4 right-4 bg-red-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db3-2.png') }}" alt="Total Komersial" class="w-6">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">40,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Pelanggaran Pajak
                            </p>
                            <div class=" top-4 right-4 bg-red-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db3-3.png') }}" alt="Total Komersial" class="w-6">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">10,689</h3>
                    </div>

                    <div class="relative bg-white p-5 rounded-xl shadow shadow-[0_2px_20px_rgba(0,0,0,0.05)] flex flex-col justify-between">
                        <div class="flex justify-between gap-2 items-start">
                            <p class="text-gray-500 text-sm font-medium leading-tight">
                                Total Pelanggaran Pajak E-KIR
                            </p>
                            <div class=" top-4 right-4 bg-red-100 text-gray-800 p-2 rounded-lg">
                                <img src="{{ asset('img/icons/db3-4.png') }}" alt="Total Komersial" class="w-6">
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-auto pt-2">5,689</h3>
                    </div>
                </div>

                <!-- CHARTS GRID -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                    <!-- DIAGRAM BATANG -->
                    <div class="bg-white p-6 rounded-2xl shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-semibold text-gray-800">Kendaraan Non Registrasi</h4>
                            <div class="range-group flex flex-wrap gap-2 text-xs sm:text-sm" data-chart="chartKNRegstrasi">
                                <button data-range="7" class="range-btn bg-blue-600 text-white border border-blue-600 px-3 py-1 rounded-full">7 Hari</button>
                                <button data-range="14" class="range-btn border px-3 py-1 rounded-full text-gray-600">14 Hari</button>
                                <button data-range="month" class="range-btn border px-3 py-1 rounded-full text-gray-600">1 Bulan</button>
                            </div>
                        </div>
                        <canvas id="chartKNRegstrasi" height="180"></canvas>
                    </div>

                    <!-- DIAGRAM BATANG -->
                    <div class="bg-white p-6 rounded-2xl shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-semibold text-gray-800">Kendaraan Belum Ditindak</h4>
                            <div class="range-group flex flex-wrap gap-2 text-xs sm:text-sm" data-chart="chartBDitindak">
                                <button data-range="7" class="range-btn bg-blue-600 text-white border border-blue-600 px-3 py-1 rounded-full">7 Hari</button>
                                <button data-range="14" class="range-btn border px-3 py-1 rounded-full text-gray-600">14 Hari</button>
                                <button data-range="month" class="range-btn border px-3 py-1 rounded-full text-gray-600">1 Bulan</button>
                            </div>
                        </div>
                        <canvas id="chartBDitindak" height="180"></canvas>
                    </div>

                    <!-- DIAGRAM GARIS -->
                    <div class="bg-white p-6 rounded-2xl shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-semibold text-gray-800">Penindakan Surat Peringatan</h4>
                            <div class="range-group flex flex-wrap gap-2 text-xs sm:text-sm" data-chart="chartOnStay">
                                <button data-range="7" class="range-btn bg-blue-600 text-white border border-blue-600 px-3 py-1 rounded-full">7 Hari</button>
                                <button data-range="14" class="range-btn border px-3 py-1 rounded-full text-gray-600">14 Hari</button>
                                <button data-range="month" class="range-btn border px-3 py-1 rounded-full text-gray-600">1 Bulan</button>
                            </div>
                        </div>
                        <canvas id="chartOnStay" height="180"></canvas>
                    </div>

                    <!-- DIAGRAM GARIS -->
                    <div class="bg-white p-6 rounded-2xl shadow-[0_2px_20px_rgba(0,0,0,0.05)]">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-semibold text-gray-800">Penindakan Surat Tilang</h4>
                            <div class="range-group flex flex-wrap gap-2 text-xs sm:text-sm" data-chart="chartOverStay">
                                <button data-range="7" class="range-btn bg-blue-600 text-white border border-blue-600 px-3 py-1 rounded-full">7 Hari</button>
                                <button data-range="14" class="range-btn border px-3 py-1 rounded-full text-gray-600">14 Hari</button>
                                <button data-range="month" class="range-btn border px-3 py-1 rounded-full text-gray-600">1 Bulan</button>
                            </div>
                        </div>
                        <canvas id="chartOverStay" height="180"></canvas>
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
     const res = await fetch(`/api/${chartId}?range=${range}`);
     return await res.json();   // { labels: [...], series: [[...],[...]] }
   ========================================================= */
function pseudoRandom(seed) {
  const x = Math.sin(seed * 12.9898) * 43758.5453;
  return x - Math.floor(x);
}

function getChartData(cfg, range) {
  const dates = getDateRange(range);
  const labels = dates.map(formatLabel);
  const series = cfg.series.map((s, sIdx) =>
    dates.map(d => {
      const serial = Math.floor(d.getTime() / 86400000);
      const r = pseudoRandom(serial * 31 + cfg.seed * 7 + sIdx * 101);
      return Math.round((s.base + r * s.range) / 100) * 100;
    })
  );
  return { labels, series };
}

/* =========================================================
   OPSI CHART
   ========================================================= */
const chartOptions = {
    responsive: true,
    plugins: {
        legend: {
            display: true,
            position: 'bottom',
            labels: {
                usePointStyle: true,
                pointStyle: 'circle',
                boxWidth: 6,
                padding: 15,
            }
        },
        tooltip: {
            callbacks: {
                label: function(context) {
                    let label = context.dataset.label || '';
                    let value = context.parsed.y;
                    if (value >= 1000) {
                        value = (value / 1000) + 'k';
                    }
                    return label + ': ' + value;
                }
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                callback: function(value) {
                    return value >= 1000 ? value / 1000 + 'k' : value;
                },
                stepSize: 5000,
            },
            grid: { color: '#E5E7EB' }
        },
        x: { grid: { display: false } }
    },
    elements: {
        point: { radius: 4, hoverRadius: 6, backgroundColor: "#fff", borderWidth: 2 },
        line: { borderWidth: 2.5 }
    },
    interaction: { mode: "index", intersect: false },
    animation: { duration: 800, easing: "easeOutQuart" }
};

const barChartOptions = {
    ...chartOptions,
    elements: { bar: { borderRadius: 3 } },
    scales: {
        x: { offset: true, grid: { display: false } },
        y: chartOptions.scales.y
    }
};

function createGradient(chart, color) {
    const area = chart.chartArea;
    if (!area) return color; // fallback kalau chart belum dirender
    const g = chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
    g.addColorStop(0, color);
    g.addColorStop(1, "rgba(255,255,255,0)");
    return g;
}

/* =========================================================
   KONFIGURASI SEMUA CHART
   ========================================================= */
const chartConfigs = [
  {
    id: "chartKNRegstrasi", type: "bar", seed: 21,
    series: [
      { label: "Plat DK",     color: "#0095FF", base: 6000, range: 16000 },
      { label: "Plat Non DK", color: "#07E098", base: 8000, range: 15000 }
    ]
  },
  {
    id: "chartBDitindak", type: "bar", seed: 22,
    series: [
      { label: "Plat DK",     color: "#0095FF", base: 6000, range: 16000 },
      { label: "Plat Non DK", color: "#00E096", base: 8000, range: 15000 }
    ]
  },
  {
    id: "chartOnStay", type: "line", seed: 23,
    series: [
      { label: " Registrasi",     color: "#0095FF", fill: "#009DFF51", base: 4000, range: 15000 },
      { label: " Non Registrasi", color: "#00E096", fill: "#00E09653", base: 9000, range: 13000 }
    ]
  },
  {
    id: "chartOverStay", type: "line", seed: 24,
    series: [
      { label: " Registrasi",     color: "#0095FF", fill: "#009DFF51", base: 2000, range: 9000 },
      { label: " Non Registrasi", color: "#07E098", fill: "#00E09653", base: 9000, range: 12000 }
    ]
  }
];

/* =========================================================
   BUAT CHART + UPDATE SAAT TOMBOL DIKLIK
   ========================================================= */
const charts = {};

function buildDatasets(cfg, data) {
  return cfg.series.map((s, i) => {
    if (cfg.type === "bar") {
      return {
        label: s.label,
        data: data.series[i],
        backgroundColor: s.color,
        barThickness: "flex",
        categoryPercentage: 0.6,
        barPercentage: 0.7
      };
    }
    return {
      label: s.label,
      data: data.series[i],
      fill: true,
      backgroundColor: (ctx) => createGradient(ctx.chart, s.fill),
      borderColor: s.color,
      tension: 0.4,
      pointRadius: 4,
      pointBackgroundColor: s.color
    };
  });
}

chartConfigs.forEach(cfg => {
  const data = getChartData(cfg, "7");
  charts[cfg.id] = new Chart(document.getElementById(cfg.id), {
    type: cfg.type,
    data: { labels: data.labels, datasets: buildDatasets(cfg, data) },
    options: cfg.type === "bar" ? barChartOptions : chartOptions
  });
});

function updateChart(chartId, range) {
  const cfg = chartConfigs.find(c => c.id === chartId);
  const chart = charts[chartId];
  const data = getChartData(cfg, range);

  chart.data.labels = data.labels;
  chart.data.datasets.forEach((ds, i) => { ds.data = data.series[i]; });

  // titik pada line chart dikecilkan jika datanya banyak
  if (cfg.type === "line") {
    const r = data.labels.length > 14 ? 2 : 4;
    chart.data.datasets.forEach(ds => { ds.pointRadius = r; });
  }
  chart.update();
}

const ACTIVE = ["bg-blue-600", "text-white", "border-blue-600"];
const INACTIVE = ["text-gray-600"];

document.querySelectorAll(".range-group").forEach(group => {
  const chartId = group.dataset.chart;
  group.querySelectorAll(".range-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      group.querySelectorAll(".range-btn").forEach(b => {
        b.classList.remove(...ACTIVE);
        b.classList.add(...INACTIVE);
      });
      btn.classList.remove(...INACTIVE);
      btn.classList.add(...ACTIVE);
      updateChart(chartId, btn.dataset.range);
    });
  });
});
</script>


</body>
</html>