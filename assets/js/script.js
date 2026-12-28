'use strict';

// element toggle function
const elementToggleFunc = function (elem) { elem.classList.toggle("active"); };

// sidebar toggle functionality for mobile
const sidebar = document.querySelector("[data-sidebar]");
const sidebarBtn = document.querySelector("[data-sidebar-btn]");

if (sidebar && sidebarBtn) {
  sidebarBtn.addEventListener("click", function () {
    elementToggleFunc(sidebar);
    const expanded = sidebar.classList.contains("active");
    sidebarBtn.setAttribute("aria-expanded", String(expanded));
  });
}

// testimonials modal
const testimonialsItem = document.querySelectorAll("[data-testimonials-item]");
const modalContainer = document.querySelector("[data-modal-container]");
const modalCloseBtn = document.querySelector("[data-modal-close-btn]");
const overlay = document.querySelector("[data-overlay]");
const modalImg = document.querySelector("[data-modal-img]");
const modalTitle = document.querySelector("[data-modal-title]");
const modalText = document.querySelector("[data-modal-text]");

let lastModalTrigger = null;

if (modalContainer && modalCloseBtn && overlay && modalImg && modalTitle && modalText) {
  const testimonialsModalFunc = function () {
    const isOpening = !modalContainer.classList.contains("active");
    modalContainer.classList.toggle("active");
    overlay.classList.toggle("active");
    modalContainer.setAttribute("aria-hidden", String(!isOpening));

    if (isOpening) {
      modalCloseBtn.focus();
    } else if (lastModalTrigger) {
      lastModalTrigger.focus();
      lastModalTrigger = null;
    }
  };

  for (let i = 0; i < testimonialsItem.length; i++) {
    const openModal = function () {
      lastModalTrigger = this;
      const avatar = this.querySelector("[data-testimonials-avatar]");
      const title = this.querySelector("[data-testimonials-title]");
      const text = this.querySelector("[data-testimonials-text]");
      if (avatar) {
        modalImg.src = avatar.currentSrc || avatar.src;
        modalImg.alt = avatar.alt;
      }
      if (title) modalTitle.innerHTML = title.innerHTML;
      if (text) modalText.innerHTML = text.innerHTML;
      testimonialsModalFunc();
    };

    testimonialsItem[i].addEventListener("click", openModal);
    testimonialsItem[i].addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        openModal.call(this);
      }
    });
  }

  modalCloseBtn.addEventListener("click", testimonialsModalFunc);
  overlay.addEventListener("click", testimonialsModalFunc);
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && modalContainer.classList.contains("active")) {
      testimonialsModalFunc();
    }
  });
}

// portfolio custom select and filters
const select = document.querySelector("[data-select]");
const selectItems = document.querySelectorAll("[data-select-item]");
const selectValue = document.querySelector("[data-selecct-value]");
const filterBtn = document.querySelectorAll("[data-filter-btn]");
const filterItems = document.querySelectorAll("[data-filter-item]");

if (filterItems.length > 0 && (select || filterBtn.length > 0)) {
  const filterFunc = function (selectedValue) {
    for (let i = 0; i < filterItems.length; i++) {
      if (selectedValue === "all" || selectedValue === filterItems[i].dataset.category) {
        filterItems[i].classList.add("active");
      } else {
        filterItems[i].classList.remove("active");
      }
    }
  };

  if (select) {
    select.addEventListener("click", function () {
      elementToggleFunc(this);
      const expanded = this.classList.contains("active");
      this.setAttribute("aria-expanded", String(expanded));
    });
  }

  for (let i = 0; i < selectItems.length; i++) {
    selectItems[i].addEventListener("click", function () {
      const selectedValue = this.innerText.trim().toLowerCase();
      if (selectValue) selectValue.innerText = this.innerText.trim();
      if (select) {
        select.classList.remove("active");
        select.setAttribute("aria-expanded", "false");
      }
      filterFunc(selectedValue);
    });
  }

  if (filterBtn.length > 0) {
    let lastClickedBtn = filterBtn[0];
    for (let i = 0; i < filterBtn.length; i++) {
      filterBtn[i].addEventListener("click", function () {
        const selectedValue = this.innerText.trim().toLowerCase();
        if (selectValue) selectValue.innerText = this.innerText.trim();
        filterFunc(selectedValue);

        if (lastClickedBtn) {
          lastClickedBtn.classList.remove("active");
          lastClickedBtn.setAttribute("aria-pressed", "false");
        }
        this.classList.add("active");
        this.setAttribute("aria-pressed", "true");
        lastClickedBtn = this;
      });
    }
  }
}

// contact form validation
const form = document.querySelector("[data-form]");
const formInputs = document.querySelectorAll("[data-form-input]");
const formBtn = document.querySelector("[data-form-btn]");

if (form && formBtn && formInputs.length > 0) {
  for (let i = 0; i < formInputs.length; i++) {
    formInputs[i].addEventListener("input", function () {
      if (form.checkValidity()) {
        formBtn.removeAttribute("disabled");
      } else {
        formBtn.setAttribute("disabled", "");
      }
    });
  }
}
