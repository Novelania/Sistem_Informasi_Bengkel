document.addEventListener("DOMContentLoaded", () => {
    const btnTambah = document.getElementById("btnTambahSparepart");
    const searchInput = document.getElementById("searchSparepart");

    let spareparts = [
        {
            kode: "SP-001",
            nama: "Oli Mesin MPX 2",
            kategori: "Oli",
            stok: 20,
            satuan: "Botol",
            harga: 65000,
            status: "Aktif"
        },
        {
            kode: "SP-002",
            nama: "Kampas Rem Depan",
            kategori: "Rem",
            stok: 15,
            satuan: "Set",
            harga: 45000,
            status: "Aktif"
        },
        {
            kode: "SP-003",
            nama: "Busi NGK",
            kategori: "Kelistrikan",
            stok: 30,
            satuan: "Pcs",
            harga: 18000,
            status: "Aktif"
        }
    ];
    let modeEdit = false;
    let kodeSedangDiedit = null;

    const tbody = document.querySelector(".bk-table tbody");

    const modal = document.getElementById("modalSparepart");
    const form = document.getElementById("formSparepart");

    const kodeInput = document.getElementById("kodeSparepart");
    const namaInput = document.getElementById("namaSparepart");
    const kategoriInput = document.getElementById("kategoriSparepart");
    const stokInput = document.getElementById("stokSparepart");
    const satuanInput = document.getElementById("satuanSparepart");
    const hargaInput = document.getElementById("hargaSparepart");
    const statusInput = document.getElementById("statusSparepart");

    function formatRupiah(angka) {
        return "Rp " + Number(angka).toLocaleString("id-ID");
    }

    function renderTable(data = spareparts) {
        tbody.innerHTML = "";

        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Data sparepart tidak ditemukan.
                    </td>
                </tr>
            `;
            return;
        }

        data.forEach((item) => {
            tbody.innerHTML += `
        <tr>
            <td>${item.kode}</td>
            <td>${item.nama}</td>
            <td>${item.kategori}</td>
            <td>${item.stok}</td>
            <td>${item.satuan}</td>
            <td>${formatRupiah(item.harga)}</td>
            <td>${item.status}</td>
            <td>
                <button type="button"
                    class="btn-edit-sparepart"
                    data-kode="${item.kode}">
                    Edit
                </button>

                <button type="button"
                    class="btn-hapus-sparepart"
                    data-kode="${item.kode}">
                    Hapus
                </button>
            </td>
        </tr>
    `;
        });
    }

    function generateKode() {
        const nomorTerbesar = spareparts.reduce((max, item) => {
            const nomor = Number(item.kode.replace("SP-", "")) || 0;
            return Math.max(max, nomor);
        }, 0);

        return `SP-${String(nomorTerbesar + 1).padStart(3, "0")}`;
    }

    btnTambah.addEventListener("click", () => {
        modeEdit = false;
        kodeSedangDiedit = null;

        form.reset();
        kodeInput.value = generateKode();

        modal.classList.add("show");
    });

    function tutupModal() {
        modal.classList.remove("show");
    }

    document.getElementById("btnTutupModal")
        .addEventListener("click", tutupModal);

    document.getElementById("btnBatalSparepart")
        .addEventListener("click", tutupModal);

    searchInput.addEventListener("input", () => {
        const keyword = searchInput.value.toLowerCase();

        const filtered = spareparts.filter((item) =>
            item.kode.toLowerCase().includes(keyword) ||
            item.nama.toLowerCase().includes(keyword)
        );

        renderTable(filtered);
    });

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const dataSparepart = {
            kode: kodeInput.value,
            nama: namaInput.value.trim(),
            kategori: kategoriInput.value,
            stok: Number(stokInput.value),
            satuan: satuanInput.value,
            harga: Number(hargaInput.value),
            status: statusInput.value
        };

        if (modeEdit) {
            const index = spareparts.findIndex(
                item => item.kode === kodeSedangDiedit
            );

            if (index !== -1) {
                spareparts[index] = dataSparepart;
            }
        } else {
            spareparts.push(dataSparepart);
        }

        renderTable();
        form.reset();
        tutupModal();

        modeEdit = false;
        kodeSedangDiedit = null;

        alert("Data sparepart berhasil disimpan!");
    });

    tbody.addEventListener("click", (e) => {
        // EDIT SPAREPART
        const tombolEdit = e.target.closest(".btn-edit-sparepart");

        if (tombolEdit) {
            const kode = tombolEdit.dataset.kode;

            const item = spareparts.find(
                sparepart => sparepart.kode === kode
            );

            if (!item) return;

            modeEdit = true;
            kodeSedangDiedit = kode;

            kodeInput.value = item.kode;
            namaInput.value = item.nama;
            kategoriInput.value = item.kategori;
            stokInput.value = item.stok;
            satuanInput.value = item.satuan;
            hargaInput.value = item.harga;
            statusInput.value = item.status;

            document.querySelector(".bk-modal-header h3").textContent =
                "Edit Sparepart";

            modal.classList.add("show");
            return;
        }

        // HAPUS SPAREPART
        const tombolHapus = e.target.closest(".btn-hapus-sparepart");

        if (tombolHapus) {
            const kode = tombolHapus.dataset.kode;

            const item = spareparts.find(
                sparepart => sparepart.kode === kode
            );

            if (!item) return;

            const konfirmasi = confirm(
                `Yakin ingin menghapus ${item.nama} (${item.kode})?`
            );

            if (konfirmasi) {
                spareparts = spareparts.filter(
                    sparepart => sparepart.kode !== kode
                );

                renderTable();

                alert("Sparepart berhasil dihapus!");
            }
        }
    });

    renderTable();
});