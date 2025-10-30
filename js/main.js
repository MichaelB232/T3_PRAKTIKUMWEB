const menuItems = document.querySelectorAll(".navbar-gw .nav-link a");

const currentPage = window.location.pathname.split("/").pop();

menuItems.forEach((item) => {
  item.classList.remove("active");

  if (item.getAttribute("href") === currentPage) {
    item.classList.add("active");
  }
});

menuItems.forEach((item) => {
  item.addEventListener("click", function () {
    menuItems.forEach((btn) => btn.classList.remove("active"));

    this.classList.add("active");
  });
});
const deleteModal = document.getElementById("deleteModal");

deleteModal.addEventListener("show.bs.modal", function (event) {
  const button = event.relatedTarget;
  const nama = button.getAttribute("data-name");
  const id = button.getAttribute("data-id");

  // const namaMahasiswa = deleteModal.querySelector("#namaMahasiswa");
  document.getElementById("namaMahasiswagw").textContent = nama;
  document.getElementById("idgw").value = id;

  document.getElementById("deleteFormgw").action = `delete.php`;
});
