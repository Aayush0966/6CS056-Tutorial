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
    const grid = document.getElementById("task-grid");
    grid.innerHTML = "";

    if (tasks.length === 0) {
        grid.innerHTML = `
            <div class="rounded-lg border border-gray-200 bg-white p-10 text-center text-gray-500 md:col-span-2 lg:col-span-3">
                <h3 class="font-semibold text-gray-900">No tasks found</h3>
                <p class="mt-1 text-sm">Try a different search term.</p>
            </div>
        `;
        return;
    }

    const badges = {
        pending: "bg-amber-100 text-amber-800",
        in_progress: "bg-blue-100 text-blue-800",
        completed: "bg-green-100 text-green-800",
    };

    tasks.forEach((task) => {
        const statusLabel = formatStatus(task.status);
        const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";
        const card = document.createElement("article");
        card.className = "flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm";
        card.innerHTML = `
            <div class="mb-3 flex items-start justify-between gap-3">
                <h2 class="text-lg font-bold text-gray-900">${escapeHtml(task.title)}</h2>
                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold ${badges[task.status] || "bg-gray-100 text-gray-700"}">${escapeHtml(statusLabel)}</span>
            </div>
            <p class="mb-4 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">${escapeHtml(task.description || "No description provided.")}</p>
            <p class="mb-5 text-sm text-gray-500">Due: <span class="font-medium text-gray-800">${dueDate}</span></p>
            <div class="flex flex-wrap gap-2">
                <a href="/tasks/${task.id}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">View</a>
                <a href="/tasks/${task.id}/edit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Edit</a>
                <button type="button" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-200" data-id="${task.id}" onclick="openDeleteModal(this)">Delete</button>
            </div>
        `;
        grid.appendChild(card);
    });
}

function renderPagination(paginator) {
    const container = document.getElementById("pagination");

    if (paginator.last_page <= 1) {
        container.innerHTML = "";
        return;
    }

    let html = '<div class="mt-6 flex flex-wrap items-center gap-2">';

    if (paginator.current_page === 1) {
        html += '<span class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 cursor-not-allowed opacity-50">Prev</span>';
    } else {
        html += `<a href="#" data-page="${paginator.current_page - 1}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">Prev</a>`;
    }

    for (let page = 1; page <= paginator.last_page; page++) {
        if (page === paginator.current_page) {
            html += `<span class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 border-blue-600 bg-blue-600 font-semibold text-white">${page}</span>`;
        } else {
            html += `<a href="#" data-page="${page}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">${page}</a>`;
        }
    }

    if (paginator.current_page === paginator.last_page) {
        html += '<span class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 cursor-not-allowed opacity-50">Next</span>';
    } else {
        html += `<a href="#" data-page="${paginator.current_page + 1}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">Next</a>`;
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
