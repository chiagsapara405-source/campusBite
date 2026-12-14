(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var gsap = window.gsap;

  // 1. Dark-mode & mobile navigation toggles
  function toggleTheme() {
    var isDark = document.documentElement.classList.toggle("dark");
    try {
      localStorage.setItem("cb-theme", isDark ? "dark" : "light");
    } catch (e) {}
  }

  ["theme-toggle", "theme-toggle-mobile"].forEach(function (id) {
    var btn = document.getElementById(id);
    if (btn) btn.addEventListener("click", toggleTheme);
  });

  var navToggle = document.getElementById("nav-toggle");
  var mobileMenu = document.getElementById("mobile-menu");
  if (navToggle && mobileMenu) {
    navToggle.addEventListener("click", function () {
      var expanded = navToggle.getAttribute("aria-expanded") === "true";
      navToggle.setAttribute("aria-expanded", String(!expanded));
      mobileMenu.classList.toggle("hidden", expanded);
    });
  }

  // 2. GSAP Page-load Entrance & Micro-interactions
  if (gsap && !reduceMotion) {
    var tl = gsap.timeline({ defaults: { ease: "power3.out" } });
    tl.from(".gsap-eyebrow", { y: 14, opacity: 0, duration: 0.4 })
      .from(".gsap-headline", { y: 26, opacity: 0, duration: 0.55 }, "-=0.25")
      .from(".gsap-desc", { y: 18, opacity: 0, duration: 0.45 }, "-=0.35")
      .from(".gsap-info-item", { y: 16, opacity: 0, duration: 0.4, stagger: 0.08 }, "-=0.28")
      .from(".gsap-form-panel", { y: 24, scale: 0.97, opacity: 0, duration: 0.55 }, "-=0.45")
      .from(".gsap-field", { y: 14, opacity: 0, duration: 0.35, stagger: 0.05 }, "-=0.3");
  }

  // 3. Contact Form Validation, Paper-Plane Animation & Fetch Submission
  var form = document.getElementById("contact-form");
  if (!form) return;

  var submitBtn = document.getElementById("contact-submit");
  var sendBtnText = document.getElementById("send-btn-text");
  var sendPlaneIcon = document.getElementById("send-plane-icon");
  var errorBanner = document.getElementById("form-error-banner");
  var errorBannerText = document.getElementById("form-error-text");

  var successModal = document.getElementById("success-modal");
  var successPanel = document.getElementById("success-panel");
  var successClose = document.getElementById("success-close");

  var fields = {
    name: document.getElementById("contact-name"),
    email: document.getElementById("contact-email"),
    subject: document.getElementById("contact-subject"),
    message: document.getElementById("contact-message"),
  };

  var errorEls = {
    name: document.getElementById("error-name"),
    email: document.getElementById("error-email"),
    subject: document.getElementById("error-subject"),
    message: document.getElementById("error-message"),
  };

  // Button hover / press micro-interactions
  if (gsap && !reduceMotion && submitBtn && sendPlaneIcon) {
    submitBtn.addEventListener("mouseenter", function () {
      if (submitBtn.disabled) return;
      gsap.to(sendPlaneIcon, { x: 3, y: -3, rotation: -8, duration: 0.22, ease: "power2.out" });
      gsap.to(submitBtn, { y: -1, duration: 0.2, ease: "power2.out" });
    });
    submitBtn.addEventListener("mouseleave", function () {
      if (submitBtn.disabled) return;
      gsap.to(sendPlaneIcon, { x: 0, y: 0, rotation: 0, duration: 0.22, ease: "power2.out" });
      gsap.to(submitBtn, { y: 0, scale: 1, duration: 0.2, ease: "power2.out" });
    });
    submitBtn.addEventListener("mousedown", function () {
      if (submitBtn.disabled) return;
      gsap.to(submitBtn, { scale: 0.97, duration: 0.1 });
    });
    submitBtn.addEventListener("mouseup", function () {
      if (submitBtn.disabled) return;
      gsap.to(submitBtn, { scale: 1, duration: 0.15 });
    });
  }

  function showFieldError(key, msg) {
    var input = fields[key];
    var errEl = errorEls[key];
    if (!input || !errEl) return;

    input.setAttribute("aria-invalid", "true");
    input.classList.add("border-red-300", "ring-2", "ring-red-200/70");
    errEl.textContent = msg;
    errEl.classList.remove("hidden");

    if (gsap && !reduceMotion) {
      gsap.fromTo(errEl, { opacity: 0, y: -4 }, { opacity: 1, y: 0, duration: 0.22, ease: "power2.out" });
      gsap.fromTo(input, { x: -4 }, { x: 0, duration: 0.3, ease: "elastic.out(1, 0.4)" });
    }
  }

  function clearFieldError(key) {
    var input = fields[key];
    var errEl = errorEls[key];
    if (!input || !errEl) return;

    input.removeAttribute("aria-invalid");
    input.classList.remove("border-red-300", "ring-2", "ring-red-200/70");
    errEl.textContent = "";
    errEl.classList.add("hidden");
  }

  function clearAllErrors() {
    Object.keys(fields).forEach(clearFieldError);
    if (errorBanner) errorBanner.classList.add("hidden");
  }

  function showFormError(msg) {
    if (!errorBanner || !errorBannerText) return;
    errorBannerText.textContent = msg;
    errorBanner.classList.remove("hidden");
    if (gsap && !reduceMotion) {
      gsap.fromTo(
        errorBanner,
        { opacity: 0, y: -8, scale: 0.98 },
        { opacity: 1, y: 0, scale: 1, duration: 0.28, ease: "power2.out" }
      );
    }
  }

  Object.keys(fields).forEach(function (key) {
    var el = fields[key];
    if (!el) return;
    el.addEventListener("input", function () {
      clearFieldError(key);
    });
    el.addEventListener("change", function () {
      clearFieldError(key);
    });
  });

  function validateForm() {
    clearAllErrors();
    var valid = true;
    var firstInvalid = null;

    var nameVal = fields.name.value.trim();
    var emailVal = fields.email.value.trim();
    var subjectVal = fields.subject.value.trim();
    var messageVal = fields.message.value.trim();

    if (nameVal.length < 2 || nameVal.length > 100) {
      showFieldError("name", "Please enter your full name (2–100 characters).");
      firstInvalid = firstInvalid || fields.name;
      valid = false;
    }

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailVal)) {
      showFieldError("email", "Please enter a valid email address.");
      firstInvalid = firstInvalid || fields.email;
      valid = false;
    }

    if (!subjectVal) {
      showFieldError("subject", "Please select a subject.");
      firstInvalid = firstInvalid || fields.subject;
      valid = false;
    }

    if (messageVal.length < 10 || messageVal.length > 2000) {
      showFieldError("message", "Please enter a message (at least 10 characters).");
      firstInvalid = firstInvalid || fields.message;
      valid = false;
    }

    if (firstInvalid) firstInvalid.focus();
    return valid;
  }

  function launchPaperPlane() {
    if (!gsap || reduceMotion || !sendPlaneIcon) return null;

    var rect = sendPlaneIcon.getBoundingClientRect();
    var clone = sendPlaneIcon.cloneNode(true);
    clone.removeAttribute("id");
    clone.style.position = "fixed";
    clone.style.left = rect.left + "px";
    clone.style.top = rect.top + "px";
    clone.style.width = rect.width + "px";
    clone.style.height = rect.height + "px";
    clone.style.zIndex = "80";
    clone.style.pointerEvents = "none";
    document.body.appendChild(clone);

    gsap.set(sendPlaneIcon, { opacity: 0 });

    gsap.to(clone, {
      x: 190,
      y: -150,
      rotation: -16,
      scale: 1.25,
      opacity: 0,
      duration: 0.75,
      ease: "power2.in",
      onComplete: function () {
        if (clone.parentNode) clone.parentNode.removeChild(clone);
      },
    });

    return clone;
  }

  function setSendingState(isSending) {
    submitBtn.disabled = isSending;
    sendBtnText.textContent = isSending ? "Sending..." : "Send Message";
    if (!isSending && sendPlaneIcon) {
      if (gsap && !reduceMotion) {
        gsap.to(sendPlaneIcon, { opacity: 1, x: 0, y: 0, rotation: 0, duration: 0.25 });
      } else {
        sendPlaneIcon.style.opacity = "1";
      }
    }
  }

  function openSuccessModal() {
    if (!successModal || !successPanel) return;
    successModal.classList.remove("hidden");
    successModal.classList.add("flex");
    if (gsap && !reduceMotion) {
      gsap.fromTo(successModal, { opacity: 0 }, { opacity: 1, duration: 0.25, ease: "power2.out" });
      gsap.fromTo(
        successPanel,
        { opacity: 0, scale: 0.9, y: 16 },
        { opacity: 1, scale: 1, y: 0, duration: 0.35, ease: "back.out(1.4)" }
      );
    }
    if (successClose) successClose.focus();
  }

  function closeSuccessModal() {
    if (!successModal || !successPanel) return;
    if (gsap && !reduceMotion) {
      gsap.to(successPanel, { opacity: 0, scale: 0.94, duration: 0.2, ease: "power2.in" });
      gsap.to(successModal, {
        opacity: 0,
        duration: 0.22,
        onComplete: function () {
          successModal.classList.add("hidden");
          successModal.classList.remove("flex");
        },
      });
    } else {
      successModal.classList.add("hidden");
      successModal.classList.remove("flex");
    }
  }

  if (successClose) {
    successClose.addEventListener("click", closeSuccessModal);
  }
  if (successModal) {
    successModal.addEventListener("click", function (e) {
      if (e.target === successModal) closeSuccessModal();
    });
  }
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && successModal && !successModal.classList.contains("hidden")) {
      closeSuccessModal();
    }
  });

  form.addEventListener("submit", async function (e) {
    e.preventDefault();
    if (!validateForm()) return;

    setSendingState(true);
    launchPaperPlane();

    try {
      var formData = new FormData(form);
      var response = await fetch("contact-submit.php", {
        method: "POST",
        body: formData,
        headers: { Accept: "application/json" },
      });

      var data = await response.json().catch(function () {
        return { success: false, message: "Invalid server response. Please try again." };
      });

      if (response.ok && data.success) {
        form.reset();
        clearAllErrors();
        setSendingState(false);
        openSuccessModal();
        return;
      }

      // Server returned validation or delivery error
      if (data.errors && typeof data.errors === "object") {
        Object.keys(data.errors).forEach(function (key) {
          showFieldError(key, data.errors[key]);
        });
      }
      showFormError(data.message || "We could not send your message. Please try again.");
      setSendingState(false);
    } catch (err) {
      showFormError("Network error while sending your message. Please check your connection and try again.");
      setSendingState(false);
    }
  });
})();
