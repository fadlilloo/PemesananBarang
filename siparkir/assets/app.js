const $ = (s) => document.querySelector(s),
  $$ = (s) => document.querySelectorAll(s);
// menu HP dan mode gelap
if ($("#burger")) $("#burger").onclick = () => $("#side").classList.toggle("buka");
if (localStorage.tema === "gelap") document.body.classList.add("gelap");
if ($("#tema"))
  $("#tema").onclick = () =>
    (localStorage.tema = document.body.classList.toggle("gelap") ? "gelap" : "");
// konfirmasi sebelum aksi penting
$$("form[data-yakin]").forEach((f) =>
  f.addEventListener("submit", (e) => {
    if (!confirm(f.dataset.yakin)) e.preventDefault();
  }),
);
// hanya tampilkan area sesuai jenis kendaraan
const jenis = $("#jenis"),
  area = $("#area");
if (jenis)
  (jenis.onchange = () => {
    [...area.options].forEach((o) => (o.hidden = o.disabled = o.dataset.jenis !== jenis.value));
    area.value = [...area.options].find((o) => !o.disabled)?.value ?? "";
  })();
// pencarian tabel
if ($("#cari"))
  $("#cari").oninput = (e) =>
    $$(".bisa-cari tr:not(:first-child)").forEach(
      (r) => (r.hidden = !r.textContent.toLowerCase().includes(e.target.value.toLowerCase())),
    );
// hitung kembalian
$$("[data-total]").forEach(
  (i) =>
    (i.oninput = () =>
      (i.form.querySelector("output").textContent =
        "Kembalian: Rp " + Math.max(0, i.value - i.dataset.total).toLocaleString("id-ID"))),
);
// penghitung lama parkir; halaman dimuat ulang tiap 60 detik agar nominal terbaru
$$("[data-lama]").forEach((el) => {
  let d = Number(el.dataset.lama);
  setInterval(() => {
    d++;
    el.textContent = `${Math.floor(d / 3600)} jam ${Math.floor((d % 3600) / 60)} mnt ${d % 60} dtk`;
  }, 1000);
});
if ($("[data-lama]")) setTimeout(() => location.reload(), 60000);
// filter laporan: daftar area mengikuti jenis kendaraan
const fj = $("#fjenis"),
  fa = $("#farea");
if (fj) {
  const saring = () => {
    [...fa.options].forEach(
      (o) => (o.hidden = o.disabled = !!(fj.value && o.value && o.dataset.jenis !== fj.value)),
    );
    if (fa.selectedOptions[0]?.disabled) fa.value = "";
  };
  fj.onchange = saring;
  saring();
}
// peringatan plat: sedang parkir atau sudah terdata
const plat = $("#plat");
if (plat) {
  const daftar = JSON.parse(plat.dataset.terdata);
  plat.oninput = () => {
    const d = daftar[plat.value.toUpperCase().replace(/[^A-Z0-9]/g, "")];
    const info = $("#infoPlat");
    info.textContent = !d
      ? ""
      : d.parkir
        ? "Sedang dalam area parkir"
        : "Sudah terdata, siap diparkir";
    info.className = d?.parkir ? "galat" : "";
    plat.form.querySelector("button.utama").disabled = !!d?.parkir;
    if (d && !d.parkir) {
      ["nama", "jenis", "merk", "warna"].forEach((n) => (plat.form.elements[n].value = d[n]));
      $("#jenis").onchange();
    }
  };
}
