/**
 * BengkelKu — Data Pelanggan Module JavaScript
 * Client-side search, pagination, and CRUD modals (Tambah, Detail, Edit, Hapus)
 * using dummy seed data embedded by CI4 View.
 *
 * Saat integrasi backend nanti, event submit form tinggal diarahkan ke endpoint
 * API / controller CI4.
 */
(function () {
  "use strict";

  const seedEl = document.getElementById("customersSeedData");
  const tableBody = document.getElementById("customerTableBody");
  if (!seedEl || !tableBody) return;

  let customers = [];
  try {
    customers = JSON.parse(seedEl.textContent || "[]");
  } catch (err) {
    console.error("Gagal membaca data dummy pelanggan:", err);
    customers = [];
  }

  let nextNumericId =
    customers.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;

  // State
  let searchQuery = "";
  let pageSize = 8;
  let currentPage = 1;
  let pendingDeleteId = null;

  // DOM References
  const searchInput = document.getElementById("customerSearchInput");
  const pageSizeSelect = document.getElementById("customerPageSize");
  const emptyState = document.getElementById("customerEmptyState");
  const totalBadgeEl = document.getElementById("customerTotalBadge");
  const rangeInfoEl = document.getElementById("customerRangeInfo");
  const paginationEl = document.getElementById("customerPagination");

  // KPI Elements (rendered by stat_card wrapper)
  const kpiTotalCustomers = document.querySelector("#kpiTotalPelanggan .bk-stat-value");
  const kpiTotalVehicles = document.querySelector("#kpiTotalKendaraan .bk-stat-value");
  const kpiAvgVehicles = document.querySelector("#kpiRataKendaraan .bk-stat-value");

  // Modals
  const addModalEl = document.getElementById("addCustomerModal");
  const editModalEl = document.getElementById("editCustomerModal");
  const detailModalEl = document.getElementById("detailCustomerModal");
  const deleteModalEl = document.getElementById("deleteCustomerModal");

  const addForm = document.getElementById("addCustomerForm");
  const editForm = document.getElementById("editCustomerForm");
  const confirmDeleteBtn = document.getElementById("confirmDeleteCustomerBtn");

  // Toast
  const toastEl = document.getElementById("pelangganToast");
  const toastMessageEl = document.getElementById("pelangganToastMessage");
  const toastIconEl = document.getElementById("pelangganToastIcon");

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

  const getInitials = (name) => {
    const parts = String(name || "")
      .trim()
      .split(/\s+/)
      .filter(Boolean);
    if (!parts.length) return "PL";
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
  };

  const getAvatarTone = (id) => {
    const tones = ["", "tone-navy", "tone-emerald", "tone-amber"];
    return tones[Math.abs(Number(id) || 0) % tones.length];
  };

  const formatCode = (id) => "PLG-" + String(id).padStart(3, "0");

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

  const getFilteredCustomers = () => {
    const q = searchQuery.trim().toLowerCase();
    if (!q) return customers;
    return customers.filter((c) => {
      const hay = [c.kode, c.nama, c.telepon, c.alamat, c.email]
        .join(" ")
        .toLowerCase();
      return hay.includes(q);
    });
  };

  const updateKpis = () => {
    const totalCustomers = customers.length;
    const totalVehicles = customers.reduce(
      (sum, c) => sum + (Number(c.jumlah_kendaraan) || 0),
      0
    );
    const avg = totalCustomers > 0 ? (totalVehicles / totalCustomers).toFixed(1) : "0";

    if (kpiTotalCustomers) kpiTotalCustomers.textContent = totalCustomers.toLocaleString("id-ID");
    if (kpiTotalVehicles) kpiTotalVehicles.textContent = totalVehicles.toLocaleString("id-ID");
    if (kpiAvgVehicles) kpiAvgVehicles.textContent = String(avg).replace(".", ",");
  };

  const renderPagination = (totalItems, totalPages) => {
    if (!paginationEl) return;
    if (totalItems === 0 || totalPages <= 1) {
      paginationEl.innerHTML = totalItems > 0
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
    const filtered = getFilteredCustomers();
    const totalFiltered = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const endIdx = Math.min(startIdx + pageSize, totalFiltered);
    const pageRows = filtered.slice(startIdx, endIdx);

    if (totalBadgeEl) {
      totalBadgeEl.textContent = `${totalFiltered} pelanggan`;
    }

    if (emptyState) {
      emptyState.classList.toggle("d-none", pageRows.length > 0);
    }

    if (rangeInfoEl) {
      if (totalFiltered === 0) {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">0</strong> dari <strong class="text-dark">0</strong> pelanggan`;
      } else {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">${startIdx + 1}–${endIdx}</strong> dari <strong class="text-dark">${totalFiltered}</strong> pelanggan`;
      }
    }

    tableBody.innerHTML = pageRows
      .map((c, idx) => {
        const rowNumber = startIdx + idx + 1;
        const count = Number(c.jumlah_kendaraan) || 0;
        const initials = getInitials(c.nama);
        const tone = getAvatarTone(c.id);
        return `
          <tr>
            <td class="fw-semibold text-muted tabular-nums">${rowNumber}</td>
            <td>
              <div class="bk-customer-cell">
                <div class="bk-customer-avatar ${tone}">${escapeHtml(initials)}</div>
                <div class="min-w-0">
                  <div class="bk-customer-name text-truncate">${escapeHtml(c.nama)}</div>
                  <div class="bk-customer-code">${escapeHtml(c.kode)} &bull; ${escapeHtml(c.terdaftar || "2026")}</div>
                </div>
              </div>
            </td>
            <td>
              <a href="tel:${escapeHtml(c.telepon)}" class="bk-phone-link">
                <i class="bi bi-telephone text-primary"></i>
                <span>${escapeHtml(c.telepon)}</span>
              </a>
            </td>
            <td>
              <div class="bk-address-text" title="${escapeHtml(c.alamat)}">${escapeHtml(c.alamat)}</div>
            </td>
            <td>
              <span class="bk-vehicle-count-badge ${count === 0 ? "is-empty" : ""}">
                <i class="bi bi-car-front-fill"></i>
                <span>${count} unit</span>
              </span>
            </td>
            <td class="text-center">
              <div class="bk-action-group">
                <button type="button"
                        class="bk-action-btn is-detail"
                        data-action="detail"
                        data-id="${escapeHtml(c.id)}"
                        title="Lihat detail pelanggan"
                        aria-label="Detail ${escapeHtml(c.nama)}">
                  <i class="bi bi-eye"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-edit"
                        data-action="edit"
                        data-id="${escapeHtml(c.id)}"
                        title="Edit pelanggan"
                        aria-label="Edit ${escapeHtml(c.nama)}">
                  <i class="bi bi-pencil"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-delete"
                        data-action="delete"
                        data-id="${escapeHtml(c.id)}"
                        title="Hapus pelanggan"
                        aria-label="Hapus ${escapeHtml(c.nama)}">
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

  // Detail Modal Population
  const openDetailModal = (customer) => {
    const initialsEl = document.getElementById("detailCustInitials");
    const nameEl = document.getElementById("detailCustName");
    const codeEl = document.getElementById("detailCustCode");
    const phoneEl = document.getElementById("detailCustPhone");
    const emailEl = document.getElementById("detailCustEmail");
    const addressEl = document.getElementById("detailCustAddress");
    const countEl = document.getElementById("detailCustVehicleCount");
    const joinedEl = document.getElementById("detailCustJoined");
    const notesEl = document.getElementById("detailCustNotes");
    const vehicleListEl = document.getElementById("detailCustVehicles");
    const quickEditBtn = document.getElementById("detailToEditBtn");

    if (initialsEl) {
      initialsEl.textContent = getInitials(customer.nama);
      initialsEl.className = "bk-customer-avatar " + getAvatarTone(customer.id);
    }
    if (nameEl) nameEl.textContent = customer.nama;
    if (codeEl) codeEl.textContent = customer.kode;
    if (phoneEl) phoneEl.textContent = customer.telepon;
    if (emailEl) emailEl.textContent = customer.email || "-";
    if (addressEl) addressEl.textContent = customer.alamat;
    if (countEl) countEl.textContent = `${Number(customer.jumlah_kendaraan) || 0} unit`;
    if (joinedEl) joinedEl.textContent = customer.terdaftar || "Baru ditambahkan";
    if (notesEl) notesEl.textContent = customer.catatan || "Tidak ada catatan khusus.";

    if (vehicleListEl) {
      const vehicles = Array.isArray(customer.kendaraan) ? customer.kendaraan : [];
      if (vehicles.length > 0) {
        vehicleListEl.innerHTML = vehicles
          .map(
            (v) => `
              <div class="bk-vehicle-item">
                <div>
                  <div class="fw-semibold text-dark">${escapeHtml(v.nama)}</div>
                  <div class="text-muted" style="font-size: 0.74rem;">${escapeHtml(v.jenis)}</div>
                </div>
                <span class="bk-plate-badge mt-0">${escapeHtml(v.plat)}</span>
              </div>
            `
          )
          .join("");
      } else {
        const count = Number(customer.jumlah_kendaraan) || 0;
        vehicleListEl.innerHTML =
          count > 0
            ? `<div class="text-muted" style="font-size: 0.8rem;">Tercatat ${count} kendaraan terdaftar (detail unit akan tersinkron dari modul Kendaraan).</div>`
            : `<div class="text-muted" style="font-size: 0.8rem;">Belum ada kendaraan terdaftar.</div>`;
      }
    }

    if (quickEditBtn) {
      quickEditBtn.setAttribute("data-id", String(customer.id));
    }

    const modal = getModal(detailModalEl);
    if (modal) modal.show();
  };

  // Edit Modal Population
  const openEditModal = (customer) => {
    document.getElementById("editCustomerId").value = customer.id;
    document.getElementById("editCustomerCodeLabel").textContent = customer.kode;
    document.getElementById("editNama").value = customer.nama;
    document.getElementById("editTelepon").value = customer.telepon;
    document.getElementById("editEmail").value = customer.email || "";
    document.getElementById("editAlamat").value = customer.alamat;
    document.getElementById("editJumlahKendaraan").value =
      Number(customer.jumlah_kendaraan) || 0;
    document.getElementById("editCatatan").value = customer.catatan || "";

    if (editForm) editForm.classList.remove("was-validated");
    const modal = getModal(editModalEl);
    if (modal) modal.show();
  };

  // Delete Modal Population
  const openDeleteModal = (customer) => {
    pendingDeleteId = customer.id;
    const nameEl = document.getElementById("deleteCustomerName");
    const codeEl = document.getElementById("deleteCustomerCode");
    if (nameEl) nameEl.textContent = customer.nama;
    if (codeEl) codeEl.textContent = customer.kode;
    const modal = getModal(deleteModalEl);
    if (modal) modal.show();
  };

  // Event: Search Input
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      searchQuery = searchInput.value;
      currentPage = 1;
      renderTable();
    });
  }

  // Event: Page Size Select
  if (pageSizeSelect) {
    pageSize = Number(pageSizeSelect.value) || 8;
    pageSizeSelect.addEventListener("change", () => {
      pageSize = Number(pageSizeSelect.value) || 8;
      currentPage = 1;
      renderTable();
    });
  }

  // Event: Pagination Clicks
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

  // Event: Row Actions (Detail, Edit, Delete)
  tableBody.addEventListener("click", (event) => {
    const btn = event.target.closest("button[data-action]");
    if (!btn) return;
    const id = Number(btn.getAttribute("data-id"));
    const customer = customers.find((c) => Number(c.id) === id);
    if (!customer) return;

    const action = btn.getAttribute("data-action");
    if (action === "detail") openDetailModal(customer);
    if (action === "edit") openEditModal(customer);
    if (action === "delete") openDeleteModal(customer);
  });

  // Event: Quick Edit from Detail Modal
  const detailToEditBtn = document.getElementById("detailToEditBtn");
  if (detailToEditBtn) {
    detailToEditBtn.addEventListener("click", () => {
      const id = Number(detailToEditBtn.getAttribute("data-id"));
      const customer = customers.find((c) => Number(c.id) === id);
      if (!customer) return;
      const detailModal = getModal(detailModalEl);
      if (detailModal) detailModal.hide();
      setTimeout(() => openEditModal(customer), 180);
    });
  }

  // Event: Add Customer Form Submit (Dummy Preview)
  if (addForm) {
    addForm.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!addForm.checkValidity()) {
        addForm.classList.add("was-validated");
        return;
      }

      const newId = nextNumericId;
      nextNumericId += 1;

      const newCustomer = {
        id: newId,
        kode: formatCode(newId),
        nama: document.getElementById("addNama").value.trim(),
        telepon: document.getElementById("addTelepon").value.trim(),
        email: document.getElementById("addEmail").value.trim(),
        alamat: document.getElementById("addAlamat").value.trim(),
        jumlah_kendaraan: Math.max(
          0,
          Number(document.getElementById("addJumlahKendaraan").value) || 0
        ),
        terdaftar: "Des 2026",
        catatan: document.getElementById("addCatatan").value.trim(),
        kendaraan: [],
      };

      customers.unshift(newCustomer);
      currentPage = 1;
      searchQuery = "";
      if (searchInput) searchInput.value = "";
      renderTable();

      addForm.reset();
      addForm.classList.remove("was-validated");
      const addModal = getModal(addModalEl);
      if (addModal) addModal.hide();
      showToast(`Pelanggan "${newCustomer.nama}" berhasil ditambahkan (dummy).`, "success");
    });
  }

  // Event: Edit Customer Form Submit (Dummy Preview)
  if (editForm) {
    editForm.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!editForm.checkValidity()) {
        editForm.classList.add("was-validated");
        return;
      }

      const id = Number(document.getElementById("editCustomerId").value);
      const idx = customers.findIndex((c) => Number(c.id) === id);
      if (idx === -1) return;

      customers[idx] = {
        ...customers[idx],
        nama: document.getElementById("editNama").value.trim(),
        telepon: document.getElementById("editTelepon").value.trim(),
        email: document.getElementById("editEmail").value.trim(),
        alamat: document.getElementById("editAlamat").value.trim(),
        jumlah_kendaraan: Math.max(
          0,
          Number(document.getElementById("editJumlahKendaraan").value) || 0
        ),
        catatan: document.getElementById("editCatatan").value.trim(),
      };

      renderTable();
      const editModal = getModal(editModalEl);
      if (editModal) editModal.hide();
      showToast(`Data "${customers[idx].nama}" berhasil diperbarui (dummy).`, "warning");
    });
  }

  // Event: Confirm Delete
  if (confirmDeleteBtn) {
    confirmDeleteBtn.addEventListener("click", () => {
      if (pendingDeleteId === null) return;
      const target = customers.find((c) => Number(c.id) === pendingDeleteId);
      customers = customers.filter((c) => Number(c.id) !== pendingDeleteId);
      pendingDeleteId = null;

      renderTable();
      const deleteModal = getModal(deleteModalEl);
      if (deleteModal) deleteModal.hide();
      if (target) {
        showToast(`Pelanggan "${target.nama}" dihapus dari tampilan dummy.`, "danger");
      }
    });
  }

  // Initial Render
  renderTable();
})();
