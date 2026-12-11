const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/tasks/${id}/delete`);
        if (!response.ok) throw new Error("Could not load content");

        modalBody.innerHTML = await response.text();
    } catch {
        modalBody.innerHTML = "Failed to load content";
    }
}

document.addEventListener("click", (e) => {
    if (
        e.target.closest(".modal-close, [data-modal-close]") ||
        e.target === modal
    ) {
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/tasks/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        modal.classList.remove("open");

        // Reload the current page so rows and pagination stay correct
        await searchTaskRequest(currentPage);
    } catch (error) {
        console.error(error);
        alert("Could not delete the task. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

const searchInput = document.getElementById("search");

let controller = null;
let currentPage =
    Number(new URLSearchParams(window.location.search).get("page")) || 1;
let timeoutId;

// Debouncing: wait until the user pauses typing for 300ms
searchInput.addEventListener("input", () => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => searchTaskRequest(1), 300);
});

async function searchTaskRequest(page = 1) {
    // Cancel the previous request if it is still in flight
    if (controller) controller.abort();
    controller = new AbortController();

    const searchTerm = searchInput.value;
    const params = new URLSearchParams({ search: searchTerm, page });

    try {
        const response = await fetch(`/tasks?${params}`, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: controller.signal,
        });
        if (!response.ok) {
            throw new Error("Server responded with: " + response.status);
        }
        const result = await response.json();

        // If the last item on a page was deleted, step back a page
        if (
            result.data.length === 0 &&
            result.current_page > 1 &&
            result.total > 0
        ) {
            return searchTaskRequest(result.current_page - 1);
        }

        currentPage = result.current_page;
        renderTable(result.data);
        renderPagination(result);
    } catch (error) {
        if (error.name !== "AbortError") {
            console.log("Error occurred");
        }
    }
}

// Pagination clicks load the page with fetch instead of reloading
document.addEventListener("click", (e) => {
    const link = e.target.closest("#pagination a[data-page]");
    if (!link) return;

    e.preventDefault();
    searchTaskRequest(Number(link.dataset.page));
});

function renderTable(tasks) {
    const tbody = document.querySelector("table tbody");
    tbody.innerHTML = "";

    // Empty state
    if (tasks.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <h3>No tasks found</h3>
                        <p>Try a different search term.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tasks.forEach((task) => {
        const statusLabel = formatStatus(task.status);
        const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";
        const row = document.createElement("tr");
        row.innerHTML = `
            <td><strong>${escapeHtml(task.title)}</strong></td>
            <td>
                <span class="badge badge-${escapeHtml(task.status)}">
                    ${escapeHtml(statusLabel)}
                </span>
            </td>
            <td>${dueDate}</td>
            <td>
                <div class="actions">
                    <a href="/tasks/${task.id}" class="btn btn-outline">View</a>
                    <a href="/tasks/${task.id}/edit" class="btn btn-secondary">Edit</a>
                    <button class="btn btn-danger" data-id="${task.id}" onclick="openDeleteModal(this)">
                        Delete
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function renderPagination(paginator) {
    const container = document.getElementById("pagination");

    if (paginator.last_page <= 1) {
        container.innerHTML = "";
        return;
    }

    let html = '<div class="pagination">';

    if (paginator.current_page === 1) {
        html += '<span class="disabled">Prev</span>';
    } else {
        html += `<a href="#" data-page="${paginator.current_page - 1}">Prev</a>`;
    }

    for (let page = 1; page <= paginator.last_page; page++) {
        if (page === paginator.current_page) {
            html += `<span class="active">${page}</span>`;
        } else {
            html += `<a href="#" data-page="${page}">${page}</a>`;
        }
    }

    if (paginator.current_page === paginator.last_page) {
        html += '<span class="disabled">Next</span>';
    } else {
        html += `<a href="#" data-page="${paginator.current_page + 1}">Next</a>`;
    }

    html += "</div>";
    container.innerHTML = html;
}

// "in_progress" -> "In progress" (matches ucfirst(str_replace('_', ' ', ...)))
function formatStatus(status) {
    const text = status.replace(/_/g, " ");
    return text.charAt(0).toUpperCase() + text.slice(1);
}

// "2026-11-30" -> "Nov 30, 2026" (matches format('M d, Y'))
function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
}

// Prevent XSS, since task titles are user-provided
function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
