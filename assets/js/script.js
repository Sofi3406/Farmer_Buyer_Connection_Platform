// Form validation
function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return re.test(email)
}

function validateForm(formId) {
  const form = document.getElementById(formId)
  const inputs = form.querySelectorAll("input[required], textarea[required], select[required]")
  let isValid = true

  inputs.forEach((input) => {
    if (input.value.trim() === "") {
      showError(input, "This field is required")
      isValid = false
    } else {
      clearError(input)
    }

    if (input.type === "email" && !validateEmail(input.value)) {
      showError(input, "Please enter a valid email")
      isValid = false
    }
  })

  return isValid
}

function showError(input, message) {
  const errorDiv = document.createElement("div")
  errorDiv.className = "form-error"
  errorDiv.textContent = message

  const existingError = input.nextElementSibling
  if (existingError && existingError.classList.contains("form-error")) {
    existingError.remove()
  }

  input.style.borderColor = "#ef4444"
  input.parentNode.insertBefore(errorDiv, input.nextSibling)
}

function clearError(input) {
  input.style.borderColor = ""
  const error = input.nextElementSibling
  if (error && error.classList.contains("form-error")) {
    error.remove()
  }
}

// Delete confirmation
function confirmDelete(message = "Are you sure you want to delete this item?") {
  return confirm(message)
}

// Search/Filter functionality
function filterProducts(searchTerm, category) {
  const productCards = document.querySelectorAll(".product-card")

  productCards.forEach((card) => {
    const name = card.querySelector(".product-name").textContent.toLowerCase()
    const prod_category = card.getAttribute("data-category") || ""

    const matchesSearch = name.includes(searchTerm.toLowerCase())
    const matchesCategory = category === "" || prod_category === category

    card.style.display = matchesSearch && matchesCategory ? "block" : "none"
  })
}

// Format currency
function formatCurrency(value) {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
  }).format(value)
}

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  // Add event listeners to forms
  const forms = document.querySelectorAll("form")
  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!validateForm(this.id)) {
        e.preventDefault()
      }
    })
  })
})
