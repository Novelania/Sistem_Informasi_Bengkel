/**
 * BengkelKu — Data Mekanik Module JavaScript
 * Client-side search (nama / nomor telepon), keahlian filter (Motor / Mobil),
 * pagination, and CRUD modals (Tambah, Detail, Edit, Hapus) on dummy data.
 */
(function () {
  "use strict";

  const seedEl = document.getElementById("mechanicsSeedData");
  const tableBody = document.getElementById("mechanicTableBody");
  if (!seedEl || !tableBody) return;

  let mechanics = [];
  try {
    mechanics = JSON.parse(seedEl.textContent || "[]");
  } catch (err) {
    console.error("Gagal membaca data dummy mekanik:", err);
    mechanics = [];
  }

  let nextNumericId =
    mechanics.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;

  // State
  let searchQuery = "";
  let activeSkill = "all";
  let pageSize = 8;
  let currentPage = 1;
  let pendingDeleteId = null;

  // DOM References
  const searchInput = document.getElementById("mechanicSearchInput");
  const filterBtns = document.querySelectorAll("[data-skill-filter]");
  const pageSizeSelect = document.getElementById("mechanicPageSize");
  const emptyState = document.getElementById("mechanicEmptyState");
  const totalBadgeEl = document.getElementById("mechanicTotalBadge");
  const rangeInfoEl = document.getElementById("mechanicRangeInfo");
  const paginationEl = document.getElementById("mechanicPagination");

  // KPI Elements
  const kpiTotal = document.querySelector("#kpiMekanikTotal .bk-stat-value");
  const kpiTersedia = document.querySelector("#kpiMekanikTersedia .bk-stat-value");
  const kpiBekerja = document.querySelector("#kpiMekanikBekerja .bk-stat-value");
  const kpiNonaktif = document.querySelector("#kpiMekanikNonaktif .bk-stat-value");

  // Modals & Forms
  const addModalEl = document.getElementById("addMechanicModal");
  const editModalEl = document.getElementById("editMechanicModal");
  const detailModalEl = document.getElementById("detailMechanicModal");
  const deleteModalEl = document.getElementById("deleteMechanicModal");

  const addForm = document.getElementById("addMechanicForm");
  const editForm = document.getElementById("editMechanicForm");
  const confirmDeleteBtn = document.getElementById("confirmDeleteMechanicBtn");
  const detailToEditBtn = document.getElementById("detailMechanicToEditBtn");

  // Toast
  const toastEl = document.getElementById("mekanikToast");
  const toastMessageEl = document.getElementById("mekanikToastMessage");
  const toastIconEl = document.getElementById("mekanikToastIcon");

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
    if (!parts.length) return "MK";
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
  };

  const getAvatarTone = (id) => {
    const tones = ["", "tone-navy", "tone-emerald", "tone-amber"];
    return tones[Math.abs(Number(id) || 0) % tones.length];
  };

  const formatCode = (id) => "MKN-" + String(id).padStart(3, "0");

  const getStatusMeta = (status) => {
    const key = String(status || "").toLowerCase();
    if (key === "sedang bekerja") {
      return { cls: "bk-avail-bekerja", label: "Sedang Bekerja" };
    }
    if (key === "tidak aktif") {
      return { cls: "bk-avail-nonaktif", label: "Tidak Aktif" };
    }
    return { cls: "bk-avail-tersedia", label: "Tersedia" };
  };

  const getSkillMeta = (skill) => {
    const key = String(skill || "").toLowerCase();
    if (key === "motor") {
      return { cls: "is-motor", icon: "bi-bicycle", label: "Motor" };
    }
    if (key === "mobil") {
      return { cls: "is-mobil", icon: "bi-car-front-fill", label: "Mobil" };
    }
    return { cls: "is-both", icon: "bi-tools", label: "Motor & Mobil" };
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

  const getFilteredMechanics = () => {
    const q = searchQuery.trim().toLowerCase();
    return mechanics.filter((m) => {
      const skillVal = String(m.keahlian || "").toLowerCase();
      const skillMatch =
        activeSkill === "all" ||
        skillVal === activeSkill ||
        skillVal === "motor & mobil";
      if (!skillMatch) return false;
      if (!q) return true;
      return (
        String(m.nama || "").toLowerCase().includes(q) ||
        String(m.telepon || "").toLowerCase().includes(q) ||
        String(m.kode || "").toLowerCase().includes(q)
      );
    });
  };

  const updateKpis = () => {
    const total = mechanics.length;
    const tersedia = mechanics.filter(
      (m) => String(m.status || "").toLowerCase() === "tersedia"
    ).length;
    const bekerja = mechanics.filter(
      (m) => String(m.status || "").toLowerCase() === "sedang bekerja"
    ).length;
    const nonaktif = mechanics.filter(
      (m) => String(m.status || "").toLowerCase() === "tidak aktif"
    ).length;

    if (kpiTotal) kpiTotal.textContent = total.toLocaleString("id-ID");
    if (kpiTersedia) kpiTersedia.textContent = tersedia.toLocaleString("id-ID");
    if (kpiBekerja) kpiBekerja.textContent = bekerja.toLocaleString("id-ID");
    if (kpiNonaktif) kpiNonaktif.textContent = nonaktif.toLocaleString("id-ID");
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
    const filtered = getFilteredMechanics();
    const totalFiltered = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const endIdx = Math.min(startIdx + pageSize, totalFiltered);
    const pageRows = filtered.slice(startIdx, endIdx);

    if (totalBadgeEl) {
      totalBadgeEl.textContent = `${totalFiltered} mekanik`;
    }

    if (emptyState) {
      emptyState.classList.toggle("d-none", pageRows.length > 0);
    }

    if (rangeInfoEl) {
      if (totalFiltered === 0) {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">0</strong> dari <strong class="text-dark">0</strong> mekanik`;
      } else {
        rangeInfoEl.innerHTML = `Menampilkan <strong class="text-dark">${startIdx + 1}–${endIdx}</strong> dari <strong class="text-dark">${totalFiltered}</strong> mekanik`;
      }
    }

    tableBody.innerHTML = pageRows
      .map((m, idx) => {
        const initials = getInitials(m.nama);
        const tone = getAvatarTone(m.id);
        const skill = getSkillMeta(m.keahlian);
        const status = getStatusMeta(m.status);
        const jumlahServis = Number(m.jumlah_servis) || 0;

        return `
          <tr>
            <td class="fw-semibold text-muted tabular-nums">${startIdx + idx + 1}</td>
            <td>
              <div class="bk-customer-cell">
                <div class="bk-customer-avatar ${tone}">${escapeHtml(initials)}</div>
                <div class="min-w-0">
                  <div class="bk-customer-name text-truncate">${escapeHtml(m.nama)}</div>
                  <div class="bk-customer-code">${escapeHtml(m.kode)} &bull; ${escapeHtml(m.spesialisasi || "Umum")}</div>
                </div>
              </div>
            </td>
            <td>
              <a href="tel:${escapeHtml(m.telepon)}" class="bk-phone-link">
                <i class="bi bi-telephone text-primary"></i>
                <span>${escapeHtml(m.telepon)}</span>
              </a>
            </td>
            <td>
              <span class="bk-skill-badge ${skill.cls}">
                <i class="bi ${skill.icon}"></i>
                <span>${escapeHtml(skill.label)}</span>
              </span>
            </td>
            <td>
              <span class="bk-avail-badge ${status.cls}">
                <span class="dot"></span>
                <span>${escapeHtml(status.label)}</span>
              </span>
            </td>
            <td>
              <span class="bk-service-count-pill">
                <i class="bi bi-clipboard2-check text-primary"></i>
                <span>${jumlahServis.toLocaleString("id-ID")} servis</span>
              </span>
            </td>
            <td class="text-center">
              <div class="bk-action-group">
                <button type="button"
                        class="bk-action-btn is-detail"
                        data-action="detail"
                        data-id="${escapeHtml(m.id)}"
                        title="Lihat detail mekanik"
                        aria-label="Detail ${escapeHtml(m.nama)}">
                  <i class="bi bi-eye"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-edit"
                        data-action="edit"
                        data-id="${escapeHtml(m.id)}"
                        title="Edit mekanik"
                        aria-label="Edit ${escapeHtml(m.nama)}">
                  <i class="bi bi-pencil"></i>
                </button>
                <button type="button"
                        class="bk-action-btn is-delete"
                        data-action="delete"
                        data-id="${escapeHtml(m.id)}"
                        title="Hapus mekanik"
                        aria-label="Hapus ${escapeHtml(m.nama)}">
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
  const openDetailModal = (mechanic) => {
    const initialsEl = document.getElementById("detailMechInitials");
    if (initialsEl) {
      initialsEl.textContent = getInitials(mechanic.nama);
      initialsEl.className = "bk-customer-avatar " + getAvatarTone(mechanic.id);
    }

    document.getElementById("detailMechName").textContent = mechanic.nama;
    document.getElementById("detailMechCode").textContent = mechanic.kode;
    document.getElementById("detailMechPhone").textContent = mechanic.telepon;
    document.getElementById("detailMechSkill").textContent = mechanic.keahlian;
    document.getElementById("detailMechSpec").textContent = mechanic.spesialisasi || "-";
    document.getElementById("detailMechExp").textContent = mechanic.pengalaman || "-";
    document.getElementById("detailMechServices").textContent =
      `${(Number(mechanic.jumlah_servis) || 0).toLocaleString("id-ID")} servis`;
    document.getElementById("detailMechShift").textContent = mechanic.shift || "08.00 – 17.00 WIB";
    document.getElementById("detailMechNotes").textContent =
      mechanic.catatan || "Tidak ada catatan khusus.";

    const statusBadge = document.getElementById("detailMechStatusBadge");
    if (statusBadge) {
      const meta = getStatusMeta(mechanic.status);
      statusBadge.className = "bk-avail-badge " + meta.cls;
      statusBadge.innerHTML = `<span class="dot"></span><span>${escapeHtml(meta.label)}</span>`;
    }

    if (detailToEditBtn) {
      detailToEditBtn.setAttribute("data-id", String(mechanic.id));
    }

    const modal = getModal(detailModalEl);
    if (modal) modal.show();
  };

  // Edit Modal
  const openEditModal = (mechanic) => {
    document.getElementById("editMechanicId").value = mechanic.id;
    document.getElementById("editMechanicCodeLabel").textContent = mechanic.kode;
    document.getElementById("editNama").value = mechanic.nama;
    document.getElementById("editTelepon").value = mechanic.telepon;
    document.getElementById("editKeahlian").value = mechanic.keahlian;
    document.getElementById("editStatus").value = mechanic.status;
    document.getElementById("editSpesialisasi").value = mechanic.spesialisasi || "";
    document.getElementById("editJumlahServis").value = Number(mechanic.jumlah_servis) || 0;
    document.getElementById("editPengalaman").value = mechanic.pengalaman || "";
    document.getElementById("editShift").value = mechanic.shift || "";
    document.getElementById("editCatatan").value = mechanic.catatan || "";

    if (editForm) editForm.classList.remove("was-validated");
    const modal = getModal(editModalEl);
    if (modal) modal.show();
  };

  // Delete Modal
  const openDeleteModal = (mechanic) => {
    pendingDeleteId = mechanic.id;
    document.getElementById("deleteMechanicName").textContent = mechanic.nama;
    document.getElementById("deleteMechanicCode").textContent = mechanic.kode;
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

  // Events: Skill Filter (Semua / Motor / Mobil)
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      activeSkill = (btn.getAttribute("data-skill-filter") || "all").toLowerCase();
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
    const mechanic = mechanics.find((m) => Number(m.id) === id);
    if (!mechanic) return;

    const action = btn.getAttribute("data-action");
    if (action === "detail") openDetailModal(mechanic);
    if (action === "edit") openEditModal(mechanic);
    if (action === "delete") openDeleteModal(mechanic);
  });

  // Event: Quick Edit from Detail Modal
  if (detailToEditBtn) {
    detailToEditBtn.addEventListener("click", () => {
      const id = Number(detailToEditBtn.getAttribute("data-id"));
      const mechanic = mechanics.find((m) => Number(m.id) === id);
      if (!mechanic) return;
      const detailModal = getModal(detailModalEl);
      if (detailModal) detailModal.hide();
      setTimeout(() => openEditModal(mechanic), 180);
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

      const newMechanic = {
        id: newId,
        kode: formatCode(newId),
        nama: document.getElementById("addNama").value.trim(),
        telepon: document.getElementById("addTelepon").value.trim(),
        keahlian: document.getElementById("addKeahlian").value,
        status: document.getElementById("addStatus").value,
        spesialisasi: document.getElementById("addSpesialisasi").value.trim() || "Servis Umum",
        jumlah_servis: Math.max(
          0,
          Number(document.getElementById("addJumlahServis").value) || 0
        ),
        pengalaman: document.getElementById("addPengalaman").value.trim() || "-",
        shift: document.getElementById("addShift").value.trim() || "08.00 – 17.00 WIB",
        catatan: document.getElementById("addCatatan").value.trim(),
      };

      mechanics.unshift(newMechanic);
      currentPage = 1;
      searchQuery = "";
      activeSkill = "all";
      if (searchInput) searchInput.value = "";
      filterBtns.forEach((b) => {
        const isAll = b.getAttribute("data-skill-filter") === "all";
        b.classList.toggle("active", isAll);
        b.setAttribute("aria-pressed", isAll ? "true" : "false");
      });
      renderTable();

      addForm.reset();
      addForm.classList.remove("was-validated");
      const addModal = getModal(addModalEl);
      if (addModal) addModal.hide();
      showToast(`Mekanik "${newMechanic.nama}" berhasil ditambahkan (dummy).`, "success");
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

      const id = Number(document.getElementById("editMechanicId").value);
      const idx = mechanics.findIndex((m) => Number(m.id) === id);
      if (idx === -1) return;

      mechanics[idx] = {
        ...mechanics[idx],
        nama: document.getElementById("editNama").value.trim(),
        telepon: document.getElementById("editTelepon").value.trim(),
        keahlian: document.getElementById("editKeahlian").value,
        status: document.getElementById("editStatus").value,
        spesialisasi: document.getElementById("editSpesialisasi").value.trim() || "Servis Umum",
        jumlah_servis: Math.max(
          0,
          Number(document.getElementById("editJumlahServis").value) || 0
        ),
        pengalaman: document.getElementById("editPengalaman").value.trim() || "-",
        shift: document.getElementById("editShift").value.trim() || "08.00 – 17.00 WIB",
        catatan: document.getElementById("editCatatan").value.trim(),
      };

      renderTable();
      const editModal = getModal(editModalEl);
      if (editModal) editModal.hide();
      showToast(`Data "${mechanics[idx].nama}" berhasil diperbarui (dummy).`, "warning");
    });
  }

  // Event: Confirm Delete
  if (confirmDeleteBtn) {
    confirmDeleteBtn.addEventListener("click", () => {
      if (pendingDeleteId === null) return;
      const target = mechanics.find((m) => Number(m.id) === pendingDeleteId);
      mechanics = mechanics.filter((m) => Number(m.id) !== pendingDeleteId);
      pendingDeleteId = null;

      renderTable();
      const deleteModal = getModal(deleteModalEl);
      if (deleteModal) deleteModal.hide();
      if (target) {
        showToast(`Mekanik "${target.nama}" dihapus dari tampilan dummy.`, "danger");
      }
    });
  }

  // Initial Render
  renderTable();
})();
