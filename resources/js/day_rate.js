import Swal from "sweetalert2";

// Show message helper
function showMessage(message, type = "success") {
    const messageContainer = document.getElementById("messageContainer");
    const messageContent = document.getElementById("messageContent");

    messageContainer.classList.remove("hidden");
    messageContent.className = `rounded-md p-4 ${type === "success"
            ? "bg-green-100 border border-green-400 text-green-700"
            : "bg-red-100 border border-red-400 text-red-700"
        }`;
    messageContent.textContent = message;

    setTimeout(() => {
        messageContainer.classList.add("hidden");
    }, 5000);
}

// --- Init & Event Listeners ---
document.addEventListener("DOMContentLoaded", function () {
    // Update Form Submit
    const updateForm = document.getElementById("updateRateForm");
    if (updateForm) {
        updateForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const submitBtn = document.getElementById("submitBtn");
            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<svg class="animate-spin h-4 w-4 mr-2 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Actualizando...';

            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => (data[key] = value));

            fetch("/day-rate", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": window.csrfToken,
                    Accept: "application/json",
                },
                body: JSON.stringify(data),
            })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: "¡Actualizado!",
                            text: data.message,
                            showConfirmButton: false,
                            timer: 2000,
                        });
                        // Reload to update the "Last updated" timestamp
                        setTimeout(() => window.location.reload(), 2000);
                    } else {
                        if (data.errors) {
                            const errorMessages = Object.values(data.errors).flat().join(', ');
                            showMessage(errorMessages, "error");
                        } else {
                            showMessage(data.message || "Error al actualizar.", "error");
                        }
                    }
                })
                .catch((error) => {
                    console.error("Error:", error);
                    showMessage("Error al actualizar la tasa.", "error");
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });
        });
    }
});
