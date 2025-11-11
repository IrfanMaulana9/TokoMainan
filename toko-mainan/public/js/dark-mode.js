// Dark Mode Management Script
document.addEventListener("DOMContentLoaded", () => {
    const darkModeToggle = document.getElementById("dark-mode-toggle")
    const htmlElement = document.documentElement

    if (darkModeToggle) {
      // Set initial state based on localStorage
      const isDarkMode = localStorage.getItem("darkMode") === "true"
      darkModeToggle.checked = isDarkMode

      // Toggle dark mode on checkbox change
      darkModeToggle.addEventListener("change", function () {
        if (this.checked) {
          htmlElement.classList.add("dark")
          localStorage.setItem("darkMode", "true")
          console.log("[v0] Dark mode enabled")
        } else {
          htmlElement.classList.remove("dark")
          localStorage.setItem("darkMode", "false")
          console.log("[v0] Dark mode disabled")
        }
      })
    } else {
      console.warn("[v0] Dark mode toggle element not found")
    }
  })
