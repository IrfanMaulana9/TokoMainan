document.addEventListener("DOMContentLoaded", () => {
    const darkModeToggle = document.getElementById("dark-mode-toggle")
    const htmlElement = document.documentElement

    // Check localStorage untuk preferensi dark mode
    const isDarkMode = localStorage.getItem("darkMode") === "true"

    // Set initial state
    if (isDarkMode) {
      htmlElement.classList.add("dark")
      if (darkModeToggle) darkModeToggle.checked = true
    }

    // Toggle dark mode
    if (darkModeToggle) {
      darkModeToggle.addEventListener("change", function () {
        if (this.checked) {
          htmlElement.classList.add("dark")
          localStorage.setItem("darkMode", "true")
        } else {
          htmlElement.classList.remove("dark")
          localStorage.setItem("darkMode", "false")
        }
      })
    }
  })
