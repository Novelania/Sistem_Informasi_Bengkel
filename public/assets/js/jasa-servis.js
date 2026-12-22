/**
 * BengkelKu — Data Jasa Servis Module JavaScript
 * Client-side search (nama / kode jasa), category filter (Motor / Mobil),
 * pagination, and CRUD modals (Tambah, Detail, Edit, Hapus) on dummy data.
 */
(function () {
  "use strict";

  const seedEl = document.getElementById("servicesSeedData");
  const tableBody = document.getElementById("serviceTableBody");
  if (!seedEl || !tableBody) return;

  let services = [];
  try {
    services = JSON.parse(seedEl.textContent || "[]");
  } catch (err) {
    console.error("Gagal membaca data dummy jasa servis:", err);
    services = [];
  }

  let nextNumericId =
    services.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;

  // State
  let searchQuery = "";
  let activeCategory = "all";
  let pageSize = 8;
  let currentPage = 1;
  let pendingDeleteId = null;

  // DOM References
  const searchInput = document.getElementById("serviceSearchInput");
  const filterBtns = document.querySelectorAll("[data-category-filter]");
  const pageSizeSelect = document.getElementById("servicePageSize");
  const emptyState = document.getElementById("serviceEmptyState");
  const totalBadgeEl = document.getElementById("serviceTotalBadge");
  const rangeInfoEl = document.getElementById("serviceRangeInfo");
  const paginationEl = document.getElementById("servicePagination");

  // KPI Elements
  const kpiTotal = document.querySelector("#kpiJasaTotal .bk-stat-value");
  const kpiMotor = document.querySelector("#kpiJasaMotor .bk-stat-value");
  const kpiMobil = document.querySelector("#kpiJasaMobil .bk-stat-value");
  const kpiAktif = document.querySelector("#kpiJasaAktif .bk-stat-value");
  const kpiNonaktif = document.querySelector("#kpiJasaNonaktif .bk-stat-value");

  // Modals & Forms
  const addModalEl = document.getElementById("addServiceModal");
  const editModalEl = document.getElementById("editServiceModal");
  const detailModalEl = document.getElementById("detailServiceModal");
  const deleteModalEl = document.getElementById("deleteServiceModal");

  const addForm = document.getElementById("addServiceForm");
  const editForm = document.getElementById("editServiceForm");
  const confirmDeleteBtn = document.getElementById("confirmDeleteServiceBtn");
  const detailToEditBtn = document.getElementById("detailServiceToEditBtn");

  // Toast
  const toastEl = document.getElementById("jasaToast");
  const toastMessageEl = document.getElementById("jasaToastMessage");
  const toastIconEl = document.getElementById("jasaToastIcon");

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

  const formatRupiah = (amount) =>
    "Rp " + (Number(amount) || 0).toLocaleString("id-ID");

  const formatCode = (val) => String(val || "").trim().toUpperCase();

  const getCategoryMeta = (cat) => {
    const key = String(cat || "").toLowerCase();
    if (key === "motor") {
      return { cls: "is-motor", icon: "bi-bicycle", label: "Motor" };
    }
    if (key === "mobil") {
      return { cls: "is-mobil", icon: "bi-car-front-fill", label: "Mobil" };
    }
    return { cls: "is-both", icon: "bi-tools", label: "Motor & Mobil" };
  };

  const getStatusMeta = (status) => {
    const isActive = String(status || "").toLowerCase() === "aktif";
    return isActive
      ? { cls: "is-aktif", label: "Aktif" }
      : { cls: "is-nonaktif", label: "Nonaktif" };
  };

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

  const getFilteredServices = () => {
    const q = searchQuery.trim().toLowerCase();
    return services.filter((s) => {
      const catVal = String(s.kategori || "").toLowerCase();
      const catMatch =
        activeCategory === "all" ||
        catVal === activeCategory ||
        catVal === "motor & mobil";
      if (!catMatch) return false;
      if (!q) return true;
      return (
        String(s.nama || "").toLowerCase().includes(q) ||
        String(s.kode || "").toLowerCase().includes(q)
      );
    });
  };

  const updateKpis = () => {
    const total = services.length;
    const motor = services.filter((s) => {
      const cat = String(s.kategori || "").toLowerCase();
      return cat === "motor" || cat === "motor & mobil";
    }).length;
    const mobil = services.filter((s) => {
      const cat = String(s.kategori || "").toLowerCase();
      return cat === "mobil" || cat === "motor & mobil";
    }).length;
    const aktif = services.filter(
      (s) => String(s.status || "").toLowerCase() === "aktif"
    ).length;

    if (kpiTotal) kpiTotal.textContent = total.toLocaleString("id-ID");
    if (kpiMotor) kpiMotor.textContent = motor.toLocaleString("id-ID");
    if (kpiMobil) kpiMobil.textContent = mobil.toLocaleString("id-ID");
    if (kpiAktif) kpiAktif.textContent = aktif.toLocaleString("id-ID");

    if (kpiNonaktif) {
      kpiNonaktif.textContent = services.filter(
        (s) => String(s.status || "").toLowerCase() === "nonaktif"
      ).length.toLocaleString("id-ID");
    }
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
      `<li><button type="button" class="bk-page-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? "disabled" : ""
      } aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left"></i></button></li>`
    );

    const windowSize = 1;
    for (let p = 1; p <= totalPages; p += 1) {
      const isEdge = p === 1 || p === totalPages;
      const isNear = Math.abs(p - currentPage) <= windowSize;
      if (isEdge || isNear) {
        items.push(
          `<li><button type="button" class="bk-page-btn ${p === currentPage ? "active" : ""
          }" data-page="${p}" ${p === currentPage ? 'aria-current="page"' : ""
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
      `<li><button type="button" class="bk-page-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? "disabled" : ""
      } aria-label="Halaman berikutnya"><i class="bi bi-chevron-right"></i></button></li>`
    );

    paginationEl.innerHTML = items.join("");
  };

  const renderTable = () => {
    const filtered = getFilteredServices();
    const totalFiltered = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const endIdx = Math.min(startIdx + pageSize, totalFiltered);
    const pageRows = filtered.slice(startIdx, endIdx);

    if (totalBadgeEl) {
      totalBadgeEl.textContent = `${totalFiltered} layanan`;
    }

    if (emptyState) {
      emptyState.classList.toggle("d-none", pageRows.length > 0);
    }

    if (rangeInfoEl) {
      if (totalFiltered === 0) {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">0</strong> dari <strong class="text-dark">0</strong> layanan`;
      } else {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">${startIdx + 1}–${endIdx}</strong> dari <strong class="text-dark">${totalFiltered}</strong> layanan`;
      }
    }

    tableBody.innerHTML = pageRows
      .map((s, idx) => {
        const cat = getCategoryMeta(s.kategori);
        const status = getStatusMeta(s.status);

        return `
          <tr>
            <td class="fw-semibold text-muted tabular-nums">${startIdx + idx + 1}</td>
            <td><span class="bk-service-code">${escapeHtml(s.kode)}</span></td>
            <td>
              <div class="bk-customer-name">${escapeHtml(s.nama)}</div>
              <div class="bk-customer-code text-truncate" style="max-width: 240px;">${escapeHtml(s.deskripsi || "Layanan servis kendaraan")}</div>
            </td>
            <td>
              <span class="bk-cat-badge ${cat.cls}">
                <i class="bi ${cat.icon}"></i>
                <span>${escapeHtml(cat.label)}</span>
              </span>
            </td>
            <td>
              <span class="bk-duration-badge">
                <i class="bi bi-clock text-primary"></i>
                <span>${escapeHtml(s.durasi || s.estimasi || "-")}</span>
              </span>
            </td>
            <td class="text-end"><span class="bk-price-text">${escapeHtml(formatRupiah(s.harga))}</span></td>
            <td>
              <span class="bk-active-badge ${status.cls}">
                <span class="dot"></span>
                <span>${escapeHtml(status.label)}</span>
              </span>
            </td>
            <td class="text-center">
              <div class="bk-action-group">
                <button type="button"
                        class="bk-action-btn is-detail"
                        data-action="detail"
                        data-id="${escapeHtml(s.id)}"
                        title="Lihat detail jasa"
                        aria-label="Detail ${escapeHtml(s.kode)}">
                  <i class="bi bi-eye"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-edit"
                        data-action="edit"
                        data-id="${escapeHtml(s.id)}"
                        title="Edit jasa"
                        aria-label="Edit ${escapeHtml(s.kode)}">
                  <i class="bi bi-pencil"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-delete"
                        data-action="delete"
                        data-id="${escapeHtml(s.id)}"
                        title="Hapus jasa"
                        aria-label="Hapus ${escapeHtml(s.kode)}">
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
  const openDetailModal = (service) => {
    const status = getStatusMeta(service.status);

    document.getElementById("detailJasaKode").textContent = service.kode;
    document.getElementById("detailJasaNama").textContent = service.nama;
    document.getElementById("detailJasaKategori").textContent = service.kategori;
    document.getElementById("detailJasaEstimasi").textContent =
      service.durasi || service.estimasi || "-";
    document.getElementById("detailJasaHarga").textContent = formatRupiah(service.harga);
    document.getElementById("detailJasaDeskripsi").textContent =
      service.deskripsi || "Tidak ada deskripsi tambahan.";

    const statusBadge = document.getElementById("detailJasaStatusBadge");
    if (statusBadge) {
      statusBadge.className = "bk-active-badge " + status.cls;
      statusBadge.innerHTML = `<span class="dot"></span><span>${escapeHtml(status.label)}</span>`;
    }

    if (detailToEditBtn) {
      detailToEditBtn.setAttribute("data-id", String(service.id));
    }

    const modal = getModal(detailModalEl);
    if (modal) modal.show();
  };

  // Edit Modal

  const openEditModal = (service) => {
    document.getElementById("editServiceId").value = service.id;
    document.getElementById("editKode").value = service.kode;
    document.getElementById("editNama").value = service.nama;
    document.getElementById("editKategori").value = service.kategori;

    const duration = service.durasi || service.estimasi || "";
    document.getElementById("editEstimasi").value =
      Number.parseInt(duration, 10) || 1;

    document.getElementById("editHarga").value = Number(service.harga) || 0;
    document.getElementById("editStatus").value = service.status;
    document.getElementById("editDeskripsi").value = service.deskripsi || "";

    if (editForm) editForm.classList.remove("was-validated");

    const modal = getModal(editModalEl);
    if (modal) modal.show();
  };


  // Delete Modal
  const openDeleteModal = (service) => {
    pendingDeleteId = service.id;
    document.getElementById("deleteServiceCode").textContent = service.kode;
    document.getElementById("deleteServiceName").textContent = service.nama;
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

  // Events: Category Filter (Semua / Motor / Mobil)
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      activeCategory = (btn.getAttribute("data-category-filter") || "all").toLowerCase();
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
    const service = services.find((s) => Number(s.id) === id);
    if (!service) return;

    const action = btn.getAttribute("data-action");
    if (action === "detail") openDetailModal(service);
    if (action === "edit") openEditModal(service);
    if (action === "delete") openDeleteModal(service);
  });

  // Event: Quick Edit from Detail Modal
  if (detailToEditBtn) {
    detailToEditBtn.addEventListener("click", () => {
      const id = Number(detailToEditBtn.getAttribute("data-id"));
      const service = services.find((s) => Number(s.id) === id);
      if (!service) return;
      const detailModal = getModal(detailModalEl);
      if (detailModal) detailModal.hide();
      setTimeout(() => openEditModal(service), 180);
    });
  }


  // Event: Add Form Submit
  if (addForm) {
    const addCode = document.getElementById("addServiceCode");
    const addName = document.getElementById("addServiceName");
    const addCategory = document.getElementById("addServiceCategory");
    const addDuration = document.getElementById("addServiceDuration");
    const addPrice = document.getElementById("addServicePrice");
    const addStatus = document.getElementById("addServiceStatus");

    const generateCode = () => {
      const maxCode = services.reduce((max, item) => {
        const number = Number(String(item.kode || "").replace("JS-", ""));
        return Math.max(max, number || 0);
      }, 0);

      return `JS-${String(maxCode + 1).padStart(3, "0")}`;
    };

    if (addModalEl) {
      addModalEl.addEventListener("show.bs.modal", () => {
        if (addCode) addCode.value = generateCode();
      });
    }

    addForm.addEventListener("submit", (event) => {
      event.preventDefault();

      if (!addForm.checkValidity()) {
        addForm.classList.add("was-validated");
        return;
      }

      const duration = Number(addDuration.value);
      const price = Number(addPrice.value);

      if (duration < 1 || price < 0 || !Number.isFinite(price)) {
        addForm.classList.add("was-validated");
        return;
      }

      const newService = {
        id: nextNumericId++,
        kode: addCode.value,
        nama: addName.value.trim(),
        kategori: addCategory.value,
        durasi: `${duration} Menit`,
        harga: price,
        status: addStatus.value,
      };

      services.unshift(newService);

      addForm.reset();
      addForm.classList.remove("was-validated");

      renderTable();

      const modal = getModal(addModalEl);
      if (modal) modal.hide();

      showToast(`Jasa "${newService.nama}" berhasil ditambahkan.`, "success");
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

      const id = Number(document.getElementById("editServiceId").value);
      const idx = services.findIndex((s) => Number(s.id) === id);
      if (idx === -1) return;

      services[idx] = {
        ...services[idx],
        kode: formatCode(document.getElementById("editKode").value),
        nama: document.getElementById("editNama").value.trim(),
        kategori: document.getElementById("editKategori").value,
        durasi: `${Number(document.getElementById("editEstimasi").value)} Menit`,
        harga: Math.max(0, Number(document.getElementById("editHarga").value) || 0),
        status: document.getElementById("editStatus").value,
        deskripsi: document.getElementById("editDeskripsi").value.trim(),
      };

      renderTable();
      const editModal = getModal(editModalEl);
      if (editModal) editModal.hide();
      showToast(`Jasa "${services[idx].nama}" berhasil diperbarui (dummy).`, "warning");
    });
  }

  // Event: Confirm Delete
  if (confirmDeleteBtn) {
    confirmDeleteBtn.addEventListener("click", () => {
      if (pendingDeleteId === null) return;
      const target = services.find((s) => Number(s.id) === pendingDeleteId);
      services = services.filter((s) => Number(s.id) !== pendingDeleteId);
      pendingDeleteId = null;

      renderTable();
      const deleteModal = getModal(deleteModalEl);
      if (deleteModal) deleteModal.hide();
      if (target) {
        showToast(`Jasa "${target.nama}" dihapus dari tampilan dummy.`, "danger");
      }
    });
  }

  // Initial Render
  renderTable();
})();
