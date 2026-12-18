document.querySelector("form").addEventListener("submit", function (e) {
  e.preventDefault();
  const name = document.querySelector("#name").value.trim();
  const email = document.querySelector("#email").value.trim();
  const box = document.createElement("p");
  box.setAttribute("role", "status");
  box.textContent = (name && email) ? "Заявка отправлена" : "Заполните имя и email";
  this.replaceWith(box);
});
