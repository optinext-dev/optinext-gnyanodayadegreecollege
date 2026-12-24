// header add
fetch("../components/header.html")
  .then((response) => response.text())
  .then((data) => {
    document.getElementById("main-header").innerHTML = data;
  })
  .catch((error) => console.error("Error loading header:", error));

// navbar add
fetch("../components/navbar.html")
  .then((response) => response.text())
  .then((data) => {
    document.getElementById("main-navbar").innerHTML = data;
  })
  .catch((error) => console.error("Error loading header:", error));

// Footer
fetch("../components/footer.html")
  .then((response) => response.text())
  .then((data) => {
    document.getElementById("main-footer").innerHTML = data;
  })
  .catch((error) => console.error("Error loading header:", error));

//   footer add end

function toggleMobileMenu_2025() {
  const menu = document.getElementById('mobileMenu_2025');
  menu.classList.toggle('active');
  
  // Prevents background scrolling when menu is open
  if (menu.classList.contains('active')) {
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = 'auto';
  }
}

function toggleMobileServiceDropdown_2025() {
  const dropdown = document.getElementById("mobileServiceDropdown_2025");
  dropdown.classList.toggle("show");
}
