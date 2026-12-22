/**
 * BengkelKu Admin Dashboard JavaScript
 * Handles responsive sidebar, revenue chart (Chart.js), table search/filter,
 * and service queue detail modal.
 */
(function () {
  "use strict";

  const formatRupiah = (amount) => {
    const number = Number(amount) || 0;
    return "Rp " + number.toLocaleString("id-ID");
  };

  const formatRupiahCompact = (amount) => {
    const value = Number(amount) || 0;
    if (value >= 1_000_000) {
      const jt = value / 1_000_000;
      return "Rp " + (jt % 1 === 0 ? jt.toFixed(0) : jt.toFixed(1).replace(".", ",")) + " jt";
    }
    if (value >= 1_000) {
      return "Rp " + Math.round(value / 1_000) + " rb";
    }
    return formatRupiah(value);
  };

  /**
   * 1. Sidebar Toggle (Mobile Drawer + Desktop Collapse)
   */
  function initSidebar() {
    const app = document.getElementById("bkApp");
    const sidebar = document.getElementById("bkSidebar");
    const backdrop = document.getElementById("bkSidebarBackdrop");
    const toggleBtn = document.getElementById("sidebarToggle");
    const closeBtn = document.getElementById("sidebarClose");

    if (!app || !sidebar) return;

    const isDesktop = () => window.matchMedia("(min-width: 992px)").matches;

    // Restore desktop collapsed preference
    try {
      if (isDesktop() && localStorage.getItem("bk_sidebar_collapsed") === "1") {
        app.classList.add("sidebar-collapsed");
      }
    } catch (_) {
      // Ignore storage access errors
    }

    const closeMobileSidebar = () => {
      sidebar.classList.remove("mobile-open");
      if (backdrop) backdrop.classList.remove("show");
      document.body.classList.remove("overflow-hidden");
    };

    const openMobileSidebar = () => {
      sidebar.classList.add("mobile-open");
      if (backdrop) backdrop.classList.add("show");
      document.body.classList.add("overflow-hidden");
    };

    if (toggleBtn) {
      toggleBtn.addEventListener("click", () => {
        if (isDesktop()) {
          const collapsed = app.classList.toggle("sidebar-collapsed");
          try {
            localStorage.setItem("bk_sidebar_collapsed", collapsed ? "1" : "0");
          } catch (_) {}
          // Trigger resize so Chart.js reflows cleanly
          setTimeout(() => window.dispatchEvent(new Event("resize")), 240);
        } else if (sidebar.classList.contains("mobile-open")) {
          closeMobileSidebar();
        } else {
          openMobileSidebar();
        }
      });
    }

    if (closeBtn) {
      closeBtn.addEventListener("click", closeMobileSidebar);
    }

    if (backdrop) {
      backdrop.addEventListener("click", closeMobileSidebar);
    }

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && sidebar.classList.contains("mobile-open")) {
        closeMobileSidebar();
      }
    });

    window.addEventListener("resize", () => {
      if (isDesktop()) {
        closeMobileSidebar();
      }
    });
  }

  /**
   * 2. Revenue Chart (Chart.js)
   * Reads dataset JSON from <script id="revenueChartData" type="application/json">
   */
  function initRevenueChart() {
    const canvas = document.getElementById("revenueChart");
    const dataEl = document.getElementById("revenueChartData");

    if (!canvas || !dataEl || typeof window.Chart === "undefined") {
      return;
    }

    let chartData;
    try {
      chartData = JSON.parse(dataEl.textContent || "{}");
    } catch (err) {
      console.error("Gagal membaca data grafik pendapatan:", err);
      return;
    }

    const totalEl = document.getElementById("chartTotalValue");
    const avgEl = document.getElementById("chartAvgValue");
    const peakEl = document.getElementById("chartPeakValue");
    const periodBtns = document.querySelectorAll("[data-chart-period]");

    const defaultKey = chartData["7d"] ? "7d" : Object.keys(chartData)[0];
    if (!defaultKey) return;

    const ctx = canvas.getContext("2d");

    const buildGradient = () => {
      const gradient = ctx.createLinearGradient(0, 0, 0, 270);
      gradient.addColorStop(0, "rgba(37, 99, 235, 0.28)");
      gradient.addColorStop(0.65, "rgba(37, 99, 235, 0.06)");
      gradient.addColorStop(1, "rgba(37, 99, 235, 0)");
      return gradient;
    };

    const updateSummary = (series) => {
      const values = Array.isArray(series.values) ? series.values : [];
      if (!values.length) return;
      const total = values.reduce((acc, v) => acc + Number(v || 0), 0);
      const avg = total / values.length;
      const maxVal = Math.max(...values);
      const maxIdx = values.indexOf(maxVal);
      const peakLabel = (series.labels && series.labels[maxIdx]) || "-";

      if (totalEl) totalEl.textContent = formatRupiah(total);
      if (avgEl) avgEl.textContent = formatRupiah(Math.round(avg));
      if (peakEl) peakEl.textContent = `${formatRupiahCompact(maxVal)} (${peakLabel})`;
    };

    const initialSeries = chartData[defaultKey];
    updateSummary(initialSeries);

    const chart = new window.Chart(ctx, {
      type: "line",
      data: {
        labels: initialSeries.labels || [],
        datasets: [
          {
            label: "Pendapatan",
            data: initialSeries.values || [],
            borderColor: "#2563EB",
            backgroundColor: buildGradient(),
            borderWidth: 2.8,
            fill: true,
            tension: 0.38,
            pointBackgroundColor: "#FFFFFF",
            pointBorderColor: "#0F2744",
            pointBorderWidth: 2.2,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointHoverBackgroundColor: "#2563EB",
            pointHoverBorderColor: "#FFFFFF",
            pointHoverBorderWidth: 2,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: "index",
          intersect: false,
        },
        plugins: {
          legend: {
            display: false,
          },
          tooltip: {
            backgroundColor: "#0B1B3B",
            titleColor: "#CBD5E1",
            bodyColor: "#FFFFFF",
            titleFont: { family: "Inter", size: 12, weight: "500" },
            bodyFont: { family: "Inter", size: 13, weight: "700" },
            padding: 12,
            cornerRadius: 10,
            displayColors: false,
            callbacks: {
              label: (context) => formatRupiah(context.parsed.y),
            },
          },
        },
        scales: {
          x: {
            grid: {
              display: false,
            },
            border: {
              display: false,
            },
            ticks: {
              color: "#64748B",
              font: {
                family: "Inter",
                size: 11.5,
                weight: "500",
              },
              padding: 8,
            },
          },
          y: {
            beginAtZero: true,
            grid: {
              color: "#EEF2F6",
              drawTicks: false,
            },
            border: {
              display: false,
              dash: [4, 4],
            },
            ticks: {
              color: "#64748B",
              font: {
                family: "Inter",
                size: 11.5,
                weight: "500",
              },
              padding: 10,
              maxTicksLimit: 6,
              callback: (value) => formatRupiahCompact(value),
            },
          },
        },
      },
    });

    periodBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const key = btn.getAttribute("data-chart-period");
        if (!key || !chartData[key]) return;

        periodBtns.forEach((b) => {
          b.classList.remove("active");
          b.setAttribute("aria-pressed", "false");
        });
        btn.classList.add("active");
        btn.setAttribute("aria-pressed", "true");

        const series = chartData[key];
        chart.data.labels = series.labels || [];
        chart.data.datasets[0].data = series.values || [];
        chart.update();
        updateSummary(series);
      });
    });
  }

  /**
   * 3. Service Queue Table Search & Status Filter
   */
  function initQueueTableFilter() {
    const searchInput = document.getElementById("queueSearchInput");
    const filterButtons = document.querySelectorAll("[data-status-filter]");
    const tableBody = document.getElementById("queueTableBody");
    const emptyState = document.getElementById("queueEmptyState");
    const visibleCountEl = document.getElementById("queueVisibleCount");

    if (!tableBody) return;

    const rows = Array.from(tableBody.querySelectorAll("tr[data-status]"));
    let activeStatus = "all";

    const applyFilters = () => {
      const query = (searchInput ? searchInput.value : "").trim().toLowerCase();
      let visibleCount = 0;

      rows.forEach((row) => {
        const rowStatus = (row.getAttribute("data-status") || "").toLowerCase();
        const rowText = row.textContent.toLowerCase();

        const matchesStatus = activeStatus === "all" || rowStatus === activeStatus;
        const matchesQuery = !query || rowText.includes(query);

        const isVisible = matchesStatus && matchesQuery;
        row.classList.toggle("d-none", !isVisible);
        if (isVisible) visibleCount += 1;
      });

      if (emptyState) {
        emptyState.classList.toggle("d-none", visibleCount > 0);
      }

      if (visibleCountEl) {
        visibleCountEl.textContent = String(visibleCount);
      }
    };

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        activeStatus = (btn.getAttribute("data-status-filter") || "all").toLowerCase();
        filterButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        applyFilters();
      });
    });

    if (searchInput) {
      searchInput.addEventListener("input", applyFilters);
    }
  }

  /**
   * 4. Service Queue Detail Modal
   */
  function initServiceDetailModal() {
    const modalEl = document.getElementById("serviceDetailModal");
    if (!modalEl) return;

    const statusClassMap = {
      antre: "bk-status-antre",
      dikerjakan: "bk-status-dikerjakan",
      selesai: "bk-status-selesai",
    };

    modalEl.addEventListener("show.bs.modal", (event) => {
      const trigger = event.relatedTarget;
      if (!trigger) return;

      const setField = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.textContent = value || "-";
      };

      const status = trigger.getAttribute("data-status") || "Antre";
      const statusKey = status.toLowerCase();

      setField("detailKode", trigger.getAttribute("data-kode"));
      setField("detailWaktu", trigger.getAttribute("data-waktu"));
      setField("detailPelanggan", trigger.getAttribute("data-pelanggan"));
      setField("detailTelepon", trigger.getAttribute("data-telepon"));
      setField("detailKendaraan", trigger.getAttribute("data-kendaraan"));
      setField("detailPlat", trigger.getAttribute("data-plat"));
      setField("detailJenis", trigger.getAttribute("data-jenis"));
      setField("detailLayanan", trigger.getAttribute("data-layanan"));
      setField("detailMekanik", trigger.getAttribute("data-mekanik"));
      setField("detailEstimasi", trigger.getAttribute("data-estimasi"));

      const statusBadge = document.getElementById("detailStatusBadge");
      const statusText = document.getElementById("detailStatusText");
      if (statusBadge && statusText) {
        statusBadge.className = "bk-status-badge " + (statusClassMap[statusKey] || "bk-status-antre");
        statusText.textContent = status;
      }
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    initSidebar();
    initRevenueChart();
    initQueueTableFilter();
    initServiceDetailModal();
  });
})();
