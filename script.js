const navToggle = document.querySelector(".nav-toggle");
const navLinks = document.querySelector(".nav-links");
const contactForm = document.querySelector("#contactForm");
const formMessage = document.querySelector("#formMessage");
const pageParams = new URLSearchParams(window.location.search);

if (pageParams.get("submitted") === "success" && formMessage && contactForm) {
  formMessage.textContent = "Successfully submitted! Your information has been saved.";
  formMessage.classList.add("success");
  contactForm.reset();
}

if (navToggle && navLinks) {
  navToggle.addEventListener("click", () => {
    const isOpen = navLinks.classList.toggle("open");
    navToggle.setAttribute("aria-expanded", String(isOpen));
  });

  document.querySelectorAll(".nav-links a").forEach((link) => {
    link.addEventListener("click", () => {
      navLinks.classList.remove("open");
      navToggle.setAttribute("aria-expanded", "false");
    });
  });
}

function showError(input, message) {
  const row = input.closest(".form-row");
  const error = row ? row.querySelector(".error") : null;

  if (error) {
    error.textContent = message;
  }
}

function clearErrors() {
  document.querySelectorAll(".error").forEach((error) => {
    error.textContent = "";
  });

  if (formMessage) {
    formMessage.textContent = "";
    formMessage.classList.remove("success", "warning");
  }
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
  return /^[0-9+\-\s()]{7,15}$/.test(phone);
}

if (contactForm) {
  contactForm.addEventListener("submit", (event) => {
    clearErrors();

    const name = document.querySelector("#name");
    const email = document.querySelector("#email");
    const phone = document.querySelector("#phone");
    const topic = document.querySelector("#topic");
    const message = document.querySelector("#message");
    const agree = document.querySelector("#agree");
    let isValid = true;

    if (name.value.trim().length < 2) {
      showError(name, "Name must be at least 2 characters.");
      isValid = false;
    }

    if (!isValidEmail(email.value.trim())) {
      showError(email, "Enter a valid email address.");
      isValid = false;
    }

    if (!isValidPhone(phone.value.trim())) {
      showError(phone, "Enter a valid phone number.");
      isValid = false;
    }

    if (topic.value === "") {
      showError(topic, "Please select a topic.");
      isValid = false;
    }

    if (message.value.trim().length < 10) {
      showError(message, "Message must be at least 10 characters.");
      isValid = false;
    }

    if (!agree.checked) {
      formMessage.textContent = "Please confirm the checkbox before submitting.";
      formMessage.classList.add("warning");
      isValid = false;
    }

    if (!isValid) {
      event.preventDefault();
      return;
    }

    formMessage.textContent = "Form validated successfully. Submitting to PHP...";
    formMessage.classList.add("success");
  });
}
