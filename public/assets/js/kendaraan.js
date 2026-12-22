/**
 * BengkelKu — Data Kendaraan Module JavaScript
 * Client-side search (plat, pemilik, merek, tipe), Motor/Mobil filter,
 * pagination, and CRUD modals (Tambah, Detail, Edit, Hapus) on dummy data.
 */
(function () {
  "use strict";

  const seedEl = document.getElementById("vehiclesSeedData");
  const tableBody = document.getElementById("vehicleTableBody");
  if (!seedEl || !tableBody) return;

  let vehicles = [];
  try {
    vehicles = JSON.parse(seedEl.textContent || "[]");
  } catch (err) {
    console.error("Gagal membaca data dummy kendaraan:", err);
    vehicles = [];
  }

  let nextNumericId =
    vehicles.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;

  // State
  let searchQuery = "";
  let activeType = "all";
  let pageSize = 8;
  let currentPage = 1;
  let pendingDeleteId = null;

  // DOM References
  const searchInput = document.getElementById("vehicleSearchInput");
  const filterBtns = document.querySelectorAll("[data-type-filter]");
  const pageSizeSelect = document.getElementById("vehiclePageSize");
  const emptyState = document.getElementById("vehicleEmptyState");
  const totalBadgeEl = document.getElementById("vehicleTotalBadge");
  const rangeInfoEl = document.getElementById("vehicleRangeInfo");
  const paginationEl = document.getElementById("vehiclePagination");

  // KPI Elements
  const kpiTotal = document.querySelector("#kpiKendaraanTotal .bk-stat-value");
  const kpiMotor = document.querySelector("#kpiKendaraanMotor .bk-stat-value");
  const kpiMobil = document.querySelector("#kpiKendaraanMobil .bk-stat-value");
  const kpiAktif = document.querySelector("#kpiKendaraanAktif .bk-stat-value");

  // Modals & Forms
  const addModalEl = document.getElementById("addVehicleModal");
  const editModalEl = document.getElementById("editVehicleModal");
  const detailModalEl = document.getElementById("detailVehicleModal");
  const deleteModalEl = document.getElementById("deleteVehicleModal");

  const addForm = document.getElementById("addVehicleForm");
  const editForm = document.getElementById("editVehicleForm");
  const confirmDeleteBtn = document.getElementById("confirmDeleteVehicleBtn");
  const detailToEditBtn = document.getElementById("detailVehicleToEditBtn");

  // Toast
  const toastEl = document.getElementById("kendaraanToast");
  const toastMessageEl = document.getElementById("kendaraanToastMessage");
  const toastIconEl = document.getElementById("kendaraanToastIcon");

  const getModal = (el) => {
    if (!el || typeof window.bootstrap === "undefined") return null;
    return window.bootstrap.Modal.getOrCreateInstance(el);
  };

  const escapeHtml = (str) =>
    String(str ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");

  const formatPlate = (val) => String(val || "").trim().toUpperCase();

  const showToast = (message, type = "success") => {
    if (!toastEl || !toastMessageEl || typeof window.bootstrap === "undefined") return;
    toastMessageEl.textContent = message;
    if (toastIconEl) {
      if (type === "danger") {
        toastIconEl.className = "bi bi-trash3-fill text-danger";
      } else if (type === "warning") {
        toastIconEl.className = "bi bi-pencil-square text-warning";
      } else {
        toastIconEl.className = "bi bi-check-circle-fill text-success";
      }
    }
    window.bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2800 }).show();
  };

  const getFilteredVehicles = () => {
    const q = searchQuery.trim().toLowerCase();
    return vehicles.filter((v) => {
      const typeMatch =
        activeType === "all" || String(v.jenis || "").toLowerCase() === activeType;
      if (!typeMatch) return false;
      if (!q) return true;
      const hay = [v.plat, v.pemilik, v.merek, v.tipe, v.jenis, v.tahun]
        .join(" ")
        .toLowerCase();
      return hay.includes(q);
    });
  };

  const updateKpis = () => {
    const total = vehicles.length;
    const motorCount = vehicles.filter(
      (v) => String(v.jenis || "").toLowerCase() === "motor"
    ).length;
    const mobilCount = vehicles.filter(
      (v) => String(v.jenis || "").toLowerCase() === "mobil"
    ).length;
    const activeCount = vehicles.filter((v) => Boolean(v.aktif_servis)).length;

    if (kpiTotal) kpiTotal.textContent = total.toLocaleString("id-ID");
    if (kpiMotor) kpiMotor.textContent = motorCount.toLocaleString("id-ID");
    if (kpiMobil) kpiMobil.textContent = mobilCount.toLocaleString("id-ID");
    if (kpiAktif) kpiAktif.textContent = activeCount.toLocaleString("id-ID");
  };

  const renderPagination = (totalItems, totalPages) => {
    if (!paginationEl) return;
    if (totalItems === 0 || totalPages <= 1) {
      paginationEl.innerHTML =
        totalItems > 0
          ? `<li><button type="button" class="bk-page-btn active" disabled>1</button></li>`
          : "";
      return;
    }

    const items = [];
    items.push(
      `<li><button type="button" class="bk-page-btn" data-page="${currentPage - 1}" ${
        currentPage === 1 ? "disabled" : ""
      } aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left"></i></button></li>`
    );

    const windowSize = 1;
    for (let p = 1; p <= totalPages; p += 1) {
      const isEdge = p === 1 || p === totalPages;
      const isNear = Math.abs(p - currentPage) <= windowSize;
      if (isEdge || isNear) {
        items.push(
          `<li><button type="button" class="bk-page-btn ${
            p === currentPage ? "active" : ""
          }" data-page="${p}" ${
            p === currentPage ? 'aria-current="page"' : ""
          }>${p}</button></li>`
        );
      } else if (
        p === currentPage - windowSize - 1 ||
        p === currentPage + windowSize + 1
      ) {
        items.push(`<li class="bk-page-ellipsis">&hellip;</li>`);
      }
    }

    items.push(
      `<li><button type="button" class="bk-page-btn" data-page="${currentPage + 1}" ${
        currentPage === totalPages ? "disabled" : ""
      } aria-label="Halaman berikutnya"><i class="bi bi-chevron-right"></i></button></li>`
    );

    paginationEl.innerHTML = items.join("");
  };

  const renderTable = () => {
    const filtered = getFilteredVehicles();
    const totalFiltered = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const endIdx = Math.min(startIdx + pageSize, totalFiltered);
    const pageRows = filtered.slice(startIdx, endIdx);

    if (totalBadgeEl) {
      totalBadgeEl.textContent = `${totalFiltered} kendaraan`;
    }

    if (emptyState) {
      emptyState.classList.toggle("d-none", pageRows.length > 0);
    }

    if (rangeInfoEl) {
      if (totalFiltered === 0) {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">0</strong> dari <strong class="text-dark">0</strong> kendaraan`;
      } else {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">${startIdx + 1}–${endIdx}</strong> dari <strong class="text-dark">${totalFiltered}</strong> kendaraan`;
      }
    }

    tableBody.innerHTML = pageRows
      .map((v, idx) => {
        const isMotor = String(v.jenis || "").toLowerCase() === "motor";
        const typeClass = isMotor ? "is-motor" : "is-mobil";
        const typeIcon = isMotor ? "bi-bicycle" : "bi-car-front-fill";
        const serviceHint = v.aktif_servis
          ? `<div class="bk-service-indicator"><span class="dot"></span><span>Sedang servis</span></div>`
          : "";

        return `
          <tr>
            <td class="fw-semibold text-muted tabular-nums">${startIdx + idx + 1}</td>
            <td>
              <div class="bk-plate-pill">${escapeHtml(v.plat)}</div>
              ${serviceHint}
            </td>
            <td>
              <div class="bk-customer-name">${escapeHtml(v.pemilik)}</div>
              <div class="bk-customer-code">${escapeHtml(v.telepon || "-")}</div>
            </td>
            <td>
              <span class="bk-type-badge ${typeClass}">
                <i class="bi ${typeIcon}"></i>
                <span>${escapeHtml(v.jenis)}</span>
              </span>
            </td>
            <td class="bk-brand-cell">${escapeHtml(v.merek)}</td>
            <td>${escapeHtml(v.tipe)}</td>
            <td><span class="bk-year-badge">${escapeHtml(v.tahun)}</span></td>
            <td class="text-center">
              <div class="bk-action-group">
                <button type="button"
                        class="bk-action-btn is-detail"
                        data-action="detail"
                        data-id="${escapeHtml(v.id)}"
                        title="Lihat detail kendaraan"
                        aria-label="Detail ${escapeHtml(v.plat)}">
                  <i class="bi bi-eye"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-edit"
                        data-action="edit"
                        data-id="${escapeHtml(v.id)}"
                        title="Edit kendaraan"
                        aria-label="Edit ${escapeHtml(v.plat)}">
                  <i class="bi bi-pencil"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-delete"
                        data-action="delete"
                        data-id="${escapeHtml(v.id)}"
                        title="Hapus kendaraan"
                        aria-label="Hapus ${escapeHtml(v.plat)}">
                  <i class="bi bi-trash3"></i>
                </button>
              </div>
            </td>
          </tr>
        `;
      })
      .join("");

    renderPagination(totalFiltered, totalPages);
    updateKpis();
  };

  // Detail Modal
  const openDetailModal = (vehicle) => {
    const isMotor = String(vehicle.jenis || "").toLowerCase() === "motor";
    const heroIcon = document.getElementById("detailVehIcon");
    if (heroIcon) {
      heroIcon.innerHTML = `<i class="bi ${isMotor ? "bi-bicycle" : "bi-car-front-fill"}"></i>`;
    }

    document.getElementById("detailVehName").textContent = `${vehicle.merek} ${vehicle.tipe}`;
    document.getElementById("detailVehPlate").textContent = vehicle.plat;
    document.getElementById("detailVehOwner").textContent = vehicle.pemilik;
    document.getElementById("detailVehPhone").textContent = vehicle.telepon || "-";
    document.getElementById("detailVehType").textContent = vehicle.jenis;
    document.getElementById("detailVehBrand").textContent = vehicle.merek;
    document.getElementById("detailVehModel").textContent = vehicle.tipe;
    document.getElementById("detailVehYear").textContent = vehicle.tahun;
    document.getElementById("detailVehColor").textContent = vehicle.warna || "-";
    document.getElementById("detailVehNotes").textContent =
      vehicle.catatan || "Tidak ada catatan khusus.";

    const statusBadge = document.getElementById("detailVehServiceBadge");
    if (statusBadge) {
      if (vehicle.aktif_servis) {
        statusBadge.className = "bk-status-badge bk-status-dikerjakan";
        statusBadge.innerHTML = `<span class="bk-status-dot"></span><span>Aktif Servis</span>`;
      } else {
        statusBadge.className = "bk-status-badge bk-status-selesai";
        statusBadge.innerHTML = `<span class="bk-status-dot"></span><span>Tidak dalam Servis</span>`;
      }
    }

    if (detailToEditBtn) {
      detailToEditBtn.setAttribute("data-id", String(vehicle.id));
    }

    const modal = getModal(detailModalEl);
    if (modal) modal.show();
  };

  // Edit Modal
  const openEditModal = (vehicle) => {
    document.getElementById("editVehicleId").value = vehicle.id;
    document.getElementById("editVehiclePlateLabel").textContent = vehicle.plat;
    document.getElementById("editPlat").value = vehicle.plat;
    document.getElementById("editPemilik").value = vehicle.pemilik;
    document.getElementById("editTelepon").value = vehicle.telepon || "";
    document.getElementById("editJenis").value = vehicle.jenis;
    document.getElementById("editMerek").value = vehicle.merek;
    document.getElementById("editTipe").value = vehicle.tipe;
    document.getElementById("editTahun").value = vehicle.tahun;
    document.getElementById("editWarna").value = vehicle.warna || "";
    document.getElementById("editAktifServis").checked = Boolean(vehicle.aktif_servis);
    document.getElementById("editCatatan").value = vehicle.catatan || "";

    if (editForm) editForm.classList.remove("was-validated");
    const modal = getModal(editModalEl);
    if (modal) modal.show();
  };

  // Delete Modal
  const openDeleteModal = (vehicle) => {
    pendingDeleteId = vehicle.id;
    document.getElementById("deleteVehiclePlate").textContent = vehicle.plat;
    document.getElementById("deleteVehicleName").textContent = `${vehicle.merek} ${vehicle.tipe}`;
    const modal = getModal(deleteModalEl);
    if (modal) modal.show();
  };

  // Events: Search
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      searchQuery = searchInput.value;
      currentPage = 1;
      renderTable();
    });
  }

  // Events: Motor / Mobil Filter
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      activeType = (btn.getAttribute("data-type-filter") || "all").toLowerCase();
      filterBtns.forEach((b) => {
        b.classList.remove("active");
        b.setAttribute("aria-pressed", "false");
      });
      btn.classList.add("active");
      btn.setAttribute("aria-pressed", "true");
      currentPage = 1;
      renderTable();
    });
  });

  // Events: Page Size
  if (pageSizeSelect) {
    pageSize = Number(pageSizeSelect.value) || 8;
    pageSizeSelect.addEventListener("change", () => {
      pageSize = Number(pageSizeSelect.value) || 8;
      currentPage = 1;
      renderTable();
    });
  }

  // Events: Pagination
  if (paginationEl) {
    paginationEl.addEventListener("click", (event) => {
      const btn = event.target.closest("button[data-page]");
      if (!btn || btn.disabled) return;
      const targetPage = Number(btn.getAttribute("data-page"));
      if (targetPage && targetPage !== currentPage) {
        currentPage = targetPage;
        renderTable();
      }
    });
  }

  // Events: Row Actions
  tableBody.addEventListener("click", (event) => {
    const btn = event.target.closest("button[data-action]");
    if (!btn) return;
    const id = Number(btn.getAttribute("data-id"));
    const vehicle = vehicles.find((v) => Number(v.id) === id);
    if (!vehicle) return;

    const action = btn.getAttribute("data-action");
    if (action === "detail") openDetailModal(vehicle);
    if (action === "edit") openEditModal(vehicle);
    if (action === "delete") openDeleteModal(vehicle);
  });

  // Event: Quick Edit from Detail Modal
  if (detailToEditBtn) {
    detailToEditBtn.addEventListener("click", () => {
      const id = Number(detailToEditBtn.getAttribute("data-id"));
      const vehicle = vehicles.find((v) => Number(v.id) === id);
      if (!vehicle) return;
      const detailModal = getModal(detailModalEl);
      if (detailModal) detailModal.hide();
      setTimeout(() => openEditModal(vehicle), 180);
    });
  }

  // Event: Add Form Submit
  if (addForm) {
    addForm.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!addForm.checkValidity()) {
        addForm.classList.add("was-validated");
        return;
      }

      const newId = nextNumericId;
      nextNumericId += 1;

      const newVehicle = {
        id: newId,
        plat: formatPlate(document.getElementById("addPlat").value),
        pemilik: document.getElementById("addPemilik").value.trim(),
        telepon: document.getElementById("addTelepon").value.trim(),
        jenis: document.getElementById("addJenis").value,
        merek: document.getElementById("addMerek").value.trim(),
        tipe: document.getElementById("addTipe").value.trim(),
        tahun: Number(document.getElementById("addTahun").value) || 2026,
        warna: document.getElementById("addWarna").value.trim(),
        aktif_servis: document.getElementById("addAktifServis").checked,
        catatan: document.getElementById("addCatatan").value.trim(),
      };

      vehicles.unshift(newVehicle);
      currentPage = 1;
      searchQuery = "";
      activeType = "all";
      if (searchInput) searchInput.value = "";
      filterBtns.forEach((b) => {
        const isAll = b.getAttribute("data-type-filter") === "all";
        b.classList.toggle("active", isAll);
        b.setAttribute("aria-pressed", isAll ? "true" : "false");
      });
      renderTable();

      addForm.reset();
      addForm.classList.remove("was-validated");
      const addModal = getModal(addModalEl);
      if (addModal) addModal.hide();
      showToast(`Kendaraan "${newVehicle.plat}" berhasil ditambahkan (dummy).`, "success");
    });
  }

  // Event: Edit Form Submit
  if (editForm) {
    editForm.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!editForm.checkValidity()) {
        editForm.classList.add("was-validated");
        return;
      }

      const id = Number(document.getElementById("editVehicleId").value);
      const idx = vehicles.findIndex((v) => Number(v.id) === id);
      if (idx === -1) return;

      vehicles[idx] = {
        ...vehicles[idx],
        plat: formatPlate(document.getElementById("editPlat").value),
        pemilik: document.getElementById("editPemilik").value.trim(),
        telepon: document.getElementById("editTelepon").value.trim(),
        jenis: document.getElementById("editJenis").value,
        merek: document.getElementById("editMerek").value.trim(),
        tipe: document.getElementById("editTipe").value.trim(),
        tahun: Number(document.getElementById("editTahun").value) || vehicles[idx].tahun,
        warna: document.getElementById("editWarna").value.trim(),
        aktif_servis: document.getElementById("editAktifServis").checked,
        catatan: document.getElementById("editCatatan").value.trim(),
      };

      renderTable();
      const editModal = getModal(editModalEl);
      if (editModal) editModal.hide();
      showToast(`Data "${vehicles[idx].plat}" berhasil diperbarui (dummy).`, "warning");
    });
  }

  // Event: Confirm Delete
  if (confirmDeleteBtn) {
    confirmDeleteBtn.addEventListener("click", () => {
      if (pendingDeleteId === null) return;
      const target = vehicles.find((v) => Number(v.id) === pendingDeleteId);
      vehicles = vehicles.filter((v) => Number(v.id) !== pendingDeleteId);
      pendingDeleteId = null;

      renderTable();
      const deleteModal = getModal(deleteModalEl);
      if (deleteModal) deleteModal.hide();
      if (target) {
        showToast(`Kendaraan "${target.plat}" dihapus dari tampilan dummy.`, "danger");
      }
    });
  }

  // Initial Render
  renderTable();
})();
