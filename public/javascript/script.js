document.addEventListener("DOMContentLoaded", () => {
  
  /* SHOP BUTTON CLICK EFFECT */
  const shopBtn = document.querySelector(".shop-btn");
  if (shopBtn) {
    shopBtn.addEventListener("click", () => {
      shopBtn.classList.add("clicked");
      setTimeout(() => shopBtn.classList.remove("clicked"), 300);
    });
  }

  /* SEARCH FORM CUSTOM ELEMENT */
  class SearchForm extends HTMLElement {
    constructor() {
      super();
      this.form = this.querySelector("form");
      this.input = this.querySelector('input[type="search"]');
      this.resetButton = this.querySelector(".reset-btn");
      this.searchButton = this.querySelector(".search-btn");

      if (!this.form || !this.input || !this.resetButton || !this.searchButton) return;

      // Prevent clicks inside the search form from bubbling up (so document click handlers don't act)
      this.addEventListener("click", (e) => e.stopPropagation());

      // Expand on search button click (and close profile menu)
      this.searchButton.addEventListener("click", (e) => {
        if (!this.form.classList.contains("expanded")) {
          e.preventDefault();
          // close profile menu if open
          const menu = document.getElementById("menu");
          const profileBtn = document.querySelector(".profile-btn");
          if (menu && menu.classList.contains("show")) {
            menu.classList.remove("show");
            if (profileBtn) profileBtn.setAttribute("aria-expanded", "false");
          }
          this.expand();
          this.input.focus();
        }
      });

      // Expand on input focus (also close menu)
      this.input.addEventListener("focus", () => {
        const menu = document.getElementById("menu");
        const profileBtn = document.querySelector(".profile-btn");
        if (menu && menu.classList.contains("show")) {
          menu.classList.remove("show");
          if (profileBtn) profileBtn.setAttribute("aria-expanded", "false");
        }
        this.expand();
      });

      // Collapse when clicking reset
      this.resetButton.addEventListener("click", (e) => {
        e.preventDefault();
        this.input.value = "";
        this.toggleResetButton();
        this.collapse();
      });

      // Collapse if click outside the search form
      document.addEventListener("click", (e) => {
        if (!this.contains(e.target)) {
          this.collapse();
        }
      });

      // Toggle reset visibility
      this.input.addEventListener("input", () => this.toggleResetButton());
    }

    expand() {
      this.form.classList.add("expanded");
    }

    collapse() {
      this.form.classList.remove("expanded");
      this.input.blur();
    }

    toggleResetButton() {
      if (this.resetButton) {
        this.resetButton.classList.toggle("hidden", this.input.value.length === 0);
      }
    }
  }

  // Register custom element once
  if (!customElements.get("search-form")) {
    customElements.define("search-form", SearchForm);
  }

  /* PROFILE DROPDOWN */
  const profileBtn = document.querySelector(".profile-btn"); // <-- explicit selector
  const menu = document.getElementById("menu");

  if (profileBtn && menu) {
    profileBtn.addEventListener("click", (e) => {
      e.stopPropagation(); // don't let the document click handler immediately close it

      // close search if open
      const searchEl = document.querySelector("search-form");
      if (searchEl && typeof searchEl.collapse === "function") {
        searchEl.collapse();
      }

      const shown = menu.classList.toggle("show");
      profileBtn.setAttribute("aria-expanded", shown ? "true" : "false");
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", (e) => {
      if (!menu.contains(e.target) && !profileBtn.contains(e.target)) {
        if (menu.classList.contains("show")) {
          menu.classList.remove("show");
          profileBtn.setAttribute("aria-expanded", "false");
        }
      }
    });
  }
});


