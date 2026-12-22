// BusGo - plain JavaScript

document.addEventListener("DOMContentLoaded", function () {
  var nav = document.querySelector(".busgo-nav");
  var links = document.querySelectorAll(".busgo-nav .nav-link[data-target]");
  var sections = Array.prototype.map
    .call(links, function (l) {
      return document.getElementById(l.dataset.target);
    })
    .filter(Boolean);

  // Navbar shadow + active link highlight while scrolling
  function onScroll() {
    nav.classList.toggle("scrolled", window.scrollY > 40);

    var y = window.scrollY + 140;
    var current = sections[0] ? sections[0].id : "";
    sections.forEach(function (s) {
      if (s.offsetTop <= y) current = s.id;
    });
    links.forEach(function (l) {
      l.classList.toggle("active", l.dataset.target === current);
    });
  }
  onScroll();
  window.addEventListener("scroll", onScroll);

  // Search form
  var form = document.getElementById("searchForm");
  var message = document.getElementById("searchMessage");
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var from = document.getElementById("from").value;
    var to = document.getElementById("to").value;
    var date = document.getElementById("date").value;
    message.textContent =
      "Searching buses from " + from + " to " + to + " on " + date + "...";
    message.classList.remove("d-none");
  });
});
